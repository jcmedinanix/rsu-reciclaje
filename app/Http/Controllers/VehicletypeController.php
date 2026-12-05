<?php

namespace App\Http\Controllers;

use App\Models\Vehicletype;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicletypeController extends Controller
{
    public function index()
    {
        $vehicletypes = Vehicletype::orderBy('id', 'desc')->get();
        return view('admin.vehicletypes.index', compact('vehicletypes'));
    }

    public function create()
    {
        return view('admin.vehicletypes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'min:3', 'max:100', 'unique:vehicletypes,name'],
            'description' => ['nullable'],
        ], $this->messages());

        Vehicletype::create($data);

        return response()->json(['message' => 'Tipo de vehículo registrado correctamente.']);
    }

    public function edit(Vehicletype $vehicletype)
    {
        return view('admin.vehicletypes.edit', compact('vehicletype'));
    }

    public function update(Request $request, Vehicletype $vehicletype)
    {
        $data = $request->validate([
            'name'        => ['required', 'min:3', 'max:100', Rule::unique('vehicletypes', 'name')->ignore($vehicletype->id)],
            'description' => ['nullable'],
        ], $this->messages());

        $vehicletype->update($data);

        return response()->json(['message' => 'Tipo de vehículo actualizado correctamente.']);
    }

    public function destroy(Vehicletype $vehicletype)
    {
        if ($vehicletype->vehicles()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: el tipo tiene vehículos asociados.'
            ], 409);
        }

        $vehicletype->delete();

        return response()->json(['message' => 'Tipo de vehículo eliminado correctamente.']);
    }

    private function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.min'      => 'El nombre debe tener al menos 3 caracteres.',
            'name.max'      => 'El nombre no puede superar los 100 caracteres.',
            'name.unique'   => 'Ya existe un tipo de vehículo con ese nombre.',
        ];
    }
}