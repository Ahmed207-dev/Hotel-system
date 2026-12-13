<?php

namespace App\Http\Controllers\manager\receptionists;

use App\Http\Controllers\Controller;
use App\Http\Requests\manager\PostStoreRequestManager;
use App\Http\Requests\manager\receptionists\PostStoreRequestManagerReceptionists;
use App\Http\Requests\manager\receptionists\UpdateStoreRequestManagerReceptionists;
use App\Http\Requests\manager\UpdateStoreRequestManager;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PragmaRX\Countries\Package\Countries;

class ManagerReceptionistsController extends Controller
{
    public function index()
    {
        $receptionists = User::where('role', 'reception')->get();
        return view('manager.receptionists.index', compact('receptionists'));
    }
    public function show(User $reception)
    {
        return view('manager.receptionists.show', compact('reception'));
    }
    public function create()
    {
        return view('manager.receptionists.create');
    }
    public function store(PostStoreRequestManagerReceptionists $request)
    {

        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'reception';
        if ($request->hasFile("avater_image")) {
            $data['avater_image'] = $request->file('avater_image')->store("receptionists", "public");
        }
        $data['created_by'] = Auth::id();
        User::create($data);
        return redirect()->route("manager.receptionists.index");
    }
    public function edit(User $reception)
    {
        return view('manager.receptionists.edit', compact('reception'));
    }
    public function update(UpdateStoreRequestManagerReceptionists $request, User $reception)
    {
        if (Auth::user()->role !== 'admin' && $reception->created_by) {
            abort(403, 'Unauthorized action.');
        }
        $data = $request->validated();
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); //
        }
        if ($request->hasFile("avater_image")) {
            if ($reception->avater_image) {
                Storage::disk('public')->delete($reception->avater_image);
            }
            $data['avater_image'] = $request->file('avater_image')->store("receptionists", "public");
        }
        $reception->update($data);
        return redirect()->route("manager.receptionists.index");
    }
    public function destory(User $reception)
    {
        if (Auth::user()->role !== 'admin' && $reception->created_by) {
            abort(403, 'Unauthorized action.');
        }
        $reception->delete();
        if ($reception->avater_image) {
            Storage::disk('public')->delete($reception->avater_image);
            $reception->update(["avater_image" => null]);
        }
        return redirect()->route("manager.receptionists.index");
    }
    public function toggleBan(User $reception)
    {
        if (Auth::user()->role !== 'admin' && $reception->created_by !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        $reception->update([
            'is_banned' => ! $reception->is_banned,
        ]);

        return back();
    }
}
