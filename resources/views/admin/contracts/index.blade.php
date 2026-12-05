@extends('adminlte::page')

@section('title', 'Contratos')

@section('content_header')
    <h1><i class="fas fa-file-contract"></i> Lista de Contratos</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-end">
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo Contrato</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Empleado</th>
                        <th>Tipo de contrato</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Salario</th>
                        <th>Posición</th>
                        <th>Activo</th>
                        <th width="90">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contracts as $contract)
                        <tr>
                            <td>{{ $contract->user->dni }}</td>
                            <td>{{ $contract->user->name }} {{ $contract->user->lastname }}</td>
                            <td><span class="badge bg-info text-dark">{{ ucfirst($contract->type) }}</span></td>
                            <td>{{ $contract->start_date->format('d/m/Y') }}</td>
                            <td>{{ $contract->end_date ? $contract->end_date->format('d/m/Y') : '-' }}</td>
                            <td><span class="badge bg-success">S/ {{ number_format($contract->salary, 2) }}</span></td>
                            <td>{{ $contract->user->usertype->name ?? '-' }}</td>
                            <td>
                                @if (!$contract->status)
                                    <span class="badge bg-secondary">Inactivo</span>
                                @elseif ($contract->end_date && $contract->end_date->isPast())
                                    <span class="badge bg-warning text-dark">Vencido</span>
                                @else
                                    <span class="badge bg-success">Activo</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $contract->id }}" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar" title="Desactivar"
                                        data-url="{{ route('contracts.destroy', $contract->id) }}"
                                        {{ $contract->status ? '' : 'disabled' }}>
                                    <i class="bi bi-slash-circle"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.modal')
@stop

@section('js')
<script>
    const CRUD = {
        csrf: '{{ csrf_token() }}',
        createUrl: "{{ route('contracts.create') }}",
        editUrl: "{{ route('contracts.edit', ':id') }}",
        newTitle: '<i class="bi bi-file-earmark-text"></i> Nuevo Contrato',
        editTitle: '<i class="bi bi-file-earmark-text"></i> Editar Contrato',
        emptyText: 'No hay contratos registrados',
        deleteTitle: 'Desactivar contrato?',
        deleteText: 'El personal dejará de estar disponible para la programación.',
        deleteButton: 'Si, desactivar',
        tableOptions: { scrollX: true }
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop