<?php

namespace App\Http\Controllers;

use App\Models\Programming;
use App\Models\Schedule;
use App\Models\Zone;
use Illuminate\Http\Request;

class ProgrammingController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to   = $request->input('to', now()->endOfMonth()->toDateString());

        $programmings = Programming::with(['zone', 'schedule', 'vehicle', 'driver', 'helpers'])
            ->whereBetween('date', [$from, $to])
            ->when($request->filled('zone_id'), fn ($q) => $q->where('zone_id', $request->zone_id))
            ->when($request->filled('schedule_id'), fn ($q) => $q->where('schedule_id', $request->schedule_id))
            ->orderBy('date')
            ->orderBy('schedule_id')
            ->get();

        return view('admin.programmings.index', [
            'programmings' => $programmings,
            'zones'        => Zone::orderBy('name')->get(),
            'schedules'    => Schedule::orderBy('time_start')->get(),
            'from'         => $from,
            'to'           => $to,
        ]);
    }
}