<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\manager\PostStoreRequestManager;
use App\Http\Requests\manager\UpdateStoreRequestManager;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PragmaRX\Countries\Package\Countries;

class Manager extends Controller
{
    public function index()
    {
        $clients = User::where('role', 'user')->get();
        return view('manager.clients.index', compact('clients'));
    }
    public function show(User $client)
    {
        return view('manager.clients.show', compact('client'));
    }
    public function create()
    {
        $countries =  Countries::all()->pluck('name.common')->sort();
        return view('manager.clients.create', compact('countries'));
    }
    public function store(PostStoreRequestManager $request)
    {
        $data = $request->validated();
        $data['is_approved'] = true;
        $data['password'] = Hash::make($data['password']);
        if ($request->hasFile("avater_image")) {
            $data['avater_image'] = $request->file('avater_image')->store("clients", "public");
        }
        User::create($data);
        return redirect()->route("manager.clients.index");
    }
    public function edit(User $client)
    {
        $countries =  Countries::all()->pluck('name.common')->sort();
        return view('manager.clients.edit', compact('client', 'countries'));
    }
    public function update(UpdateStoreRequestManager $request, User $client)
    {

        $data = $request->validated();
        if (!empty($data['password'])) { // 
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); //
        }
        if ($request->hasFile("avater_image")) {
            if ($client->avater_image) {
                Storage::disk('public')->delete($client->avater_image);
            }
            $data['avater_image'] = $request->file('avater_image')->store("clients", "public");
        }
        $client->update($data);
        return redirect()->route("manager.clients.index");
    }
    public function destory(User $client)
    {
        $client->delete();
        if ($client->avater_image) {
            Storage::disk('public')->delete($client->avater_image);
            $client->update(["avater_image" => null]);
        }
        return redirect()->route("manager.clients.index");
    }
}
