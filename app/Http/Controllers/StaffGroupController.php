<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\StaffGroup;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Zone;
use App\Models\Contract;
use Illuminate\Http\Request;

class StaffGroupController extends Controller
{
    public function index()
    {
        $groups = StaffGroup::with(['schedule', 'zone', 'vehicle', 'driver', 'helpers'])
            ->orderBy('name')
            ->get();

        return view('admin.staffgroups.index', compact('groups'));
    }

    private function formData(): array
    {
        return [
            'schedules' => Schedule::orderBy('time_start')->get(),
            'zones'     => Zone::active()->orderBy('name')->get(),
            'vehicles'  => Vehicle::orderBy('name')->get(),
            'drivers'   => $this->staffByType('Conductor'),
            'helpers'   => $this->staffByType('Ayudante'),
        ];
    }

    private function staffByType(string $type)
    {
        return User::where('status', 1)
            ->whereHas('usertype', fn ($q) => $q->where('name', $type))
            ->orderBy('lastname')->orderBy('name')
            ->get();
    }

    public function create()
    {
        return view('admin.staffgroups.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $group = StaffGroup::create($data);
        $group->helpers()->sync($request->input('helpers', []));

        return response()->json(['message' => 'Grupo de personal creado correctamente.']);
    }

    public function edit(StaffGroup $staffgroup)
    {
        return view('admin.staffgroups.edit', $this->formData() + ['group' => $staffgroup->load('helpers')]);
    }

    public function update(Request $request, StaffGroup $staffgroup)
    {
        $data = $this->validated($request, $staffgroup->id);

        $staffgroup->update($data);
        $staffgroup->helpers()->sync($request->input('helpers', []));

        return response()->json(['message' => 'Grupo de personal actualizado correctamente.']);
    }

    public function destroy(StaffGroup $staffgroup)
    {
        $staffgroup->delete();

        return response()->json(['message' => 'Grupo de personal eliminado correctamente.']);
    }
    public function availability(Request $request)
{
    $days = array_map('intval', $request->input('days', []));
    $scheduleId = $request->input('schedule_id');
    $ignoreId = $request->input('group_id');

    $people = [];
    if ($request->filled('driver_id')) {
        $people[] = ['id' => (int) $request->driver_id, 'role' => 'Conductor'];
    }
    foreach ($request->input('helpers', []) as $hid) {
        $people[] = ['id' => (int) $hid, 'role' => 'Ayudante'];
    }

    $result = [];
    foreach ($people as $p) {
        $user = User::find($p['id']);
        if (!$user) {
            continue;
        }

        $problems = [];

        if (!$this->hasActiveContract($user->id)) {
            $problems[] = 'No tiene un contrato vigente';
        }

        if ($scheduleId && $days) {
            $others = StaffGroup::where('status', 1)
                ->where('schedule_id', $scheduleId)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->where(function ($q) use ($user) {
                    $q->where('driver_id', $user->id)
                      ->orWhereHas('helpers', fn ($h) => $h->where('users.id', $user->id));
                })
                ->get();

            foreach ($others as $other) {
                $common = array_values(array_intersect($days, $other->days ?? []));
                if ($common) {
                    $names = collect($common)->sort()->map(fn ($d) => StaffGroup::DAYS[$d])->implode(', ');
                    $problems[] = "Ya está en el grupo {$other->name} en el mismo turno ({$names})";
                }
            }
        }

        $result[] = [
            'name'     => $user->full_name,
            'dni'      => $user->dni,
            'role'     => $p['role'],
            'ok'       => empty($problems),
            'problems' => $problems,
        ];
    }

    return response()->json($result);
}

private function hasActiveContract(int $userId): bool
{
    $today = now()->toDateString();

    return Contract::where('user_id', $userId)
        ->where('status', 1)
        ->whereDate('start_date', '<=', $today)
        ->where(function ($q) use ($today) {
            $q->whereNull('end_date')->orWhereDate('end_date', '>=', $today);
        })
        ->exists();
}
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:staff_groups,name' . ($ignoreId ? ',' . $ignoreId : ''),
            'schedule_id' => 'required|exists:schedules,id',
            'zone_id'     => 'required|exists:zones,id',
            'vehicle_id'  => 'required|exists:vehicles,id',
            'days'        => 'required|array|min:1',
            'days.*'      => 'integer|between:1,7',
            'driver_id'   => 'nullable|exists:users,id',
            'helpers'     => 'nullable|array',
            'helpers.*'   => 'exists:users,id',
            'status'      => 'required|in:0,1',
        ], [
            'name.required'        => 'Ingrese el nombre del grupo.',
            'name.unique'          => 'Ya existe un grupo con ese nombre.',
            'schedule_id.required' => 'Seleccione un turno.',
            'zone_id.required'     => 'Seleccione una zona.',
            'vehicle_id.required'  => 'Seleccione un vehículo.',
            'days.required'        => 'Seleccione al menos un día de trabajo.',
            'days.min'             => 'Seleccione al menos un día de trabajo.',
        ]);

        $helpers = $request->input('helpers', []);
        if (in_array($request->driver_id, $helpers)) {
            abort(response()->json(['errors' => ['driver_id' => ['El conductor no puede ser también ayudante.']]], 422));
        }

        $vehicle = Vehicle::find($request->vehicle_id);
        $capacity = (int) ($vehicle->occupant_capacity ?? 0);
        if ($capacity > 0 && count($helpers) > max($capacity - 1, 0)) {
            abort(response()->json(['errors' => ['helpers' => ["El vehículo permite máximo " . ($capacity - 1) . " ayudante(s)."]]], 422));
        }

        return [
            'name'        => $request->name,
            'schedule_id' => $request->schedule_id,
            'zone_id'     => $request->zone_id,
            'vehicle_id'  => $request->vehicle_id,
            'days'        => array_map('intval', $request->days),
            'driver_id'   => $request->driver_id ?: null,
            'status'      => (bool) $request->status,
        ];
    }
}