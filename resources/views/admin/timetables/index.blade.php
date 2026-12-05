@extends('adminlte::page')

@section('title', 'Horarios')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
            <li class="breadcrumb-item">Gestión de vehículos</li>
            <li class="breadcrumb-item"><a href="{{ route('maintenances.index') }}">Mantenimiento</a></li>
            <li class="breadcrumb-item active">{{ $maintenance->name }}</li>
        </ol>
    </nav>
    <h1><i class="fas fa-calendar-alt"></i> {{ $maintenance->name }} / Horarios</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <button class="btn btn-success btnNuevo"><i class="bi bi-plus-lg"></i> Agregar horario</button>
            <a href="{{ route('maintenances.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Día</th>
                        <th>Vehículo</th>
                        <th>Responsable</th>
                        <th>Tipo</th>
                        <th>Hora de inicio</th>
                        <th>Hora de fin</th>
                        <th>Días</th>
                        <th width="40">Ver días</th>
                        <th width="40">Editar</th>
                        <th width="40">Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($timetables as $timetable)
                        <tr>
                            <td data-order="{{ $timetable->weekday }}">{{ $timetable->weekday_name }}</td>
                            <td>{{ $timetable->vehicle->name }} <small class="text-muted">({{ $timetable->vehicle->plate }})</small></td>
                            <td>{{ $timetable->user->name }} {{ $timetable->user->lastname }}</td>
                            <td>{{ $timetable->type_name }}</td>
                            <td data-order="{{ $timetable->start_time }}">{{ \Carbon\Carbon::parse($timetable->start_time)->format('h:i a') }}</td>
                            <td>{{ \Carbon\Carbon::parse($timetable->end_time)->format('h:i a') }}</td>
                            <td><span class="badge bg-secondary">{{ $timetable->days_count }}</span></td>
                            <td>
                                <a href="{{ route('timetables.days.index', $timetable->id) }}" class="btn btn-primary btn-sm" title="Ver días">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                            <td>
                                <button class="btn btn-primary btn-sm btnEditar" data-id="{{ $timetable->id }}" title="Editar">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                            </td>
                            <td>
                                <button class="btn btn-danger btn-sm btnEliminar" title="Eliminar"
                                        data-url="{{ route('timetables.destroy', $timetable->id) }}">
                                    <i class="bi bi-trash3-fill"></i>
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
        createUrl: "{{ route('maintenances.timetables.create', $maintenance->id) }}",
        editUrl: "{{ route('timetables.edit', ':id') }}",
        newTitle: 'Registrar horario',
        editTitle: 'Editar horario',
        emptyText: 'Este mantenimiento aún no tiene horarios',
        deleteTitle: 'Eliminar el horario?',
        deleteText: 'También se eliminarán todos los días generados de este horario (y sus imágenes). Esto no se puede revertir.',
        tableOptions: { order: [[0, 'asc']] }
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop