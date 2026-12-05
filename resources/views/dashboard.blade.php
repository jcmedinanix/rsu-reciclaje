@extends('adminlte::page')

@section('title', 'Bienvenido')

@section('content_header')
@stop

@section('content')
    <div class="card bg-primary text-white text-center mb-3">
        <div class="card-body">
            <h3><i class="fas fa-star text-warning"></i> ¡Bienvenido al Sistema RSU!</h3>
            <p class="mb-1">Sistema de Gestión de Residuos Sólidos Urbanos</p>
            <small>Utiliza el menú lateral para navegar entre los diferentes módulos del sistema</small>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-info">
            <i class="fas fa-info-circle"></i> Sistema de Gestión de Residuos Sólidos Urbanos
        </div>
        <div class="card-body">
            <h4 class="text-primary"><i class="fas fa-building"></i> Sistema RSU</h4>
            <p class="text-muted">
                Sistema integral para la gestión eficiente de los residuos sólidos urbanos,
                optimizando rutas de recolección, administrando personal y mejorando la calidad del servicio.
            </p>
            <div class="row">
                <div class="col-md-6 mb-2"><i class="fas fa-users text-info"></i> Gestión de Personal</div>
                <div class="col-md-6 mb-2"><i class="fas fa-truck text-primary"></i> Control de Vehículos</div>
                <div class="col-md-6 mb-2"><i class="fas fa-route text-warning"></i> Planificación de Rutas</div>
                <div class="col-md-6 mb-2"><i class="fas fa-clock text-success"></i> Seguimiento de Asistencia</div>
                <div class="col-md-6 mb-2"><i class="fas fa-file-contract text-danger"></i> Gestión de Contratos</div>
                <div class="col-md-6 mb-2"><i class="fas fa-umbrella-beach text-secondary"></i> Control de Vacaciones</div>
            </div>
        </div>
    </div>
@stop