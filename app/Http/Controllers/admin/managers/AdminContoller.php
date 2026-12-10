<?php

namespace App\Http\Controllers\admin\managers;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostStoreRequest;
use App\Http\Requests\UpdateManagerRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminContoller extends Controller
{
    public function index()
    {
        $managers = User::where("role", "manager")->get();
        return view("admin.managers.index", compact('managers'));
    }
    public function show(User $manager)
    {
        return view("admin.managers.show", compact("manager"));
    }
    public function create()
    {
        return view("admin.managers.create");
    }
    public function store(PostStoreRequest $request)

    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'manager';
        if ($request->hasFile("avater_image")) {
            $data['avater_image'] = $request->file('avater_image')->store("managers", "public");
        }
        User::create($data);
        return redirect()->route("admin.managers.index");
    }
    public function edit(User $manager)
    {
        return view("admin.managers.edit", compact("manager"));
    }
    public function update(UpdateManagerRequest $request, User $manager)
    {
        $data = $request->validated();
        if (!empty($data['password'])) { // 
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); //
        }
        if ($request->hasFile("avater_image")) {
            if ($manager->avater_image) {
                Storage::disk('public')->delete($manager->avater_image);
            }
            $data['avater_image'] = $request->file('avater_image')->store("managers", "public");
        }
        $manager->update($data);
        return redirect()->route("admin.managers.index");
    }
    public function destory(User $manager)
    {
        $manager->delete();
        if ($manager->avater_image) {
            Storage::disk('public')->delete($manager->avater_image);
            $manager->update(["avater_image" => null]);
        }
        return redirect()->route("admin.managers.index");
    }
}
