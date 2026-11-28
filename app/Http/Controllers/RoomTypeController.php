<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')
            ->latest()
            ->paginate(10);

        return view('owner.room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('owner.room-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:room_types,name'],
            'facilities' => ['required', 'string'],
            'base_price' => ['required', 'numeric', 'min:0'],
        ]);

        $roomType = new RoomType();
        $roomType->name = $validated['name'];
        $roomType->facilities = $validated['facilities'];
        $roomType->base_price = $validated['base_price'];
        $roomType->save();

        return redirect()
            ->route('owner.room-types.index')
            ->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function show(RoomType $roomType)
    {
        $roomType->load('rooms');

        return view('owner.room-types.show', compact('roomType'));
    }

    public function edit(RoomType $roomType)
    {
        return view('owner.room-types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('room_types', 'name')->ignore($roomType->id),
            ],
            'facilities' => ['required', 'string'],
            'base_price' => ['required', 'numeric', 'min:0'],
        ]);

        $roomType->name = $validated['name'];
        $roomType->facilities = $validated['facilities'];
        $roomType->base_price = $validated['base_price'];
        $roomType->save();

        return redirect()
            ->route('owner.room-types.index')
            ->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy(RoomType $roomType)
    {
        if ($roomType->rooms()->exists()) {
            return redirect()
                ->route('owner.room-types.index')
                ->with('error', 'Tipe kamar tidak dapat dihapus karena masih digunakan oleh kamar.');
        }

        try {
            $roomType->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('owner.room-types.index')
                ->with('error', 'Tipe kamar gagal dihapus karena masih memiliki data terkait.');
        }

        return redirect()
            ->route('owner.room-types.index')
            ->with('success', 'Tipe kamar berhasil dihapus.');
    }
}
