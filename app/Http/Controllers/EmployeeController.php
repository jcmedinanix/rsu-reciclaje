<?php

namespace App\Http\Controllers;

use App\Models\Usertype;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::with('usertype')
            ->whereNotNull('usertype_id')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employees.create', [
            'usertypes' => Usertype::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $this->normalize($request);
        $data = $request->validate($this->rules($request), $this->messages());

        $data['password'] = bcrypt($data['password']);

        if ($request->hasFile('photo')) {
            $data['profile_photo_path'] = $request->file('photo')->store('employees', 'public');
        }

        User::create(Arr::except($data, ['photo']));

        return response()->json(['message' => 'Personal registrado correctamente.']);
    }

    public function edit(User $employee)
    {
        abort_if(is_null($employee->usertype_id), 404);

        return view('admin.employees.edit', [
            'employee'  => $employee,
            'usertypes' => Usertype::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function update(Request $request, User $employee)
    {
        abort_if(is_null($employee->usertype_id), 404);

        $this->normalize($request);
        $data = $request->validate($this->rules($request, $employee->id), $this->messages());

        // Contraseña: solo se cambia si se escribió una nueva
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        // Foto: solo se reemplaza si se eligió otra
        if ($request->hasFile('photo')) {
            if ($employee->profile_photo_path) {
                Storage::disk('public')->delete($employee->profile_photo_path);
            }
            $data['profile_photo_path'] = $request->file('photo')->store('employees', 'public');
        }

        $employee->update(Arr::except($data, ['photo']));

        return response()->json(['message' => 'Personal actualizado correctamente.']);
    }

    public function destroy(User $employee)
    {
        abort_if(is_null($employee->usertype_id), 404);

        if ($employee->contracts()->exists() || $employee->attendances()->exists() || $employee->vacations()->exists() || $employee->maintenancetimetables()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: el personal tiene contratos o asistencias registradas. Puede desactivarlo cambiando su estado.'
            ], 409);
        }

        if ($employee->profile_photo_path) {
            Storage::disk('public')->delete($employee->profile_photo_path);
        }
        $employee->delete();

        return response()->json(['message' => 'Personal eliminado correctamente.']);
    }

    // ---------- Auxiliares ----------

    private function normalize(Request $request): void
    {
        $request->merge([
            'license'  => strtoupper(trim((string) $request->input('license'))),
            'email'    => strtolower(trim((string) $request->input('email'))),
            'name'     => trim((string) $request->input('name')),
            'lastname' => trim((string) $request->input('lastname')),
        ]);
    }

    private function rules(Request $request, ?int $id = null): array
    {
        // La licencia es obligatoria solo si el tipo elegido es "Conductor"
        $driverId  = Usertype::where('name', 'Conductor')->value('id');
        $isDriver  = $driverId && (int) $request->input('usertype_id') === (int) $driverId;

        return [
            'dni'         => ['required', 'digits:8', Rule::unique('users', 'dni')->ignore($id)],
            'usertype_id' => ['required', 'exists:usertypes,id'],
            'name'        => ['required', 'min:2', 'max:100'],
            'lastname'    => ['required', 'min:2', 'max:100'],
            'birthdate'   => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->toDateString()],
            'phone'       => ['nullable', 'regex:/^9[0-9]{8}$/'],
            'email'       => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'status'      => ['required', 'in:0,1'],
            'password'    => $id ? ['nullable', 'min:6'] : ['required', 'min:6'],
            'address'     => ['required', 'min:10', 'max:255'],
            'license'     => ['nullable', Rule::requiredIf($isDriver), 'regex:/^[A-Z][0-9]{8}$/',
                              Rule::unique('users', 'license')->ignore($id)],
            'photo'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'dni.required'         => 'El DNI es obligatorio.',
            'dni.digits'           => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique'           => 'Ya existe personal con ese DNI.',
            'usertype_id.required' => 'Seleccione el tipo de personal.',
            'name.required'        => 'Los nombres son obligatorios.',
            'lastname.required'    => 'Los apellidos son obligatorios.',
            'birthdate.required'   => 'La fecha de nacimiento es obligatoria.',
            'birthdate.before_or_equal' => 'El personal debe ser mayor de 18 años.',
            'phone.regex'          => 'El teléfono debe tener 9 dígitos y empezar con 9.',
            'email.required'       => 'El correo electrónico es obligatorio.',
            'email.email'          => 'Ingrese un correo electrónico válido.',
            'email.unique'         => 'Ya existe personal con ese correo.',
            'password.required'    => 'La contraseña es obligatoria.',
            'password.min'         => 'La contraseña debe tener al menos 6 caracteres.',
            'address.required'     => 'La dirección es obligatoria.',
            'address.min'          => 'La dirección debe tener al menos 10 caracteres.',
            'license.required'     => 'La licencia es obligatoria para los conductores.',
            'license.regex'        => 'La licencia debe tener una letra seguida de 8 dígitos (ej: Q12345678).',
            'license.unique'       => 'Ya existe personal con esa licencia.',
            'photo.image'          => 'La foto debe ser una imagen (JPG, PNG, GIF).',
            'photo.max'            => 'La foto no puede superar los 2 MB.',
        ];
    }
}