@extends('adminlte::page')

@section('title', 'Feriados')

@section('content_header')
    <h1><i class="fas fa-flag"></i> Listado de Feriados</h1>
@stop

@section('content')
    {{-- Estadísticas --}}
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary"><div class="card-body">
                <h2 class="mb-0">{{ $stats['total'] }}</h2>Total Feriados
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success"><div class="card-body">
                <h2 class="mb-0">{{ $stats['active'] }}</h2>Feriados Activos
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-dark bg-warning"><div class="card-body">
                <h2 class="mb-0">{{ $stats['upcoming'] }}</h2>Próximos Feriados (30 días)
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info"><div class="card-body">
                <h2 class="mb-0">{{ $stats['year'] }}</h2>Año Actual
            </div></div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('holidays.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="fw-bold">Fecha inicio</label>
                    <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Fecha fin</label>
                    <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Estado</label>
                    <select name="status" class="form-control">
                        <option value="">Todos</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Activos</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactivos</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-dark"><i class="bi bi-search"></i> Filtrar</button>
                    <a href="{{ route('holidays.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i> Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-end gap-2">
            <button class="btn btn-success" id="btnLoadPeru"><i class="bi bi-calendar-check"></i> Cargar Feriados Perú</button>
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo Feriado</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Día</th>
                        <th>Creación</th>
                        <th width="90">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($holidays as $holiday)
                        <tr>
                            <td data-order="{{ $holiday->date->format('Y-m-d') }}">{{ $holiday->date->format('d/m/Y') }}</td>
                            <td>{{ $holiday->description }}</td>
                            <td>
                                @if ($holiday->status)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>
                            <td><span class="badge bg-primary">{{ $holiday->day_name }}</span></td>
                            <td>{{ $holiday->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $holiday->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar"
                                        data-url="{{ route('holidays.destroy', $holiday->id) }}">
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
        createUrl: "{{ route('holidays.create') }}",
        editUrl: "{{ route('holidays.edit', ':id') }}",
        newTitle: '<i class="bi bi-calendar-event"></i> Nuevo Día Feriado',
        editTitle: '<i class="bi bi-calendar-event"></i> Editar Día Feriado',
        emptyText: 'No hay feriados registrados',
        tableOptions: { order: [[0, 'asc']] }
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>

<script>
    // Cargar los feriados oficiales del año actual
    $('#btnLoadPeru').on('click', function () {
        Swal.fire({
            title: '¿Cargar feriados de Perú?',
            text: 'Se cargarán los días feriados oficiales del Perú para el año actual',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, cargar!',
            cancelButtonText: 'Cancelar'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            $.post("{{ route('holidays.load') }}", function (res) {
                Swal.fire({ icon: 'success', title: 'Proceso exitoso!', text: res.message })
                    .then(function () { location.reload(); });
            }).fail(function () {
                Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudieron cargar los feriados.' });
            });
        });
    });
</script>
@stop