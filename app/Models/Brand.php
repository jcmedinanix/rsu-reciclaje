<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'logo'];

    public function models()   { return $this->hasMany(Brandmodel::class); }
    public function vehicles() { return $this->hasMany(Vehicle::class); }
}