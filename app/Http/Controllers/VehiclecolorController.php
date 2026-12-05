<?php

namespace App\Http\Controllers;

use App\Models\Vehiclecolor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehiclecolorController extends Controller
{
    public function index()
    {
        $colors = Vehiclecolor::orderBy('id', 'desc')->get();
        return view('admin.colors.index', compact('colors'));
    }

    public function create()
    {
        return view('admin.colors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        Vehiclecolor::create($data);

        return response()->json(['message' => 'Color registrado correctamente.']);
    }

    public function edit(Vehiclecolor $color)
    {
        return view('admin.colors.edit', compact('color'));
    }

    public function update(Request $request, Vehiclecolor $color)
    {
        $data = $request->validate($this->rules($color->id), $this->messages());

        $color->update($data);

        return response()->json(['message' => 'Color actualizado correctamente.']);
    }

    public function destroy(Vehiclecolor $color)
    {
        if ($color->vehicles()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: el color está asignado a vehículos.'
            ], 409);
        }

        $color->delete();

        return response()->json(['message' => 'Color eliminado correctamente.']);
    }

    private function rules(?int $id = null): array
    {
        return [
            'name'        => ['required', 'min:3', 'max:100', Rule::unique('vehiclecolors', 'name')->ignore($id)],
            'code'        => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'description' => ['nullable'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'El nombre del color es obligatorio.',
            'name.min'      => 'El nombre debe tener al menos 3 caracteres.',
            'name.unique'   => 'Ya existe un color con ese nombre.',
            'code.required' => 'El código del color es obligatorio.',
            'code.regex'    => 'El código debe tener el formato #RRGGBB (ejemplo: #104CAD).',
        ];
    }
}