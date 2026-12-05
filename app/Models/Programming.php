<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programming extends Model
{
    protected $fillable = [
        'staff_group_id', 'zone_id', 'vehicle_id', 'schedule_id',
        'driver_id', 'date', 'status', 'notes', 'batch',
    ];

    protected $casts = ['date' => 'date'];

    public const STATUS = [
        'programado' => ['label' => 'Programado', 'class' => 'bg-info-subtle text-body'],
        'iniciado'   => ['label' => 'Iniciado',   'class' => 'bg-warning-subtle text-body'],
        'finalizado' => ['label' => 'Finalizado', 'class' => 'bg-success-subtle text-body'],
    ];

    public function group()    { return $this->belongsTo(StaffGroup::class, 'staff_group_id'); }
    public function zone()     { return $this->belongsTo(Zone::class); }
    public function vehicle()  { return $this->belongsTo(Vehicle::class); }
    public function schedule() { return $this->belongsTo(Schedule::class); }
    public function driver()   { return $this->belongsTo(User::class, 'driver_id'); }
    public function helpers()  { return $this->belongsToMany(User::class, 'programming_helper'); }
}