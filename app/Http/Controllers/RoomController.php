<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('roomType')
            ->latest()
            ->paginate(10);

        return view('owner.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $roomTypes = RoomType::orderBy('name')->get();

        return view('owner.rooms.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'room_number' => ['required', 'string', 'max:255', 'unique:rooms,room_number'],
            'price' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in([
                'available', 'occupied', 'maintenance'
            ])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('rooms', 'public');
        }

        Room::create($validated);

        return redirect()
            ->route('owner.rooms.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Room $room)
    {
        $room->load(['roomType', 'tenants.user']);

        return view('owner.rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $roomTypes = RoomType::orderBy('name')->get();

        return view('owner.rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'room_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rooms', 'room_number')->ignore($room->id),
            ],
            'price' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in([
                'available', 'occupied', 'maintenance'
            ])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('photo')) {
            if ($room->photo) {
                Storage::disk('public')->delete($room->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('rooms', 'public');
        }

        $room->update($validated);

        return redirect()
            ->route('owner.rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->tenants()->exists() || $room->payments()->exists()) {
            return back()->with(
                'error',
                'Kamar tidak dapat dihapus karena memiliki data penyewa atau pembayaran.'
            );
        }

        try {
            $room->delete();

            if ($room->photo) {
                Storage::disk('public')->delete($room->photo);
            }

        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Kamar tidak dapat dihapus karena masih digunakan.'
            );
        }

        return redirect()
            ->route('owner.rooms.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }
}
