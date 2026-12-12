<?php

namespace App\Http\Controllers\manager\rooms;

use App\Http\Controllers\Controller;
use App\Http\Requests\manager\PostStoreRequestManager;
use App\Models\Floor;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use PragmaRX\Countries\Package\Countries;

class ManagerRoomsController extends Controller
{
    public function index()
    {
        $rooms = Room::all();
        return view('manager.rooms.index', compact('rooms'));
    }
    public function create()
    {
        $floors = Floor::all();
        return view('manager.rooms.create', compact('floors'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'number' => ['required', 'integer', 'min:1000', 'unique:rooms,number'],
            'price' => ['required', 'integer', 'min:1'],
            'capacity' => ['required', 'min:1', 'integer'],
            'floor_id' => ['required', 'integer'],
        ]);
        $data['created_by'] = Auth::id();
        Room::create($data);
        return redirect()->route('manager.rooms.index');
    }
    public function show(Room $room)
    {
        return view('manager.rooms.show', compact('room'));
    }
    public function edit(Room $room)
    {
        $floors = Floor::all();
        return view('manager.rooms.edit', compact('room', 'floors'));
    }
    public function update(Request $request, Room $room)
    {
        if (Auth::user()->role === 'admin' || $room->created_by === Auth::id()) {
            abort(403);
        }
        $data = $request->validate([
            'number' => ['min:1000', 'required', Rule::unique('users', 'email')->ignore($room->id), 'integer'],
            'price' => ['required', 'integer'],
            'capacity' => ['required', 'max:3', 'integer'],
            'floor_id' => ['required', 'integer'],
        ]);
        $room->update($data);
        return redirect()->route('manager.rooms.index');
    }
    public function destroy(Room $room)
    {
        if (Auth::user()->role === 'admin' || $room->created_by === Auth::id()) {
            abort(403);
        }
        $room->delete();
        return redirect()->route('manager.rooms.index');
    }
}
