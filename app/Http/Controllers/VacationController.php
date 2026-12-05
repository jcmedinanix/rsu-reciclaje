<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\User;
use App\Models\Vacation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VacationController extends Controller
{
    private const MAX_DAYS = 30; // máximo de días de vacaciones por año

    public function index()
    {
        $vacations = Vacation::with('user')->orderByDesc('id')->get();

        // Días ya descontados (solicitudes aprobadas) por persona y año
        $used = Vacation::approved()->get()
            ->groupBy(fn ($v) => $v->user_id . '-' . $v->start_date->year)
            ->map(fn ($group) => $group->sum('days'));

        return view('admin.vacations.index', [
            'vacations' => $vacations,
            'used'      => $used,
            'max'       => self::MAX_DAYS,
        ]);
    }

    public function create()
    {
        return view('admin.vacations.create', ['employees' => $this->eligibleEmployees()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data = $this->checkBusinessRules($data);

        Vacation::create($data + [
            'request_date' => today(),
            'status'       => 'pendiente',
        ]);

        return response()->json(['message' => 'Solicitud de vacaciones registrada. Estado: pendiente.']);
    }

    public function edit(Vacation $vacation)
    {
        abort_if($vacation->status !== 'pendiente', 403, 'Solo se pueden editar solicitudes pendientes.');

        $vacation->load('user');
        return view('admin.vacations.edit', compact('vacation'));
    }

    public function update(Request $request, Vacation $vacation)
    {
        if ($vacation->status !== 'pendiente') {
            return response()->json(['message' => 'Solo se pueden editar solicitudes pendientes.'], 409);
        }

        // La persona de la solicitud no se puede cambiar
        $request->merge(['user_id' => $vacation->user_id]);

        $data = $request->validate($this->rules(), $this->messages());
        $data = $this->checkBusinessRules($data, $vacation->id);

        $vacation->update($data);

        return response()->json(['message' => 'Solicitud actualizada correctamente.']);
    }

    public function destroy(Vacation $vacation)
    {
        if ($vacation->status !== 'pendiente') {
            return response()->json(['message' => 'Solo se pueden eliminar solicitudes pendientes.'], 409);
        }

        $vacation->delete();

        return response()->json(['message' => 'Solicitud eliminada correctamente.']);
    }

    // Aprobar: descuenta los días del año
    public function approve(Vacation $vacation)
    {
        if ($vacation->status !== 'pendiente') {
            return response()->json(['message' => 'Solo se pueden aprobar solicitudes pendientes.'], 409);
        }

        $year      = $vacation->start_date->year;
        $available = $this->available($vacation->user_id, $year);

        if ($vacation->days > $available) {
            return response()->json([
                'message' => "No se puede aprobar: solicita {$vacation->days} días y solo quedan {$available} disponibles en {$year}."
            ], 409);
        }

        $vacation->update(['status' => 'aprobada']);

        return response()->json([
            'message' => 'Solicitud aprobada. Se descontaron ' . $vacation->days . ' días del año ' . $year . '.'
        ]);
    }

    // Rechazar: no descuenta nada
    public function reject(Vacation $vacation)
    {
        if ($vacation->status !== 'pendiente') {
            return response()->json(['message' => 'Solo se pueden rechazar solicitudes pendientes.'], 409);
        }

        $vacation->update(['status' => 'rechazada']);

        return response()->json(['message' => 'Solicitud rechazada. No se descontaron días.']);
    }

    // Días disponibles de una persona en un año (para mostrarlos en el formulario)
    public function balance(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'year'    => ['required', 'integer'],
        ]);

        $available = $this->available((int) $request->input('user_id'), (int) $request->input('year'));

        return response()->json([
            'year'      => (int) $request->input('year'),
            'max'       => self::MAX_DAYS,
            'available' => $available,
        ]);
    }

    // ---------- Auxiliares ----------

    // Personal activo con contrato activo permanente o nombrado
    private function eligibleEmployees()
    {
        return User::whereNotNull('usertype_id')
            ->where('status', 1)
            ->whereHas('contracts', fn ($q) => $q->where('status', 1)->whereIn('type', ['permanente', 'nombrado']))
            ->orderBy('lastname')
            ->get()
            ->mapWithKeys(fn ($u) => [$u->id => "{$u->lastname} {$u->name} - {$u->dni}"]);
    }

    private function available(int $userId, int $year): int
    {
        $used = Vacation::approved()
            ->where('user_id', $userId)
            ->whereYear('start_date', $year)
            ->sum('days');

        return max(0, self::MAX_DAYS - (int) $used);
    }

    private function rules(): array
    {
        return [
            'user_id'    => ['required', Rule::exists('users', 'id')->whereNotNull('usertype_id')],
            'days'       => ['required', 'integer', 'min:1', 'max:' . self::MAX_DAYS],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'notes'      => ['nullable', 'max:500'],
        ];
    }

    private function messages(): array
    {
        return [
            'user_id.required'          => 'Seleccione al personal.',
            'days.required'             => 'Ingrese los días solicitados.',
            'days.min'                  => 'Debe solicitar al menos 1 día.',
            'days.max'                  => 'No se pueden solicitar más de ' . self::MAX_DAYS . ' días por año.',
            'start_date.required'       => 'La fecha de inicio es obligatoria.',
            'start_date.after_or_equal' => 'La fecha de inicio no puede ser anterior a hoy.',
        ];
    }

    // Reglas que dependen de otros datos; también calcula la fecha de fin
    private function checkBusinessRules(array $data, ?int $ignoreId = null): array
    {
        $start = Carbon::parse($data['start_date']);
        $end   = $start->copy()->addDays($data['days'] - 1);

        if ($end->year !== $start->year) {
            throw ValidationException::withMessages([
                'days' => 'Las vacaciones deben empezar y terminar en el mismo año. Divida la solicitud en dos.',
            ]);
        }

        // Solo personal con contrato activo permanente o nombrado
        $contracted = Contract::where('user_id', $data['user_id'])
            ->where('status', 1)
            ->whereIn('type', ['permanente', 'nombrado'])
            ->exists();

        if (!$contracted) {
            throw ValidationException::withMessages([
                'user_id' => 'Solo el personal nombrado o con contrato permanente (activo) puede solicitar vacaciones.',
            ]);
        }

        // Sin cruces con otras solicitudes pendientes o aprobadas
        $overlap = Vacation::where('user_id', $data['user_id'])
            ->whereIn('status', ['pendiente', 'aprobada'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start)
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'start_date' => 'Las fechas coinciden con otra solicitud pendiente o aprobada de este personal.',
            ]);
        }

        // No pedir más días de los disponibles
        $available = $this->available($data['user_id'], $start->year);

        if ($data['days'] > $available) {
            throw ValidationException::withMessages([
                'days' => "Solo tiene {$available} días disponibles en {$start->year}.",
            ]);
        }

        $data['end_date'] = $end->toDateString();

        return $data;
    }
}