<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with(['user', 'room'])
            ->latest()
            ->paginate(10);

        return view('owner.tenants.index', compact('tenants'));
    }

    public function create()
    {
        $rooms = Room::where('status', 'available')
            ->with('roomType')
            ->orderBy('room_number')
            ->get();

        return view('owner.tenants.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
            'room_id' => ['required', 'exists:rooms,id'],
            'ktp_number' => ['required', 'digits:16', 'unique:tenants,ktp_number'],
            'emergency_contact' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
        ]);

        $tenant = DB::transaction(function () use ($validated) {

            $room = Room::whereKey($validated['room_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($room->status !== 'available') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'room_id' => 'Kamar sudah tidak tersedia.',
                ]);
            }

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['emergency_contact'],
                'role' => 'tenant',
            ]);

            $tenant = Tenant::create([
                'user_id' => $user->id,
                'room_id' => $room->id,
                'ktp_number' => $validated['ktp_number'],
                'emergency_contact' => $validated['emergency_contact'],
                'start_date' => $validated['start_date'],
                'status' => 'active',
            ]);

            $room->update(['status' => 'occupied']);

            return $tenant;
        });

        return redirect()
            ->route('owner.tenants.index')
            ->with('success', 'Penyewa berhasil ditambahkan.');
    }

    public function show(Tenant $tenant)
    {
        $tenant->load(['user', 'room.roomType', 'payments']);

        return view('owner.tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant)
    {
        $rooms = Room::where(function ($query) use ($tenant) {
            $query->where('status', 'available')
                ->orWhere('id', $tenant->room_id);
        })->with('roomType')->orderBy('room_number')->get();

        return view('owner.tenants.edit', compact('tenant', 'rooms'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($tenant->user_id),
            ],
            'room_id' => ['required', 'exists:rooms,id'],
            'ktp_number' => [
                'required',
                'digits:16',
                Rule::unique('tenants', 'ktp_number')->ignore($tenant->id),
            ],
            'emergency_contact' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        DB::transaction(function () use ($validated, $tenant) {
            $oldRoomId = $tenant->room_id;

            $roomIds = collect([$oldRoomId, $validated['room_id']])
                ->unique()
                ->sort()
                ->values();

            $rooms = Room::whereIn('id', $roomIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $newRoom = $rooms->get($validated['room_id']);

            if (!$newRoom) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'room_id' => 'Kamar tidak ditemukan.',
                ]);
            }

            if ($validated['room_id'] != $oldRoomId
                && $newRoom->status !== 'available') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'room_id' => 'Kamar baru tidak tersedia.',
                ]);
            }

            $tenant->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            $tenant->update([
                'room_id' => $validated['room_id'],
                'ktp_number' => $validated['ktp_number'],
                'emergency_contact' => $validated['emergency_contact'],
                'start_date' => $validated['start_date'],
                'status' => $validated['status'],
            ]);

            if ($validated['room_id'] != $oldRoomId) {
                $rooms->get($oldRoomId)?->update(['status' => 'available']);
            }

            if ($validated['status'] === 'inactive') {
                $newRoom->update(['status' => 'available']);
            } else {
                $newRoom->update(['status' => 'occupied']);
            }
        });

        return redirect()
            ->route('owner.tenants.index')
            ->with('success', 'Data penyewa berhasil diperbarui.');
    }

    public function destroy(Tenant $tenant)
    {
        if ($tenant->payments()->exists()) {
            return back()->with(
                'error',
                'Penyewa tidak dapat dihapus karena memiliki riwayat pembayaran.'
            );
        }

        DB::transaction(function () use ($tenant) {
            $user = $tenant->user;
            $room = $tenant->room;

            if ($tenant->status === 'active') {
                $room?->update(['status' => 'available']);
            }

            $tenant->delete();

            if ($user && !$user->tenants()->exists()) {
                $user->delete();
            }
        });

        return redirect()
            ->route('owner.tenants.index')
            ->with('success', 'Data penyewa berhasil dihapus.');
    }
}