<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
        protected $fillable = ['date', 'description', 'status'];

        protected $casts = ['date' => 'date'];

        // Solo feriados activos (los inactivos no cuentan en las validaciones)
        public function scopeActive($query)
        {
            return $query->where('status', 1);
        }

        // Nombre del día en español: lunes, martes...
        public function getDayNameAttribute(): string
        {
            return $this->date->locale('es')->translatedFormat('l');
        }
}
