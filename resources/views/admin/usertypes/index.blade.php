@extends('adminlte::page')

@section('title', 'Tipos de Personal')

@section('content_header')
    <h1><i class="fas fa-user-tag"></i> Lista de Tipos de Personal</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-end">
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo Tipo</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Personal</th>
                        <th>Creación</th>
                        <th>Actualización</th>
                        <th width="90">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usertypes as $type)
                        <tr>
                            <td><span class="badge bg-info text-dark fs-6">{{ $type->name }}</span></td>
                            <td>{{ $type->description }}</td>
                            <td>{{ $type->users_count }}</td>
                            <td>{{ $type->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $type->updated_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $type->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                @if ($type->protected)
                                    <span class="btn btn-secondary btn-sm disabled" title="Tipo predefinido: no se puede eliminar">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                @else
                                    <button class="btn btn-danger btn-sm btnEliminar"
                                            data-url="{{ route('usertypes.destroy', $type->id) }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @endif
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
        createUrl: "{{ route('usertypes.create') }}",
        editUrl: "{{ route('usertypes.edit', ':id') }}",
        newTitle: '<i class="bi bi-person-badge"></i> Nuevo Tipo de Personal',
        editTitle: '<i class="bi bi-person-badge"></i> Editar Tipo de Personal',
        emptyText: 'No hay tipos de personal registrados'
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop