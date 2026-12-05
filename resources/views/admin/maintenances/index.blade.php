@extends('adminlte::page')

@section('title', 'Mantenimiento')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
            <li class="breadcrumb-item">Gestión de vehículos</li>
            <li class="breadcrumb-item active">Mantenimiento</li>
        </ol>
    </nav>
    <h1><i class="fas fa-tools"></i> Mantenimientos programados</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <button class="btn btn-success btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo mantenimiento</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Fecha de inicio</th>
                        <th>Fecha de fin</th>
                        <th>Horarios</th>
                        <th width="190">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($maintenances as $maintenance)
                        <tr>
                            <td class="fw-bold">{{ $maintenance->name }}</td>
                            <td data-order="{{ $maintenance->start_date->format('Y-m-d') }}">{{ $maintenance->start_date->format('d/m/Y') }}</td>
                            <td>{{ $maintenance->end_date->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $maintenance->timetables_count }} {{ $maintenance->timetables_count === 1 ? 'horario' : 'horarios' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('maintenances.timetables.index', $maintenance->id) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-calendar3"></i> Ver horarios
                                </a>
                                <button class="btn btn-primary btn-sm btnEditar" data-id="{{ $maintenance->id }}" title="Editar">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar" title="Eliminar"
                                        data-url="{{ route('maintenances.destroy', $maintenance->id) }}">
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
        createUrl: "{{ route('maintenances.create') }}",
        editUrl: "{{ route('maintenances.edit', ':id') }}",
        newTitle: 'Registrar mantenimiento',
        editTitle: 'Editar mantenimiento',
        emptyText: 'No hay mantenimientos registrados',
        tableOptions: { order: [[1, 'desc']] }
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop