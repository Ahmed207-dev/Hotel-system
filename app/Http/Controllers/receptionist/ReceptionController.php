<?php

namespace App\Http\Controllers\receptionist;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\User;
use App\Notifications\ClientApprovedNotification;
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
        $user->notify(new ClientApprovedNotification());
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
    public function reservations()
    {
        if (Auth::user()->role === 'admin') {
            $Reservations = Reservation::all();
        } else {
            $approvedClientIds = User::where('approved_by', Auth::id())->pluck('id');
            $Reservations = Reservation::whereIn('client_id', $approvedClientIds)->get();
        }
        return view('receptionist.reservations', compact('Reservations'));
    }
}
