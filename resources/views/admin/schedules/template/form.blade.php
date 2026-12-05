<div class="mb-3">
    {!! Form::label('name', 'Nombre del Turno *', ['class' => 'fw-bold']) !!}
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-tag-fill"></i></span>
        {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el nombre del turno', 'required']) !!}
    </div>
    <small class="text-muted">Ejemplo: Mañana, Tarde, Noche</small>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        {!! Form::label('time_start', 'Hora de Inicio *', ['class' => 'fw-bold']) !!}
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-clock-fill"></i></span>
            {!! Form::time('time_start', isset($schedule) ? substr($schedule->time_start, 0, 5) : null, ['class' => 'form-control', 'required']) !!}
        </div>
        <small class="text-muted">Formato de 24 horas</small>
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('time_end', 'Hora de Término *', ['class' => 'fw-bold']) !!}
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-clock-fill"></i></span>
            {!! Form::time('time_end', isset($schedule) ? substr($schedule->time_end, 0, 5) : null, ['class' => 'form-control', 'required']) !!}
        </div>
        <small class="text-muted">Formato de 24 horas</small>
    </div>
</div>

<div class="mb-3">
    {!! Form::label('description', 'Descripción', ['class' => 'fw-bold']) !!}
    {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Ingrese una descripción del turno (opcional)']) !!}
</div>

<div class="border border-info-subtle bg-info-subtle text-body rounded p-2">
    <b>Nota:</b> Configure los horarios de entrada y salida para este turno. Un turno puede cruzar la medianoche
    (por ejemplo 22:00 a 06:00), pero no puede cruzarse con otros turnos.
</div>