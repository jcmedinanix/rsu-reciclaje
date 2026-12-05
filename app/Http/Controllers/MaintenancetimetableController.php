<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Maintenancetimetable;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MaintenancetimetableController extends Controller
{
    public function index(Maintenance $maintenance)
    {
        $timetables = $maintenance->timetables()
            ->with(['vehicle', 'user'])
            ->withCount('days')
            ->orderBy('weekday')
            ->orderBy('start_time')
            ->get();

        return view('admin.timetables.index', compact('maintenance', 'timetables'));
    }

    public function create(Maintenance $maintenance)
    {
        return view('admin.timetables.create', $this->formData() + ['maintenance' => $maintenance]);
    }

    public function store(Request $request, Maintenance $maintenance)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $this->checkOverlap($maintenance->id, $data);

        $timetable = null;

        // Se guarda el horario y se generan sus días automáticamente
        DB::transaction(function () use ($maintenance, $data, &$timetable) {
            $timetable = $maintenance->timetables()->create($data);
            $timetable->setRelation('maintenance', $maintenance);
            $timetable->syncDays();
        });

        $count = $timetable->days()->count();

        return response()->json([
            'message' => "Horario registrado. Se generaron {$count} " . ($count === 1 ? 'día programado.' : 'días programados.'),
        ]);
    }

    public function edit(Maintenancetimetable $timetable)
    {
        return view('admin.timetables.edit', $this->formData() + ['timetable' => $timetable]);
    }

    public function update(Request $request, Maintenancetimetable $timetable)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $this->checkOverlap($timetable->maintenance_id, $data, $timetable->id);

        DB::transaction(function () use ($timetable, $data) {
            $timetable->update($data);

            // Si cambió el día de la semana, los días generados se ajustan
            if (!$timetable->load('maintenance')->syncDays()) {
                throw ValidationException::withMessages([
                    'weekday' => 'No se puede cambiar el día: ya hay días con observación, imagen o estado registrado.',
                ]);
            }
        });

        return response()->json(['message' => 'Horario actualizado correctamente.']);
    }

    // Elimina el horario junto con todos sus días generados (y sus imágenes)
    public function destroy(Maintenancetimetable $timetable)
    {
        $count = 0;

        DB::transaction(function () use ($timetable, &$count) {
            foreach ($timetable->days as $day) {
                if ($day->image) {
                    Storage::disk('public')->delete($day->image);
                }
                $day->delete();
                $count++;
            }

            $timetable->delete();
        });

        return response()->json([
            'message' => "Horario eliminado junto con {$count} " . ($count === 1 ? 'día generado.' : 'días generados.'),
        ]);
    }

    // ---------- Auxiliares ----------

    private function formData(): array
    {
        return [
            'vehicles' => Vehicle::where('status', 1)->orderBy('name')->get()
                ->mapWithKeys(fn ($v) => [$v->id => "{$v->name} - {$v->plate}"]),

            'employees' => User::with('usertype')->whereNotNull('usertype_id')->where('status', 1)
                ->orderBy('lastname')->get()
                ->mapWithKeys(fn ($u) => [$u->id => "{$u->lastname} {$u->name} ({$u->usertype->name})"]),

            'types'    => Maintenancetimetable::TYPES,
            'weekdays' => Maintenancetimetable::WEEKDAYS,
        ];
    }

    private function rules(): array
    {
        return [
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'user_id'    => ['required', Rule::exists('users', 'id')->whereNotNull('usertype_id')],
            'type'       => ['required', Rule::in(array_keys(Maintenancetimetable::TYPES))],
            'weekday'    => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i', 'after:start_time'],
        ];
    }

    private function messages(): array
    {
        return [
            'vehicle_id.required' => 'Seleccione el vehículo.',
            'user_id.required'    => 'Seleccione al responsable.',
            'type.required'       => 'Seleccione el tipo de mantenimiento.',
            'weekday.required'    => 'Seleccione el día de la semana.',
            'start_time.required' => 'La hora de inicio es obligatoria.',
            'end_time.required'   => 'La hora de fin es obligatoria.',
            'end_time.after'      => 'La hora de fin debe ser posterior a la hora de inicio.',
        ];
    }

    // Mismo vehículo, mismo día de la semana y horas que se cruzan: no se permite
    private function checkOverlap(int $maintenanceId, array $data, ?int $ignoreId = null): void
    {
        $other = Maintenancetimetable::where('maintenance_id', $maintenanceId)
            ->where('vehicle_id', $data['vehicle_id'])
            ->where('weekday', $data['weekday'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('start_time', '<', $data['end_time'] . ':00')
            ->where('end_time', '>', $data['start_time'] . ':00')
            ->first();

        if ($other) {
            $dia = Maintenancetimetable::WEEKDAYS[$data['weekday']];

            throw ValidationException::withMessages([
                'start_time' => "El vehículo ya tiene un mantenimiento programado el {$dia} de "
                    . substr($other->start_time, 0, 5) . ' a ' . substr($other->end_time, 0, 5)
                    . ', que se cruza con este horario.',
            ]);
        }
    }
}