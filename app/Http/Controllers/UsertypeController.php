<?php

namespace App\Http\Controllers;

use App\Models\Usertype;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsertypeController extends Controller
{
    public function index()
    {
        $usertypes = Usertype::withCount('users')->orderBy('id')->get();
        return view('admin.usertypes.index', compact('usertypes'));
    }

    public function create()
    {
        return view('admin.usertypes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        Usertype::create($data); // 'protected' queda en falso por defecto

        return response()->json(['message' => 'Tipo de personal registrado correctamente.']);
    }

    public function edit(Usertype $usertype)
    {
        return view('admin.usertypes.edit', compact('usertype'));
    }

    public function update(Request $request, Usertype $usertype)
    {
        $data = $request->validate($this->rules($usertype->id), $this->messages());

        // Los tipos predefinidos conservan su nombre
        if ($usertype->protected) {
            $data['name'] = $usertype->name;
        }

        $usertype->update($data);

        return response()->json(['message' => 'Tipo de personal actualizado correctamente.']);
    }

    public function destroy(Usertype $usertype)
    {
        if ($usertype->protected) {
            return response()->json([
                'message' => 'Los tipos Conductor y Ayudante son predefinidos y no pueden eliminarse.'
            ], 403);
        }

        if ($usertype->users()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: hay personal con este tipo.'
            ], 409);
        }

        $usertype->delete();

        return response()->json(['message' => 'Tipo de personal eliminado correctamente.']);
    }

    private function rules(?int $id = null): array
    {
        return [
            'name'        => ['required', 'min:3', 'max:100', Rule::unique('usertypes', 'name')->ignore($id)],
            'description' => ['nullable'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.min'      => 'El nombre debe tener al menos 3 caracteres.',
            'name.unique'   => 'Ya existe un tipo de personal con ese nombre.',
        ];
    }
}