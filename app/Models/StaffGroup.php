<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffGroup extends Model
{
    protected $fillable = ['name', 'schedule_id', 'zone_id', 'vehicle_id', 'days', 'driver_id', 'status'];

    protected $casts = [
        'days' => 'array',
        'status' => 'boolean',
    ];

    public const DAYS = [1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 4 => 'Jue', 5 => 'Vie', 6 => 'Sáb', 7 => 'Dom'];

    public function schedule() { return $this->belongsTo(Schedule::class); }
    public function zone()     { return $this->belongsTo(Zone::class); }
    public function vehicle()  { return $this->belongsTo(Vehicle::class); }
    public function driver()   { return $this->belongsTo(User::class, 'driver_id'); }
    public function helpers()  { return $this->belongsToMany(User::class, 'staff_group_helper'); }
}