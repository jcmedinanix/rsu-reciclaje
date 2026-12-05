<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacation extends Model
{
    protected $fillable = ['user_id', 'request_date', 'start_date', 'end_date', 'days', 'status', 'notes'];

    protected $casts = [
        'request_date' => 'date',
        'start_date'   => 'date',
        'end_date'     => 'date',
    ];

    public function user() { return $this->belongsTo(User::class); }

    public function scopePending($query)  { return $query->where('status', 'pendiente'); }
    public function scopeApproved($query) { return $query->where('status', 'aprobada'); }

    // Vacaciones aprobadas que cubren una fecha (lo usaremos en la programación)
    public function scopeCovering($query, $date)
    {
        return $query->approved()->whereDate('start_date', '<=', $date)->whereDate('end_date', '>=', $date);
    }
}
