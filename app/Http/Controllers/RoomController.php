<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::latest()->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required',
            'room_type' => 'required',
            'price_per_night' => 'required|numeric',
            'status' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $image = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('rooms', 'public');
        }

        Room::create([
            'room_number' => $request->room_number,
            'room_type' => $request->room_type,
            'price_per_night' => $request->price_per_night,
            'status' => $request->status,
            'image' => $image,
        ]);

        return redirect('/rooms')
            ->with('success', 'Kamar berhasil ditambahkan');
    }

    public function show(Room $room)
    {
        return redirect('/rooms');
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'room_number' => 'required',
            'room_type' => 'required',
            'price_per_night' => 'required|numeric',
            'status' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $image = $room->image;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('rooms', 'public');
        }

        $room->update([
            'room_number' => $request->room_number,
            'room_type' => $request->room_type,
            'price_per_night' => $request->price_per_night,
            'status' => $request->status,
            'image' => $image,
        ]);

        return redirect('/rooms')
            ->with('success', 'Kamar berhasil diperbarui');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return redirect('/rooms')
            ->with('success', 'Kamar berhasil dihapus');
    }
}