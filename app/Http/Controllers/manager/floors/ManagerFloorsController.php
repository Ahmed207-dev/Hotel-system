<?php

namespace App\Http\Controllers\manager\floors;

use App\Http\Controllers\Controller;
use App\Http\Requests\manager\floors\PostStoreRequestManagerFloor;
use App\Http\Requests\manager\PostStoreRequestManager;
use App\Http\Requests\manager\receptionists\PostStoreRequestManagerReceptionists;
use App\Http\Requests\manager\receptionists\UpdateStoreRequestManagerReceptionists;
use App\Http\Requests\manager\UpdateStoreRequestManager;
use App\Models\Floor;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PragmaRX\Countries\Package\Countries;

class ManagerFloorsController extends Controller
{
    public function index()
    {
        $floors = Floor::all();
        return view('manager.floors.index', compact('floors'));
    }
    public function create()
    {
        return view('manager.floors.create');
    }
    public function store(Request $request)
    {
        $data =  $request->validate([
            "name" => ["min:3", "required"],
        ]);
        $lastNumber = Floor::max('room_number');
        $data['room_number'] = $lastNumber ? $lastNumber + 1 : 1000;
        $data['created_by'] = Auth::id();
        Floor::create($data);
        return redirect()->route('manager.floors.index');
    }
    public function edit(Floor $floor)
    {
        return view('manager.floors.edit', compact('floor'));
    }
    public function update(Request $request, Floor $floor)
    {
        if ($floor->created_by !== Auth::id() && Auth::user()->role === 'admin') {
            abort(403);
        }
        $floor->update($request->validate([
            "name" => ["min:3", "required"],
        ]));
        return redirect()->route('manager.floors.index');
    }
    public function show(Floor $floor)
    {
        return view('manager.floors.show', compact('floor'));
    }
    public function destroy(Floor $floor)
    {
        if ($floor->created_by !== Auth::id() && Auth::user()->role !== 'admin') {
            return redirect()->route('manager.floors.index')
                ->with('error', 'You are not authorized to delete this floor.');
        }
        if ($floor->rooms()->exists()) {
            return redirect()->route('manager.floors.index')
                ->with('error', 'Cannot delete this floor because it has rooms associated with it.');
        }
        $floor->delete();
        return redirect()->route('manager.floors.index');
    }
}
