@extends('adminlte::page')

@section('title', 'Colores')

@section('content_header')
    <h1><i class="fas fa-palette"></i> Lista de Colores</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-end">
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo Color</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Color</th>
                        <th>Nombre</th>
                        <th>Código</th>
                        <th>Descripción</th>
                        <th>Creación</th>
                        <th>Actualización</th>
                        <th width="90">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($colors as $color)
                        <tr>
                            <td>
                                <span class="d-inline-block rounded border"
                                      style="width:50px; height:25px; background: {{ $color->code }};"></span>
                            </td>
                            <td class="fw-bold">{{ $color->name }}</td>
                            <td><code>{{ $color->code }}</code></td>
                            <td>{{ $color->description }}</td>
                            <td>{{ $color->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $color->updated_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $color->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar"
                                        data-url="{{ route('colors.destroy', $color->id) }}">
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
        createUrl: "{{ route('colors.create') }}",
        editUrl: "{{ route('colors.edit', ':id') }}",
        newTitle: '<i class="bi bi-palette"></i> Nuevo Color',
        editTitle: '<i class="bi bi-palette"></i> Editar Color',
        emptyText: 'No hay colores registrados'
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop