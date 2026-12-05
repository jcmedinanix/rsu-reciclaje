<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class HolidayController extends Controller
{
    public function index(Request $request)
    {
        $query = Holiday::orderBy('date');

        if ($from = $request->input('from')) {
            $query->whereDate('date', '>=', $from);
        }
        if ($to = $request->input('to')) {
            $query->whereDate('date', '<=', $to);
        }
        $status = $request->input('status');
        if ($status === '1' || $status === '0') {
            $query->where('status', $status);
        }

        $holidays = $query->get();

        $stats = [
            'total'    => Holiday::count(),
            'active'   => Holiday::active()->count(),
            'upcoming' => Holiday::active()
                ->whereBetween('date', [today(), today()->addDays(30)])
                ->count(),
            'year'     => now()->year,
        ];

        return view('admin.holidays.index', compact('holidays', 'stats'));
    }

    public function create()
    {
        return view('admin.holidays.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        Holiday::create($data);

        return response()->json(['message' => 'Feriado registrado correctamente.']);
    }

    public function edit(Holiday $holiday)
    {
        return view('admin.holidays.edit', compact('holiday'));
    }

    public function update(Request $request, Holiday $holiday)
    {
        $data = $request->validate($this->rules($holiday->id), $this->messages());

        $holiday->update($data);

        return response()->json(['message' => 'Feriado actualizado correctamente.']);
    }

    public function destroy(Holiday $holiday)
    {
        $holiday->delete();

        return response()->json(['message' => 'Feriado eliminado correctamente.']);
    }

    // Carga los feriados oficiales del año actual (omite los que ya existen)
    public function loadPeru()
    {
        $year   = now()->year;
        $easter = $this->easter($year);

        $list = [
            ["$year-01-01", 'Año Nuevo'],
            [$easter->copy()->subDays(3)->toDateString(), 'Jueves Santo'],
            [$easter->copy()->subDays(2)->toDateString(), 'Viernes Santo'],
            ["$year-05-01", 'Día del Trabajo'],
            ["$year-06-07", 'Día de la Bandera'],
            ["$year-06-29", 'San Pedro y San Pablo'],
            ["$year-07-23", 'Día de la Fuerza Aérea del Perú'],
            ["$year-07-28", 'Fiestas Patrias'],
            ["$year-07-29", 'Fiestas Patrias'],
            ["$year-08-06", 'Batalla de Junín'],
            ["$year-08-30", 'Santa Rosa de Lima'],
            ["$year-10-08", 'Combate de Angamos'],
            ["$year-11-01", 'Día de Todos los Santos'],
            ["$year-12-08", 'Inmaculada Concepción'],
            ["$year-12-09", 'Batalla de Ayacucho'],
            ["$year-12-25", 'Navidad'],
        ];

        $created = 0;
        foreach ($list as [$date, $description]) {
            $holiday = Holiday::firstOrCreate(
                ['date' => $date],
                ['description' => $description, 'status' => 1]
            );

            if ($holiday->wasRecentlyCreated) {
                $created++;
            }
        }

        $skipped = count($list) - $created;

        return response()->json([
            'message' => "Se cargaron {$created} feriados del {$year}"
                       . ($skipped ? " ({$skipped} ya existían)." : '.'),
        ]);
    }

    // ---------- Auxiliares ----------

    private function rules(?int $id = null): array
    {
        return [
            'date'        => ['required', 'date', Rule::unique('holidays', 'date')->ignore($id)],
            'description' => ['required', 'min:3', 'max:150'],
            'status'      => ['required', 'in:0,1'],
        ];
    }

    private function messages(): array
    {
        return [
            'date.required'        => 'La fecha del feriado es obligatoria.',
            'date.unique'          => 'Ya existe un feriado registrado en esa fecha.',
            'description.required' => 'La descripción es obligatoria.',
            'description.min'      => 'La descripción debe tener al menos 3 caracteres.',
        ];
    }

    // Fecha de Pascua (algoritmo gregoriano) para calcular Semana Santa
    private function easter(int $year): Carbon
    {
        $a = $year % 19;
        $b = intdiv($year, 100);
        $c = $year % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $f = intdiv($b + 8, 25);
        $g = intdiv($b - $f + 1, 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $month = intdiv($h + $l - 7 * $m + 114, 31);
        $day   = (($h + $l - 7 * $m + 114) % 31) + 1;

        return Carbon::create($year, $month, $day);
    }
}