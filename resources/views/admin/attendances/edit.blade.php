{!! Form::model($attendance, [
    'route' => ['attendances.update', $attendance->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    <!--<div class="border rounded p-3 mb-3" style="background:#e8f4fb;">-->
    <div class="border border-info-subtle rounded p-3 mb-3 bg-info-subtle text-body">
        <div class="row">
            <div class="col-md-6"><i class="bi bi-person-fill"></i> <b>Empleado:</b> {{ $attendance->user->full_name }}</div>
            <div class="col-md-6"><i class="bi bi-person-vcard"></i> <b>DNI:</b> {{ $attendance->user->dni }}</div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-3">
            <label class="fw-bold">Fecha</label>
            <input type="text" class="form-control" readonly value="{{ $attendance->date->format('d/m/Y') }}">
        </div>
        <div class="col-md-3 mb-3">
            <label class="fw-bold">Hora</label>
            <input type="text" class="form-control" readonly value="{{ substr($attendance->time, 0, 5) }}">
        </div>
        <div class="col-md-3 mb-3">
            <label class="fw-bold">Turno</label>
            <input type="text" class="form-control" readonly value="{{ $attendance->schedule->name ?? '-' }}">
        </div>
        <div class="col-md-3 mb-3">
            <label class="fw-bold">Tipo</label>
            <input type="text" class="form-control" readonly value="{{ ucfirst($attendance->type) }}">
        </div>
    </div>

    <div class="mb-3">
        {!! Form::label('status', 'Estado *', ['class' => 'fw-bold']) !!}
        {!! Form::select('status', ['presente' => 'Presente', 'ausente' => 'Ausente'], null, ['class' => 'form-control', 'required']) !!}
    </div>

    <div class="mb-3">
        {!! Form::label('notes', 'Notas', ['class' => 'fw-bold']) !!}
        {!! Form::textarea('notes', null, ['class' => 'form-control', 'rows' => 2, 'placeholder' => 'Agregue notas adicionales sobre la asistencia...']) !!}
    </div>

    @include('partials.form-buttons')
{!! Form::close() !!}