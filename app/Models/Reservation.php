<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['client_id', 'room_id', 'accompany_number', 'paid_price'])]

class Reservation extends Model
{
    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
    public function client()
    {
        return $this->belongsTo(User::class);
    }
    public function reception()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
