@extends('adminlte::page')

@section('title', 'Grupos de Personal')

@section('content_header')
    <h1><i class="fas fa-users"></i> Lista de Grupos de Personal</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-end gap-2">
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo Grupo</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Turno</th>
                        <th>Zona</th>
                        <th>Vehículo</th>
                        <th>Conductor</th>
                        <th>Ayudantes</th>
                        <th>Días</th>
                        <th>Estado</th>
                        <th>Creación</th>
                        <th width="90">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($groups as $g)
                        <tr>
                            <td class="fw-bold">{{ $g->name }}</td>
                            <td><span class="badge bg-warning-subtle text-body">{{ $g->schedule->name ?? '-' }}</span></td>
                            <td>{{ $g->zone->name ?? '-' }}</td>
                            <td><span class="badge bg-secondary-subtle text-body">{{ $g->vehicle->code ?? '-' }}</span></td>
                            <td>{{ $g->driver ? $g->driver->full_name : 'Sin asignar' }}</td>
                            <td>
                                @forelse ($g->helpers as $h)
                                    <div class="small bg-body-tertiary rounded px-2 mb-1">{{ $h->full_name }}</div>
                                @empty
                                    <span class="text-muted small">Sin asignar</span>
                                @endforelse
                            </td>
                            <td>
                                @foreach (collect($g->days)->sort() as $d)
                                    <span class="badge bg-primary">{{ \App\Models\StaffGroup::DAYS[$d] }}</span>
                                @endforeach
                            </td>
                            <td>
                                @if ($g->status)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>
                            <td>{{ $g->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $g->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar"
                                        data-url="{{ route('staffgroups.destroy', $g->id) }}">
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
        createUrl: "{{ route('staffgroups.create') }}",
        editUrl: "{{ route('staffgroups.edit', ':id') }}",
        newTitle: '<i class="bi bi-people-fill"></i> Nuevo Grupo de Personal',
        editTitle: '<i class="bi bi-people-fill"></i> Editar Grupo de Personal',
        emptyText: 'No hay grupos de personal registrados',
        tableOptions: { order: [[0, 'asc']] }
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop