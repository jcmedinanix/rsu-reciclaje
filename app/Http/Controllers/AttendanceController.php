<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with(['user', 'schedule'])->orderByDesc('date')->orderByDesc('time');

        if ($from = $request->input('from')) {
            $query->whereDate('date', '>=', $from);
        }
        if ($to = $request->input('to')) {
            $query->whereDate('date', '<=', $to);
        }
        if ($q = trim((string) $request->input('q'))) {
            $query->whereHas('user', function ($u) use ($q) {
                $u->where(function ($w) use ($q) {
                    $w->where('dni', 'like', "%{$q}%")
                      ->orWhere('name', 'like', "%{$q}%")
                      ->orWhere('lastname', 'like', "%{$q}%");
                });
            });
        }

        $attendances = $query->limit(1000)->get();

        return view('admin.attendances.index', compact('attendances'));
    }

    public function create()
    {
        $employees = User::whereNotNull('usertype_id')
            ->where('status', 1)
            ->orderBy('lastname')
            ->get()
            ->mapWithKeys(fn ($u) => [$u->id => "{$u->lastname} {$u->name} - {$u->dni}"]);

        return view('admin.attendances.create', compact('employees'));
    }

    // Datos para el panel informativo y la ayuda de turno/tipo
    public function preview(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'date'    => ['required', 'date'],
            'time'    => ['required'],
        ]);

        $user   = User::findOrFail($request->input('user_id'));
        $status = $request->input('status', 'presente');
        $r      = $this->resolve($user->id, $request->input('date'), $request->input('time'), $status);

        $records = Attendance::with('schedule')
            ->where('user_id', $user->id)
            ->whereDate('date', $request->input('date'))
            ->orderBy('time')
            ->get()
            ->map(fn ($a) => [
                'time'     => substr($a->time, 0, 5),
                'type'     => $a->type,
                'status'   => $a->status,
                'schedule' => $a->schedule->name ?? '-',
            ]);

        return response()->json([
            'employee' => [
                'full_name' => $user->full_name,
                'dni'       => $user->dni,
                'email'     => $user->email,
                'phone'     => $user->phone ?: 'No registrado',
            ],
            'schedule' => $r['schedule'] ? [
                'label' => $r['schedule']->name . ' (' . substr($r['schedule']->time_start, 0, 5)
                         . ' - ' . substr($r['schedule']->time_end, 0, 5) . ')',
            ] : null,
            'type'    => $r['type'],
            'error'   => $r['error'],
            'records' => $records,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')->whereNotNull('usertype_id')->where('status', 1)],
            'date'    => ['required', 'date', 'before_or_equal:today'],
            'time'    => ['required', 'date_format:H:i'],
            'status'  => ['required', 'in:presente,ausente'],
            'notes'   => ['nullable', 'max:500'],
        ], [
            'user_id.required'      => 'Seleccione al personal.',
            'user_id.exists'        => 'El personal seleccionado no es válido o está inactivo.',
            'date.before_or_equal'  => 'La fecha no puede ser futura.',
            'time.date_format'      => 'La hora debe tener el formato HH:MM.',
        ]);

        $r = $this->resolve($data['user_id'], $data['date'], $data['time'], $data['status']);

        if ($r['error']) {
            throw ValidationException::withMessages(['time' => $r['error']]);
        }

        // La salida debe ser posterior a la entrada
        if ($r['type'] === 'salida' && $r['last']) {
            $entrada = Carbon::parse($r['last']->date->toDateString() . ' ' . $r['last']->time);
            $salida  = Carbon::parse($data['date'] . ' ' . $data['time']);

            if ($salida->lte($entrada)) {
                throw ValidationException::withMessages([
                    'time' => 'La hora de salida debe ser posterior a la entrada (' . substr($r['last']->time, 0, 5) . ').',
                ]);
            }
        }

        Attendance::create([
            'user_id'     => $data['user_id'],
            'schedule_id' => $r['schedule']->id,
            'date'        => $data['date'],
            'time'        => $data['time'] . ':00',
            'type'        => $r['type'],
            'status'      => $data['status'],
            'notes'       => $data['notes'] ?? null,
        ]);

        return response()->json(['message' => 'Asistencia registrada correctamente (' . ucfirst($r['type']) . ').']);
    }

    public function edit(Attendance $attendance)
    {
        $attendance->load(['user', 'schedule']);
        return view('admin.attendances.edit', compact('attendance'));
    }

    // Solo se pueden corregir el estado y las notas
    public function update(Request $request, Attendance $attendance)
    {
        $data = $request->validate([
            'status' => ['required', 'in:presente,ausente'],
            'notes'  => ['nullable', 'max:500'],
        ]);

        if ($data['status'] !== $attendance->status && $attendance->schedule) {
            $total = $this->shiftRecords(
                $attendance->user_id,
                $attendance->date->toDateString(),
                $attendance->time,
                $attendance->schedule
            )->count();

            if ($total > 1) {
                throw ValidationException::withMessages([
                    'status' => 'No se puede cambiar el estado: el turno tiene más de un registro. Elimine los registros y vuelva a registrar.',
                ]);
            }
        }

        $attendance->update($data);

        return response()->json(['message' => 'Asistencia actualizada correctamente.']);
    }

    public function destroy(Attendance $attendance)
    {
        // No se puede borrar la entrada si ya existe la salida del mismo turno
        if ($attendance->type === 'entrada' && $attendance->status === 'presente' && $attendance->schedule) {
            $haySalida = $this->shiftRecords(
                $attendance->user_id,
                $attendance->date->toDateString(),
                $attendance->time,
                $attendance->schedule
            )->where('type', 'salida')->where('status', 'presente')->exists();

            if ($haySalida) {
                return response()->json([
                    'message' => 'No se puede eliminar la entrada: primero elimine la salida de ese turno.'
                ], 409);
            }
        }

        $attendance->delete();

        return response()->json(['message' => 'Asistencia eliminada correctamente.']);
    }

    // ---------- Auxiliares ----------

    // Registros del mismo turno (maneja turnos que cruzan la medianoche)
    private function shiftRecords(int $userId, string $date, string $time, Schedule $schedule)
    {
        $time  = Carbon::parse($time)->format('H:i:s');
        $query = Attendance::where('user_id', $userId)->where('schedule_id', $schedule->id);

        if ($schedule->time_start > $schedule->time_end) {
            $day = Carbon::parse($date);
            if ($time < $schedule->time_end) {
                $day = $day->subDay(); // madrugada: pertenece al turno del día anterior
            }

            return $query->where(function ($w) use ($day, $schedule) {
                $w->where(fn ($a) => $a->whereDate('date', $day)->where('time', '>=', $schedule->time_start))
                  ->orWhere(fn ($a) => $a->whereDate('date', $day->copy()->addDay())->where('time', '<', $schedule->time_end));
            })->orderBy('date')->orderBy('time');
        }

        return $query->whereDate('date', $date)->orderBy('time');
    }

    // Calcula turno y tipo (entrada/salida) para una persona, fecha y hora
    private function resolve(int $userId, string $date, string $time, string $status): array
    {
        $time     = Carbon::parse($time)->format('H:i:s');
        $schedule = Schedule::forTime($time);

        $result = ['schedule' => $schedule, 'type' => null, 'error' => null, 'last' => null];

        if (!$schedule) {
            $result['error'] = 'No hay un turno configurado para esa hora.';
            return $result;
        }

        $records = $this->shiftRecords($userId, $date, $time, $schedule)->get();
        $present = $records->where('status', 'presente');

        if ($status === 'ausente') {
            $result['type'] = 'entrada';

            if ($present->isNotEmpty()) {
                $result['error'] = 'El personal ya registró asistencia en este turno.';
            } elseif ($records->where('status', 'ausente')->isNotEmpty()) {
                $result['error'] = 'La ausencia de este turno ya fue registrada.';
            }

            return $result;
        }

        $last = $present->last();
        $result['last'] = $last;

        if (!$last) {
            $result['type'] = 'entrada';
        } elseif ($last->type === 'entrada') {
            $result['type'] = 'salida';
        } else {
            $result['error'] = 'Ya se registraron la entrada y la salida de este turno.';
        }

        return $result;
    }
}