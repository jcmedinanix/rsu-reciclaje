<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenances = Maintenance::withCount('timetables')->orderByDesc('start_date')->get();
        return view('admin.maintenances.index', compact('maintenances'));
    }

    public function create()
    {
        return view('admin.maintenances.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $this->checkOverlap($data);

        Maintenance::create($data);

        return response()->json(['message' => 'Mantenimiento registrado correctamente.']);
    }

    public function edit(Maintenance $maintenance)
    {
        return view('admin.maintenances.edit', compact('maintenance'));
    }

    public function update(Request $request, Maintenance $maintenance)
    {
        $data = $request->validate($this->rules($maintenance->id), $this->messages());
        $this->checkOverlap($data, $maintenance->id);

        // Si cambia el rango de fechas, los días de sus horarios se ajustan al nuevo rango
        DB::transaction(function () use ($maintenance, $data) {
            $maintenance->update($data);

            foreach ($maintenance->timetables as $timetable) {
                $timetable->setRelation('maintenance', $maintenance);

                if (!$timetable->syncDays()) {
                    throw ValidationException::withMessages([
                        'start_date' => 'No se pueden cambiar las fechas: hay días con observación, imagen o estado registrado fuera del nuevo rango.',
                    ]);
                }
            }
        });

        return response()->json(['message' => 'Mantenimiento actualizado correctamente.']);
    }

    public function destroy(Maintenance $maintenance)
    {
        if ($maintenance->timetables()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: el mantenimiento tiene horarios registrados. Elimine primero sus horarios.'
            ], 409);
        }

        $maintenance->delete();

        return response()->json(['message' => 'Mantenimiento eliminado correctamente.']);
    }

    // ---------- Auxiliares ----------

    private function rules(?int $id = null): array
    {
        return [
            'name'       => ['required', 'min:3', 'max:100', Rule::unique('maintenances', 'name')->ignore($id)],
            'start_date' => ['required', 'date'],
            'end_date'   => ['required', 'date', 'after_or_equal:start_date'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required'       => 'El nombre del mantenimiento es obligatorio.',
            'name.min'            => 'El nombre debe tener al menos 3 caracteres.',
            'name.unique'         => 'Ya existe un mantenimiento con ese nombre.',
            'start_date.required' => 'La fecha de inicio es obligatoria.',
            'end_date.required'   => 'La fecha de fin es obligatoria.',
            'end_date.after_or_equal' => 'La fecha de inicio no puede ser mayor a la fecha de fin.',
        ];
    }

    // Los rangos de fechas de dos mantenimientos no pueden cruzarse
    private function checkOverlap(array $data, ?int $ignoreId = null): void
    {
        $other = Maintenance::when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->whereDate('start_date', '<=', $data['end_date'])
            ->whereDate('end_date', '>=', $data['start_date'])
            ->first();

        if ($other) {
            throw ValidationException::withMessages([
                'start_date' => "Las fechas se solapan con el mantenimiento \"{$other->name}\" ("
                    . $other->start_date->format('d/m/Y') . ' - ' . $other->end_date->format('d/m/Y') . ').',
            ]);
        }
    }
}