<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::orderBy('time_start')->get();
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('admin.schedules.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $this->checkOverlap($data);

        Schedule::create($data);

        return response()->json(['message' => 'Turno registrado correctamente.']);
    }

    public function edit(Schedule $schedule)
    {
        return view('admin.schedules.edit', compact('schedule'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $data = $request->validate($this->rules($schedule->id), $this->messages());
        $this->checkOverlap($data, $schedule->id);

        $schedule->update($data);

        return response()->json(['message' => 'Turno actualizado correctamente.']);
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->attendances()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: el turno tiene asistencias registradas.'
            ], 409);
        }

        $schedule->delete();

        return response()->json(['message' => 'Turno eliminado correctamente.']);
    }

    // ---------- Auxiliares ----------

    private function rules(?int $id = null): array
    {
        return [
            'name'        => ['required', 'min:3', 'max:100', Rule::unique('schedules', 'name')->ignore($id)],
            'time_start'  => ['required', 'date_format:H:i'],
            'time_end'    => ['required', 'date_format:H:i', 'different:time_start'],
            'description' => ['nullable', 'max:255'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required'       => 'El nombre del turno es obligatorio.',
            'name.min'            => 'El nombre debe tener al menos 3 caracteres.',
            'name.unique'         => 'Ya existe un turno con ese nombre.',
            'time_start.required' => 'La hora de inicio es obligatoria.',
            'time_start.date_format' => 'La hora de inicio no es válida.',
            'time_end.required'   => 'La hora de término es obligatoria.',
            'time_end.date_format' => 'La hora de término no es válida.',
            'time_end.different'  => 'La hora de término debe ser distinta a la de inicio.',
        ];
    }

    private function toMinutes(string $time): int
    {
        [$h, $m] = explode(':', $time);
        return ((int) $h * 60) + (int) $m;
    }

    // Un turno se divide en tramos del día; si cruza la medianoche son dos tramos
    private function segments(string $start, string $end): array
    {
        $s = $this->toMinutes($start);
        $e = $this->toMinutes($end);

        return $s < $e ? [[$s, $e]] : [[$s, 1440], [0, $e]];
    }

    // Impide que dos turnos se crucen
    private function checkOverlap(array $data, ?int $ignoreId = null): void
    {
        $new = $this->segments($data['time_start'], $data['time_end']);

        $others = Schedule::when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->get();

        foreach ($others as $other) {
            $start = substr($other->time_start, 0, 5);
            $end   = substr($other->time_end, 0, 5);

            foreach ($new as [$a1, $a2]) {
                foreach ($this->segments($start, $end) as [$b1, $b2]) {
                    if ($a1 < $b2 && $b1 < $a2) {
                        throw ValidationException::withMessages([
                            'time_start' => "El horario se cruza con el turno {$other->name} ({$start} - {$end}).",
                        ]);
                    }
                }
            }
        }
    }
}