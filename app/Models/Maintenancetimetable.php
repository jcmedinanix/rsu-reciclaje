<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenancetimetable extends Model
{
    protected $table = 'maintenancetimetables';

    public const TYPES = [
        'preventivo' => 'Preventivo',
        'limpieza'   => 'Limpieza',
        'reparacion' => 'Reparación',
    ];

    public const WEEKDAYS = [
        1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves',
        5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo',
    ];

    protected $fillable = [
        'maintenance_id', 'vehicle_id', 'user_id', 'type', 'weekday', 'start_time', 'end_time',
    ];

    public function maintenance() { return $this->belongsTo(Maintenance::class); }
    public function vehicle()     { return $this->belongsTo(Vehicle::class); }
    public function user()        { return $this->belongsTo(User::class); }
    public function days()        { return $this->hasMany(Maintenanceday::class, 'timetable_id'); }

    public function getWeekdayNameAttribute(): string
    {
        return self::WEEKDAYS[$this->weekday] ?? '-';
    }

    public function getTypeNameAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    // Fechas del rango del mantenimiento que caen en el día de la semana del horario
    public function expectedDates(): array
    {
        $cursor = $this->maintenance->start_date->copy();
        $end    = $this->maintenance->end_date;
        $dates  = [];

        // Avanza hasta el primer día de la semana buscado
        while ($cursor->lte($end) && $cursor->dayOfWeekIso !== (int) $this->weekday) {
            $cursor->addDay();
        }

        // Y de ahí, de 7 en 7 días
        while ($cursor->lte($end)) {
            $dates[] = $cursor->toDateString();
            $cursor->addWeek();
        }

        return $dates;
    }

    // Deja los días generados iguales a los esperados: crea los que faltan y quita los que sobran.
    // Devuelve false si habría que borrar un día que ya tiene observación, imagen o estado.
    public function syncDays(): bool
    {
        $expected = $this->expectedDates();
        $current  = $this->days()->get();

        $toDelete = $current->filter(fn ($d) => !in_array($d->date->toDateString(), $expected));

        if ($toDelete->contains(fn ($d) => $d->hasRecord())) {
            return false;
        }

        foreach ($toDelete as $day) {
            $day->delete();
        }

        $existing = $current->map(fn ($d) => $d->date->toDateString())->all();

        foreach (array_diff($expected, $existing) as $date) {
            $this->days()->create(['date' => $date, 'status' => 'pendiente']);
        }

        return true;
    }
}