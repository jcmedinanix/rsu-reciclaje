<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenanceday extends Model
{
    protected $table = 'maintenancedays';

    protected $fillable = ['timetable_id', 'date', 'observation', 'image', 'status'];

    protected $casts = ['date' => 'date'];

    public function timetable()
    {
        return $this->belongsTo(Maintenancetimetable::class, 'timetable_id');
    }

    // ¿Este día ya tiene información cargada?
    public function hasRecord(): bool
    {
        return $this->status !== 'pendiente' || filled($this->observation) || filled($this->image);
    }
}