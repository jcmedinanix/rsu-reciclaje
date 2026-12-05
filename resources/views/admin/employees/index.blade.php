@extends('adminlte::page')

@section('title', 'Personal')

@section('content_header')
    <h1><i class="fas fa-user"></i> Lista de Personal</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-end">
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo Personal</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>DNI</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Creación</th>
                        <th width="90">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employees as $employee)
                        <tr>
                            <td>
                                <img src="{{ $employee->photo_url }}" class="rounded-circle"
                                     style="width:45px; height:45px; object-fit:cover;">
                            </td>
                            <td>{{ $employee->dni }}</td>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->lastname }}</td>
                            <td>{{ $employee->email }}</td>
                            <td><span class="badge bg-info text-dark">{{ $employee->usertype->name ?? '-' }}</span></td>
                            <td>
                                @if ($employee->status)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>
                            <td>{{ $employee->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $employee->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar"
                                        data-url="{{ route('employees.destroy', $employee->id) }}">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.modal', ['size' => 'modal-xl'])
@stop

@section('js')
<script>
    const CRUD = {
        csrf: '{{ csrf_token() }}',
        createUrl: "{{ route('employees.create') }}",
        editUrl: "{{ route('employees.edit', ':id') }}",
        newTitle: '<i class="bi bi-person-plus"></i> Nuevo Personal',
        editTitle: '<i class="bi bi-person-gear"></i> Editar Personal',
        emptyText: 'No hay personal registrado',
        tableOptions: { scrollX: true }
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>
@stop