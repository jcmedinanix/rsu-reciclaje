@extends('adminlte::page')

@section('title', 'Vacaciones')

@section('content_header')
    <h1><i class="fas fa-plane"></i> Lista de Vacaciones</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-end">
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Nueva Solicitud</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Empleado</th>
                        <th>Fecha solicitud</th>
                        <th>Fecha de inicio</th>
                        <th>Fecha de término</th>
                        <th>Días S.</th>
                        <th>Estado</th>
                        <th>Días R.</th>
                        <th>Notas</th>
                        <th width="150">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vacations as $vacation)
                        @php
                            $key       = $vacation->user_id . '-' . $vacation->start_date->year;
                            $remaining = $max - ($used[$key] ?? 0);
                        @endphp
                        <tr>
                            <td><code>{{ $vacation->user->dni }}</code></td>
                            <td>{{ $vacation->user->full_name }}</td>
                            <td data-order="{{ $vacation->request_date->format('Y-m-d') }}">{{ $vacation->request_date->format('d/m/Y') }}</td>
                            <td data-order="{{ $vacation->start_date->format('Y-m-d') }}">{{ $vacation->start_date->format('d/m/Y') }}</td>
                            <td>{{ $vacation->end_date->format('d/m/Y') }}</td>
                            <td><span class="badge bg-primary">{{ $vacation->days }}</span></td>
                            <td>
                                @if ($vacation->status === 'pendiente')
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                @elseif ($vacation->status === 'aprobada')
                                    <span class="badge bg-success">Aprobada</span>
                                @else
                                    <span class="badge bg-danger">Rechazada</span>
                                @endif
                            </td>
                            <td><span class="badge bg-secondary" title="Días disponibles en {{ $vacation->start_date->year }}">{{ $remaining }}</span></td>
                            <td>{{ $vacation->notes ?: '-' }}</td>
                            <td>
                                @if ($vacation->status === 'pendiente')
                                    <button class="btn btn-success btn-sm btnAprobar" title="Aprobar"
                                            data-url="{{ route('vacations.approve', $vacation->id) }}">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm btnRechazar" title="Rechazar"
                                            data-url="{{ route('vacations.reject', $vacation->id) }}">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                    <button class="btn btn-primary btn-sm btnEditar" title="Editar" data-id="{{ $vacation->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm btnEliminar" title="Eliminar"
                                            data-url="{{ route('vacations.destroy', $vacation->id) }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @else
                                    <span class="text-muted"><i class="bi bi-lock-fill"></i> Cerrada</span>
                                @endif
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
        createUrl: "{{ route('vacations.create') }}",
        editUrl: "{{ route('vacations.edit', ':id') }}",
        newTitle: '<i class="bi bi-airplane-fill"></i> Nueva Solicitud de Vacaciones',
        editTitle: '<i class="bi bi-airplane-fill"></i> Editar Solicitud de Vacaciones',
        emptyText: 'No hay solicitudes de vacaciones',
        deleteTitle: 'Eliminar la solicitud?',
        deleteText: 'La solicitud desaparecerá del listado.',
        tableOptions: { scrollX: true }
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>

<script>
    // Aprobar o rechazar una solicitud pendiente
    $(document).on('click', '.btnAprobar, .btnRechazar', function () {
        const aprobar = $(this).hasClass('btnAprobar');
        const url = $(this).data('url');

        Swal.fire({
            title: aprobar ? '¿Aprobar la solicitud?' : '¿Rechazar la solicitud?',
            text: aprobar
                ? 'Los días solicitados se restarán de los días disponibles del año.'
                : 'Los días solicitados no se descontarán.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: aprobar ? '#198754' : '#dc3545',
            confirmButtonText: aprobar ? 'Sí, aprobar' : 'Sí, rechazar',
            cancelButtonText: 'Cancelar'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            $.post(url, function (res) {
                Swal.fire({ icon: 'success', title: 'Proceso exitoso!', text: res.message })
                    .then(function () { location.reload(); });
            }).fail(function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'No se pudo completar',
                    text: (xhr.responseJSON && xhr.responseJSON.message) || 'Error inesperado.'
                });
            });
        });
    });
</script>
@stop