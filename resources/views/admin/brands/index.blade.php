@extends('adminlte::page')

@section('title', 'Marcas')

@section('content_header')
    <h1><i class="fas fa-tags"></i> Lista de Marcas</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-end">
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Nueva Marca</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Creación</th>
                        <th>Actualización</th>
                        <th width="90">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($brands as $brand)
                        <tr>
                            <td>
                                <img src="{{ $brand->logo ? asset('storage/' . $brand->logo) : asset('images/no_logo.svg') }}"
                                     style="width:50px; height:40px; object-fit:contain;">
                            </td>
                            <td class="fw-bold">{{ $brand->name }}</td>
                            <td>{{ $brand->description }}</td>
                            <td>{{ $brand->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $brand->updated_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $brand->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar"
                                        data-url="{{ route('brands.destroy', $brand->id) }}">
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
        createUrl: "{{ route('brands.create') }}",
        editUrl: "{{ route('brands.edit', ':id') }}",
        newTitle: '<i class="bi bi-tags"></i> Nueva Marca',
        editTitle: '<i class="bi bi-tags"></i> Editar Marca',
        emptyText: 'No hay marcas registradas'
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop