<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'specialist',
        'phone'
    ];

    public function pets()
    {
        return $this->hasMany(Pet::class);
    }
}
