<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $fillable = [
        'owner_id',
        'doctor_id',
        'name',
        'type',
        'breed',
        'photo'
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
