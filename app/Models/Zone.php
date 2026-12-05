<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    protected $fillable = ['name', 'description', 'average_waste', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}