<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::orderBy('id', 'desc')->get();
        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        unset($data['logo']);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('brands', 'public');
        }

        Brand::create($data);

        return response()->json(['message' => 'Marca registrada correctamente.']);
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $data = $request->validate($this->rules($brand->id), $this->messages());

        unset($data['logo']); // si no se elige imagen, se conserva la actual
        if ($request->hasFile('logo')) {
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }
            $data['logo'] = $request->file('logo')->store('brands', 'public');
        }

        $brand->update($data);

        return response()->json(['message' => 'Marca actualizada correctamente.']);
    }

    public function destroy(Brand $brand)
    {
        if ($brand->models()->exists() || $brand->vehicles()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: la marca tiene modelos o vehículos asociados.'
            ], 409);
        }

        if ($brand->logo) {
            Storage::disk('public')->delete($brand->logo);
        }
        $brand->delete();

        return response()->json(['message' => 'Marca eliminada correctamente.']);
    }

    private function rules(?int $id = null): array
    {
        return [
            'name'        => ['required', 'min:2', 'max:100', Rule::unique('brands', 'name')->ignore($id)],
            'description' => ['nullable'],
            'logo'        => ['nullable', 'image', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'El nombre de la marca es obligatorio.',
            'name.min'      => 'El nombre debe tener al menos 2 caracteres.',
            'name.unique'   => 'Ya existe una marca con ese nombre.',
            'logo.image'    => 'El logo debe ser una imagen (JPG, PNG, GIF).',
            'logo.max'      => 'El logo no puede superar los 2 MB.',
        ];
    }
}