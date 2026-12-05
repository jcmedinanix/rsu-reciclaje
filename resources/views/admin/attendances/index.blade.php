@extends('adminlte::page')

@section('title', 'Asistencias')

@section('content_header')
    <h1><i class="fas fa-user-clock"></i> Listado de Asistencias</h1>
@stop

@section('content')
    {{-- Filtros --}}
    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('attendances.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="fw-bold">Fecha de inicio</label>
                    <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Fecha de fin</label>
                    <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Buscar empleado</label>
                    <input type="text" name="q" class="form-control" placeholder="DNI, nombre o apellido..."
                           value="{{ request('q') }}">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-dark"><i class="bi bi-funnel-fill"></i> Filtrar</button>
                    <a href="{{ route('attendances.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-eraser"></i> Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-end">
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Agregar nueva asistencia</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Empleado</th>
                        <th>Fecha y Hora</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Turno</th>
                        <th>Notas</th>
                        <th width="90">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($attendances as $attendance)
                        <tr>
                            <td><code>{{ $attendance->user->dni }}</code></td>
                            <td>{{ $attendance->user->full_name }}</td>
                            <td>{{ $attendance->date->format('d/m/Y') }} {{ substr($attendance->time, 0, 5) }}</td>
                            <td>
                                <span class="badge {{ $attendance->type === 'entrada' ? 'bg-success' : 'bg-primary' }}">
                                    {{ ucfirst($attendance->type) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $attendance->status === 'presente' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </td>
                            <td><span class="badge bg-info text-dark">{{ $attendance->schedule->name ?? '-' }}</span></td>
                            <td>{{ $attendance->notes ?: '-' }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $attendance->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar"
                                        data-url="{{ route('attendances.destroy', $attendance->id) }}">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.modal', ['size' => 'modal-lg'])
@stop

@section('js')
<script>
    const CRUD = {
        csrf: '{{ csrf_token() }}',
        createUrl: "{{ route('attendances.create') }}",
        editUrl: "{{ route('attendances.edit', ':id') }}",
        newTitle: '<i class="bi bi-person-check"></i> Nueva Asistencia',
        editTitle: '<i class="bi bi-person-check"></i> Editar Asistencia',
        emptyText: 'No hay asistencias registradas',
        tableOptions: { scrollX: true }
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop