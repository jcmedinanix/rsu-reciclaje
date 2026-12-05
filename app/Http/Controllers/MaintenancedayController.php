<?php

namespace App\Http\Controllers;

use App\Models\Maintenanceday;
use App\Models\Maintenancetimetable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaintenancedayController extends Controller
{
    public function index(Maintenancetimetable $timetable)
    {
        $timetable->load(['maintenance', 'vehicle', 'user']);
        $days = $timetable->days()->orderBy('date')->get();

        return view('admin.maintenancedays.index', compact('timetable', 'days'));
    }

    public function edit(Maintenanceday $day)
    {
        return view('admin.maintenancedays.edit', compact('day'));
    }

    public function update(Request $request, Maintenanceday $day)
    {
        $data = $request->validate([
            'observation' => ['nullable', 'max:500'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'done'        => ['required', 'in:0,1'],
        ], [
            'observation.max' => 'La observación no puede superar los 500 caracteres.',
            'image.image'     => 'El archivo debe ser una imagen (JPG, PNG, GIF).',
            'image.max'       => 'La imagen no puede superar los 2 MB.',
        ]);

        if ($request->hasFile('image')) {
            if ($day->image) {
                Storage::disk('public')->delete($day->image);
            }
            $day->image = $request->file('image')->store('maintenance', 'public');
        }

        $day->observation = $data['observation'] ?? null;
        $day->status      = (int) $data['done'] === 1 ? 'realizado' : 'no_realizado';
        $day->save();

        return response()->json(['message' => 'Día de mantenimiento actualizado correctamente.']);
    }
}