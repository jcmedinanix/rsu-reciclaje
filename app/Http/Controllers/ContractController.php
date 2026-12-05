<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ContractController extends Controller
{
    public function index()
    {
        $contracts = Contract::with('user.usertype')->orderBy('id', 'desc')->get();
        return view('admin.contracts.index', compact('contracts'));
    }

    public function create()
    {
        return view('admin.contracts.create', ['employees' => $this->employees()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data = $this->checkBusinessRules($data);

        Contract::create($data);

        return response()->json(['message' => 'Contrato registrado correctamente.']);
    }

    public function edit(Contract $contract)
    {
        $contract->load('user');
        return view('admin.contracts.edit', compact('contract'));
    }

    public function update(Request $request, Contract $contract)
    {
        // A quién pertenece el contrato no se puede cambiar
        $request->merge(['user_id' => $contract->user_id]);

        $data = $request->validate($this->rules(), $this->messages());
        $data = $this->checkBusinessRules($data, $contract->id);

        $contract->update($data);

        return response()->json(['message' => 'Contrato actualizado correctamente.']);
    }

    // "Eliminar" = desactivar el contrato
    public function destroy(Contract $contract)
    {
        if (!$contract->status) {
            return response()->json(['message' => 'El contrato ya está desactivado.'], 409);
        }

        $contract->update(['status' => false]);

        return response()->json(['message' => 'Contrato desactivado correctamente.']);
    }

    // ---------- Auxiliares ----------

    // Personal activo (solo los que tienen un tipo de personal), listo para un select
    private function employees()
    {
        return User::whereNotNull('usertype_id')
            ->where('status', 1)
            ->orderBy('lastname')
            ->get()
            ->mapWithKeys(fn ($u) => [$u->id => "{$u->lastname} {$u->name} - {$u->dni}"]);
    }

    private function rules(): array
    {
        return [
            'user_id'    => ['required', Rule::exists('users', 'id')->whereNotNull('usertype_id')],
            'type'       => ['required', 'in:permanente,nombrado,temporal'],
            'start_date' => ['required', 'date'],
            'end_date'   => ['nullable', 'required_if:type,temporal', 'date', 'after:start_date'],
            'salary'     => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'probation_months' => ['nullable', 'integer', 'min:0', 'max:12'],
            'status'     => ['required', 'in:0,1'],
        ];
    }

    // Reglas que dependen de otros datos
    private function checkBusinessRules(array $data, ?int $id = null): array
    {
        if ($data['type'] === 'temporal') {
            $start = Carbon::parse($data['start_date']);
            $end   = Carbon::parse($data['end_date']);

            if ($end->gt($start->copy()->addMonths(2))) {
                throw ValidationException::withMessages([
                    'end_date' => 'Los contratos temporales no pueden durar más de 2 meses.',
                ]);
            }
        } else {
            $data['end_date'] = null; // permanente y nombrado no tienen fecha de fin
        }

        // Una persona solo puede tener un contrato activo
        if ($data['status']) {
            $otro = Contract::where('user_id', $data['user_id'])
                ->where('status', 1)
                ->when($id, fn ($q) => $q->where('id', '!=', $id))
                ->exists();

            if ($otro) {
                throw ValidationException::withMessages([
                    'user_id' => 'El personal ya tiene un contrato activo. Desactívelo antes de registrar otro.',
                ]);
            }
        }

        return $data;
    }

    private function messages(): array
    {
        return [
            'user_id.required'    => 'Seleccione al personal.',
            'user_id.exists'      => 'El personal seleccionado no es válido.',
            'type.required'       => 'Seleccione el tipo de contrato.',
            'start_date.required' => 'La fecha de inicio es obligatoria.',
            'end_date.required_if' => 'La fecha de finalización es obligatoria en contratos temporales.',
            'end_date.after'      => 'La fecha de finalización debe ser posterior a la de inicio.',
            'salary.required'     => 'El salario es obligatorio.',
            'salary.min'          => 'El salario debe ser mayor que cero.',
            'probation_months.max' => 'El período de prueba no puede superar los 12 meses.',
        ];
    }
}