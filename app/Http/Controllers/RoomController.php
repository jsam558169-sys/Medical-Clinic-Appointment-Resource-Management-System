<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::withCount([
            'appointments as current_occupancy' => fn($q) => $q->where('status', 'Ongoing')
        ])->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'max_capacity' => 'required|integer|min:1|max:100',
        ]);

        Room::create($request->only('name', 'max_capacity'));

        return redirect()->route('rooms.index')->with('success', 'Treatment room successfully added!');
    }

    public function show(Room $room)
    {
        $currentAppointments = $room->currentAppointments()->get();

        return view('rooms.show', compact('room', 'currentAppointments'));
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'max_capacity' => 'required|integer|min:1|max:100',
        ]);

        $room->update($request->only('name', 'max_capacity'));

        return redirect()->route('rooms.index')->with('success', 'Treatment room updated!');
    }
}
