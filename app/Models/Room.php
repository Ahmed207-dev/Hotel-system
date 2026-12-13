<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['price', 'capacity', 'number', 'floor_id', 'created_by'])]
class Room extends Model
{
    public function floor()
    {
        return $this->belongsTo(Floor::class, 'floor_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function reservation()
    {
        return $this->hasOne(Reservation::class);
    }
}
