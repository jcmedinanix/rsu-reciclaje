@extends('adminlte::page')

@section('title', 'Programaciones')
@section('plugins.DatatablesButtons', true)

@section('content_header')
    <h1><i class="fas fa-clock"></i> Lista de Programaciones</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('programmings.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="fw-bold">Fecha de inicio</label>
                    <input type="date" name="from" class="form-control" value="{{ $from }}">
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Fecha de fin</label>
                    <input type="date" name="to" class="form-control" value="{{ $to }}">
                </div>
                <div class="col-md-2">
                    <label class="fw-bold">Zona</label>
                    <select name="zone_id" class="form-control">
                        <option value="">Todas las zonas</option>
                        @foreach ($zones as $z)
                            <option value="{{ $z->id }}" {{ request('zone_id') == $z->id ? 'selected' : '' }}>{{ $z->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="fw-bold">Turno</label>
                    <select name="schedule_id" class="form-control">
                        <option value="">Todos los turnos</option>
                        @foreach ($schedules as $s)
                            <option value="{{ $s->id }}" {{ request('schedule_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-dark"><i class="bi bi-search"></i> Filtrar</button>
                    <a href="{{ route('programmings.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i> Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-hover w-100" id="DataTable">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Zona</th>
                        <th>Turno</th>
                        <th>Vehículo</th>
                        <th>Conductor</th>
                        <th>Ayudantes</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($programmings as $p)
                        @php $st = \App\Models\Programming::STATUS[$p->status] ?? ['label' => $p->status, 'class' => 'bg-secondary']; @endphp
                        <tr>
                            <td data-order="{{ $p->date->format('Y-m-d') }}">{{ $p->date->format('d/m/Y') }}</td>
                            <td><span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span></td>
                            <td>{{ $p->zone->name ?? '-' }}</td>
                            <td><span class="badge bg-warning-subtle text-body">{{ $p->schedule->name ?? '-' }}</span></td>
                            <td>{{ $p->vehicle->name ?? '-' }} <small class="text-muted">{{ $p->vehicle->code ?? '' }}</small></td>
                            <td>{{ $p->driver ? $p->driver->full_name : 'Sin asignar' }}</td>
                            <td>
                                @forelse ($p->helpers as $h)
                                    <div class="small bg-body-tertiary rounded px-2 mb-1">{{ $h->full_name }}</div>
                                @empty
                                    <span class="text-muted small">Sin asignar</span>
                                @endforelse
                            </td>
                            <td>{{-- Los botones se agregan en Q6 --}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop

@section('js')
<script>
    $('#DataTable').DataTable({
        order: [[0, 'asc']],
        layout: {
            topStart: {
                buttons: {
                    dom: { button: { className: 'btn btn-sm' } },
                    buttons: [
                        { extend: 'excelHtml5', text: '<i class="bi bi-file-earmark-excel"></i> Excel', className: 'btn-success',
                          exportOptions: { columns: ':visible:not(:last-child)' } },
                        { extend: 'pdfHtml5', text: '<i class="bi bi-file-earmark-pdf"></i> PDF', className: 'btn-danger',
                          exportOptions: { columns: ':visible:not(:last-child)' } },
                        { extend: 'print', text: '<i class="bi bi-printer"></i> Imprimir', className: 'btn-dark',
                          exportOptions: { columns: ':visible:not(:last-child)' } },
                        { extend: 'colvis', text: '<i class="bi bi-columns-gap"></i> Columnas', className: 'btn-secondary' }
                    ]
                }
            },
            top2Start: 'pageLength',
            top2End: 'search',
            bottomStart: 'info',
            bottomEnd: 'paging'
        },
        language: {
            search: 'Buscar:',
            lengthMenu: 'Mostrar _MENU_ registros',
            info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
            infoEmpty: 'Mostrando 0 a 0 de 0 registros',
            infoFiltered: '(filtrado de _MAX_ registros)',
            zeroRecords: 'No se encontraron programaciones',
            emptyTable: 'No hay programaciones en este rango',
            paginate: { previous: 'Anterior', next: 'Siguiente' }
        }
    });
</script>
@stop