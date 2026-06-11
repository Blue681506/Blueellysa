<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::latest()->get();
        return view('guests.index', compact('guests'));
    }

    public function create()
    {
        return view('guests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'identity_number' => 'required',
        ]);

        Guest::create($request->all());

        return redirect('/guests')->with('success', 'Data tamu berhasil ditambahkan');
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'identity_number' => 'required',
        ]);

        $guest->update($request->all());

        return redirect('/guests')->with('success', 'Data tamu berhasil diperbarui');
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();

        return redirect('/guests')->with('success', 'Data tamu berhasil dihapus');
    }
}