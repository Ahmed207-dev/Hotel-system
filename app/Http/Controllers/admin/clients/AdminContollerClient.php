<?php

namespace App\Http\Controllers\admin\clients;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostStoreRequestClient;
use App\Http\Requests\PostUpdateRequestClient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PragmaRX\Countries\Package\Countries;

class AdminContollerClient extends Controller
{
    public function index()
    {
        $clients = User::where('role', 'user')->get();
        return view('admin.clients.index', compact('clients'));
    }
    public function create()
    {
        $countries =  Countries::all()->pluck('name.common')->sort();
        return view('admin.clients.create', compact('countries'));
    }
    public function store(PostStoreRequestClient $request)
    {
        $data = $request->validated();
        $data['is_approved'] = true;
        $data['password'] = Hash::make($data['password']);
        if ($request->hasFile("avater_image")) {
            $data['avater_image'] = $request->file('avater_image')->store("clients", "public");
        }
        User::create($data);
        return redirect()->route("admin.clients.index");
    }
    public function show(User $client)
    {
        return view('admin.clients.show', compact('client'));
    }
    public function edit(User $client)
    {
        $countries =  Countries::all()->pluck('name.common')->sort(); //
        return view('admin.clients.edit', compact('client', 'countries'));
    }
    public function update(PostUpdateRequestClient $request, User $client)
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
        return redirect()->route("admin.clients.index");
    }
    public function destory(User $client)
    {
        $client->delete();
        if ($client->avater_image) {
            Storage::disk('public')->delete($client->avater_image);
            $client->update(["avater_image" => null]);
        }
        return redirect()->route("admin.clients.index");
    }
}
