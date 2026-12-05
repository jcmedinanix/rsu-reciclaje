<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    //
    use HasFactory;
    protected $fillable = ['name', 'time_start', 'time_end', 'description'];

    // Devuelve el turno que corresponde a una hora (formato H:i:s). Soporta turnos que cruzan la medianoche.
    public static function forTime(string $time): ?self
    {
        foreach (self::orderBy('time_start')->get() as $schedule) {
            $start = $schedule->time_start;
            $end   = $schedule->time_end;

            $inside = $start <= $end
                ? ($time >= $start && $time < $end)
                : ($time >= $start || $time < $end);

            if ($inside) {
                return $schedule;
            }
        }

        return null;
    }
    public function attendances() { return $this->hasMany(Attendance::class); }
}
