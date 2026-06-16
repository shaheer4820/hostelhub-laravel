<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::orderBy('id', 'desc')->paginate(10);
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required|unique:rooms',
            'floor' => 'required|integer',
            'capacity' => 'required|integer|min:1',
            'rent' => 'required|numeric',
        ]);

        Room::create([
            'room_number' => $request->room_number,
            'floor' => $request->floor,
            'capacity' => $request->capacity,
            'occupied' => 0,
            'rent' => $request->rent,
            'status' => 'Available',
        ]);

        return redirect()->route('admin.rooms.index')->with('success', 'Room added successfully!');
    }

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        
        $request->validate([
            'room_number' => 'required|unique:rooms,room_number,'.$id,
            'floor' => 'required|integer',
            'capacity' => 'required|integer|min:1',
            'rent' => 'required|numeric',
        ]);

        $room->update([
            'room_number' => $request->room_number,
            'floor' => $request->floor,
            'capacity' => $request->capacity,
            'rent' => $request->rent,
        ]);

        // Update status based on capacity vs occupied
        if ($room->occupied >= $room->capacity) {
            $room->status = 'Full';
        } else {
            $room->status = 'Available';
        }
        $room->save();

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully!');
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        
        if ($room->occupied > 0) {
            return redirect()->route('admin.rooms.index')->with('error', 'Cannot delete room with students assigned!');
        }
        
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted successfully!');
    }
}