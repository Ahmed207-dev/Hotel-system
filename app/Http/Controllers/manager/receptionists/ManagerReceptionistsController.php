<?php

namespace App\Http\Controllers\manager\receptionists;

use App\Http\Controllers\Controller;
use App\Http\Requests\manager\PostStoreRequestManager;
use App\Http\Requests\manager\UpdateStoreRequestManager;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PragmaRX\Countries\Package\Countries;

class ManagerReceptionistsController extends Controller
{
    public function index()
    {
        $reception = User::where('role', 'reception')->get();
        return view('manager.receptionists.index');
    }
}
