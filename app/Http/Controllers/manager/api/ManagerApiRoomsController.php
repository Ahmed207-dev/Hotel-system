<?php

namespace App\Http\Controllers\manager\api;

use App\Http\Controllers\Controller;
use App\Models\Room;

class ManagerApiRoomsController extends Controller
{
    public function index()
    {
        $rooms = Room::all();
        return response()->json([
            'status' => true,
            'data' => $rooms
        ], 200);
    }
}
