@extends('adminlte::page')

@section('title', 'Turnos')

@section('content_header')
    <h1><i class="fas fa-clock"></i> Lista de Turnos</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-end">
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo Turno</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Hora entrada</th>
                        <th>Hora salida</th>
                        <th>Fecha creación</th>
                        <th>Fecha actualización</th>
                        <th width="90">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($schedules as $schedule)
                        <tr>
                            <td class="fw-bold">{{ $schedule->name }}</td>
                            <td>{{ $schedule->description }}</td>
                            <td data-order="{{ $schedule->time_start }}">
                                <span class="badge bg-success-subtle text-success-emphasis">{{ $schedule->time_start }}</span>
                            </td>
                            <td>
                                <span class="badge bg-danger-subtle text-danger-emphasis">{{ $schedule->time_end }}</span>
                            </td>
                            <td>{{ $schedule->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $schedule->updated_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $schedule->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar"
                                        data-url="{{ route('schedules.destroy', $schedule->id) }}">
                                    <i class="bi bi-trash3"></i>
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
        createUrl: "{{ route('schedules.create') }}",
        editUrl: "{{ route('schedules.edit', ':id') }}",
        newTitle: '<i class="bi bi-clock-fill"></i> Nuevo Turno',
        editTitle: '<i class="bi bi-clock-fill"></i> Editar Turno',
        emptyText: 'No hay turnos registrados'
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop