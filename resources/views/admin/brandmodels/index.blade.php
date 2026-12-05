@extends('adminlte::page')

@section('title', 'Modelos')

@section('content_header')
    <h1><i class="fas fa-wrench"></i> Lista de Modelos de Vehículos</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-end">
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo Modelo</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Código</th>
                        <th>Marca</th>
                        <th>Descripción</th>
                        <th>Creación</th>
                        <th>Actualización</th>
                        <th width="90">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($brandmodels as $model)
                        <tr>
                            <td class="fw-bold">{{ $model->name }}</td>
                            <td><code>{{ $model->code }}</code></td>
                            <td><span class="badge bg-info">{{ $model->brand->name ?? '-' }}</span></td>
                            <td>{{ $model->description }}</td>
                            <td>{{ $model->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $model->updated_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $model->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar"
                                        data-url="{{ route('brandmodels.destroy', $model->id) }}">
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
        createUrl: "{{ route('brandmodels.create') }}",
        editUrl: "{{ route('brandmodels.edit', ':id') }}",
        newTitle: '<i class="bi bi-wrench"></i> Nuevo Modelo',
        editTitle: '<i class="bi bi-wrench"></i> Editar Modelo',
        emptyText: 'No hay modelos registrados'
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop