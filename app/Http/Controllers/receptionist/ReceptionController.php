<?php

namespace App\Http\Controllers\receptionist;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


// 
class ReceptionController extends Controller
{
    public function index()
    {
        $users = User::where(['role' => 'user', 'is_approved' => 0])->get();
        return view('receptionist.index', compact('users'));
    }
    public function store(Request $request, User $user)
    {
        $user->update(['is_approved' => 1]);
        return redirect()->route('reception.pending.index');
    }
}
