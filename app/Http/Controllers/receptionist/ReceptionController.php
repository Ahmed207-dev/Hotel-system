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
        $data['approved_by'] = Auth::id();
        $data['is_approved'] = 1;
        $user->update($data);
        return redirect()->route('reception.pending.index');
    }
    public function approved()
    {
        if (Auth::user()->role === 'admin') {
            $users = User::where('is_approved', 1)->get();
        } else {
            $users = User::where('approved_by', Auth::id())->get();
        }
        return view('receptionist.approved', compact('users'));
    }
}
