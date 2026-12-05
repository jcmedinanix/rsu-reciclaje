<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Brandmodel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BrandmodelController extends Controller
{
    public function index()
    {
        $brandmodels = Brandmodel::with('brand')->orderBy('id', 'desc')->get();
        return view('admin.brandmodels.index', compact('brandmodels'));
    }

    public function create()
    {
        $brands = Brand::orderBy('name')->pluck('name', 'id');
        return view('admin.brandmodels.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        Brandmodel::create($data);

        return response()->json(['message' => 'Modelo registrado correctamente.']);
    }

    public function edit(Brandmodel $brandmodel)
    {
        $brands = Brand::orderBy('name')->pluck('name', 'id');
        return view('admin.brandmodels.edit', compact('brandmodel', 'brands'));
    }

    public function update(Request $request, Brandmodel $brandmodel)
    {
        $data = $request->validate($this->rules($brandmodel->id), $this->messages());

        $brandmodel->update($data);

        return response()->json(['message' => 'Modelo actualizado correctamente.']);
    }

    public function destroy(Brandmodel $brandmodel)
    {
        if ($brandmodel->vehicles()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: el modelo está asignado a vehículos.'
            ], 409);
        }

        $brandmodel->delete();

        return response()->json(['message' => 'Modelo eliminado correctamente.']);
    }

    private function rules(?int $id = null): array
    {
        return [
            // El nombre no se repite dentro de la misma marca
            'name'        => ['required', 'min:3', 'max:100',
                              Rule::unique('brandmodels', 'name')
                                  ->where('brand_id', request()->input('brand_id'))
                                  ->ignore($id)],
            'code'        => ['required', 'max:50', Rule::unique('brandmodels', 'code')->ignore($id)],
            'brand_id'    => ['required', 'exists:brands,id'],
            'description' => ['nullable'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required'     => 'El nombre del modelo es obligatorio.',
            'name.min'          => 'El nombre debe tener al menos 3 caracteres.',
            'name.unique'       => 'Ya existe un modelo con ese nombre en la marca seleccionada.',
            'code.required'     => 'El código del modelo es obligatorio.',
            'code.unique'       => 'Ya existe un modelo con ese código.',
            'brand_id.required' => 'Seleccione una marca.',
            'brand_id.exists'   => 'La marca seleccionada no es válida.',
        ];
    }
}