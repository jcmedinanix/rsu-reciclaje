@extends('adminlte::page')

@section('title', 'Días de mantenimiento')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
            <li class="breadcrumb-item">Gestión de vehículos</li>
            <li class="breadcrumb-item"><a href="{{ route('maintenances.index') }}">Mantenimiento</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('maintenances.timetables.index', $timetable->maintenance_id) }}">{{ $timetable->maintenance->name }}</a>
            </li>
            <li class="breadcrumb-item">{{ $timetable->weekday_name }}</li>
            <li class="breadcrumb-item active">{{ $timetable->vehicle->name }}</li>
        </ol>
    </nav>
    <h1><i class="fas fa-calendar-check"></i> {{ $timetable->maintenance->name }} – Días programados</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <b>{{ $timetable->vehicle->name }}</b> ({{ $timetable->vehicle->plate }}) ·
                {{ $timetable->type_name }} ·
                {{ $timetable->weekday_name }}
                {{ \Carbon\Carbon::parse($timetable->start_time)->format('h:i a') }} -
                {{ \Carbon\Carbon::parse($timetable->end_time)->format('h:i a') }} ·
                Responsable: {{ $timetable->user->name }} {{ $timetable->user->lastname }}
            </div>
            <a href="{{ route('maintenances.timetables.index', $timetable->maintenance_id) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Observación</th>
                        <th>Imagen</th>
                        <th>Estado</th>
                        <th width="40">Editar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($days as $day)
                        <tr>
                            <td data-order="{{ $day->date->format('Y-m-d') }}">{{ $day->date->format('d/m/Y') }}</td>
                            <td>{{ $day->observation ?: ($day->status === 'pendiente' ? 'Pendiente' : '-') }}</td>
                            <td>
                                @if ($day->image)
                                    <img src="{{ asset('storage/' . $day->image) }}" data-src="{{ asset('storage/' . $day->image) }}"
                                         class="rounded zoomImg" style="width:60px; height:45px; object-fit:cover; cursor:zoom-in;">
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($day->status === 'realizado')
                                    <span class="badge bg-success">Realizado</span>
                                @elseif ($day->status === 'no_realizado')
                                    <span class="badge bg-danger">No realizado</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-primary btn-sm btnEditar" data-id="{{ $day->id }}" title="Editar">
                                    <i class="bi bi-pencil-fill"></i>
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
        editUrl: "{{ route('maintenancedays.edit', ':id') }}",
        editTitle: 'Actualizar día de mantenimiento',
        emptyText: 'Este horario no generó días en el rango del mantenimiento',
        tableOptions: { order: [[0, 'asc']] }
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>

<script>
    // Ampliar la imagen al hacer clic
    $(document).on('click', '.zoomImg', function () {
        Swal.fire({
            imageUrl: $(this).data('src'),
            imageAlt: 'Imagen del mantenimiento',
            showConfirmButton: false,
            showCloseButton: true,
            width: 'auto'
        });
    });
</script>
@stop