<?php

namespace App\Http\Controllers\admin\reception;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostStoreRequest;
use App\Http\Requests\UpdateRecetpinRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminContollerReception extends Controller
{
    public function index()
    {
        $receptions =  User::where('role', 'reception')->get();
        return view("admin.reception.index", compact('receptions'));
    }
    public function create()
    {
        return view('admin.reception.create');
    }
    public function store(PostStoreRequest $request)
    {
        $data = $request->validated();
        $data['role'] = 'reception';
        $data['password'] = Hash::make($data['password']);
        if ($request->hasFile("avater_image")) {
            $data['avater_image'] = $request->file('avater_image')->store("managers", "public");
        }
        User::create($data);
        return redirect()->route('admin.reception.index');
    }
    public function show(User $reception)
    {
        return view('admin.reception.show', compact('reception'));
    }
    public function edit(User $reception)
    {
        return view('admin.reception.edit', compact('reception'));
    }
    public function update(UpdateRecetpinRequest $request, User $reception)
    {
        $data = $request->validated();
        if (!empty($data['password'])) { // 
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); //
        }
        if ($request->hasFile("avater_image")) {
            if ($reception->avater_image) {
                Storage::disk('public')->delete($reception->avater_image);
            }
            $data['avater_image'] = $request->file('avater_image')->store("reception", "public");
        }
        $reception->update($data);
        return redirect()->route("admin.reception.index");
    }
    public function destory(User $reception)
    {
        $reception->delete();
        if ($reception->avater_image) {
            Storage::disk('public')->delete($reception->avater_image);
            $reception->update(["avater_image" => null]);
        }
        return redirect()->route("admin.reception.index");
    }
}
