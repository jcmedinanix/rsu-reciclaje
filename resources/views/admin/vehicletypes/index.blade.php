@extends('adminlte::page')

@section('title', 'Tipos de Vehículos')

@section('content_header')
    <h1><i class="fas fa-truck-moving"></i> Lista de Tipos de Vehículos</h1>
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
                        <th>Creación</th>
                        <th>Actualización</th>
                        <th width="90">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vehicletypes as $type)
                        <tr>
                            <td class="fw-bold">{{ $type->name }}</td>
                            <td>{{ $type->description }}</td>
                            <td>{{ $type->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $type->updated_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $type->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar"
                                        data-url="{{ route('vehicletypes.destroy', $type->id) }}">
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
        createUrl: "{{ route('vehicletypes.create') }}",
        editUrl: "{{ route('vehicletypes.edit', ':id') }}",
        newTitle: '<i class="bi bi-truck"></i> Nuevo Tipo de Vehículo',
        editTitle: '<i class="bi bi-truck"></i> Editar Tipo de Vehículo',
        emptyText: 'No hay tipos de vehículo registrados'
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop