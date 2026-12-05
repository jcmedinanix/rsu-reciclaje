<div class="mb-3">
    {!! Form::label('vehicle_id', 'Vehículo *', ['class' => 'fw-bold']) !!}
    {!! Form::select('vehicle_id', $vehicles, null, ['class' => 'form-control', 'id' => 'vehicle_id', 'placeholder' => 'Seleccione un vehículo', 'required']) !!}
</div>

<div class="mb-3">
    {!! Form::label('type', 'Tipo de mantenimiento *', ['class' => 'fw-bold']) !!}
    {!! Form::select('type', $types, null, ['class' => 'form-control', 'placeholder' => 'Seleccione el tipo', 'required']) !!}
</div>

<div class="mb-3">
    {!! Form::label('weekday', 'Día de la semana *', ['class' => 'fw-bold']) !!}
    {!! Form::select('weekday', $weekdays, null, ['class' => 'form-control', 'placeholder' => 'Seleccione el día', 'required']) !!}
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        {!! Form::label('start_time', 'Hora de inicio *', ['class' => 'fw-bold']) !!}
        {!! Form::time('start_time', isset($timetable) ? substr($timetable->start_time, 0, 5) : null, ['class' => 'form-control', 'required']) !!}
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('end_time', 'Hora de fin *', ['class' => 'fw-bold']) !!}
        {!! Form::time('end_time', isset($timetable) ? substr($timetable->end_time, 0, 5) : null, ['class' => 'form-control', 'required']) !!}
    </div>
</div>

<div class="mb-3">
    {!! Form::label('user_id', 'Responsable *', ['class' => 'fw-bold']) !!}
    {!! Form::select('user_id', $employees, null, ['class' => 'form-control', 'id' => 'user_id', 'placeholder' => 'Seleccione al responsable', 'required']) !!}
</div>

<script>
    $(function () {
        // Buscadores dentro del modal
        $('#vehicle_id, #user_id').select2({
            dropdownParent: $('#formModal'),
            width: '100%'
        });
    });
</script>