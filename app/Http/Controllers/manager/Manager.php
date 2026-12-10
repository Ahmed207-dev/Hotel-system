<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Manager extends Controller
{
    public function index()
    {
        return "Hi In manager";
    }
}
