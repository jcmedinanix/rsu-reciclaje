<div class="mb-3">
    <label class="fw-bold">Personal *</label>
    @if (isset($contract))
        {{-- Al editar, la persona no se puede cambiar --}}
        <input type="text" class="form-control" readonly
               value="{{ $contract->user->lastname }} {{ $contract->user->name }} - {{ $contract->user->dni }}">
    @else
        {!! Form::select('user_id', $employees, null, ['class' => 'form-control', 'id' => 'user_id', 'placeholder' => 'Seleccione al personal', 'required']) !!}
        <small class="text-muted"><i class="bi bi-info-circle"></i> Escriba para buscar por apellido, nombre o DNI</small>
    @endif
</div>

<div class="mb-3">
    {!! Form::label('contractType', 'Tipo de Contrato *', ['class' => 'fw-bold']) !!}
    {!! Form::select('type', [
        'permanente' => 'Permanente',
        'nombrado'   => 'Nombrado',
        'temporal'   => 'Temporal',
    ], null, ['class' => 'form-control', 'id' => 'contractType', 'required']) !!}
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        {!! Form::label('start_date', 'Fecha de Inicio *', ['class' => 'fw-bold']) !!}
        {!! Form::date('start_date', null, ['class' => 'form-control', 'required']) !!}
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('end_date', 'Fecha de Finalización', ['class' => 'fw-bold']) !!}
        {!! Form::date('end_date', null, ['class' => 'form-control']) !!}
        <small class="text-muted">Solo en contratos temporales (máximo 2 meses)</small>
    </div>

    <div class="col-md-6 mb-3">
        {!! Form::label('salary', 'Salario *', ['class' => 'fw-bold']) !!}
        <div class="input-group">
            <span class="input-group-text fw-bold">S/</span>
            {!! Form::number('salary', null, ['class' => 'form-control', 'step' => '0.01', 'min' => '0.01', 'placeholder' => '0.00', 'required']) !!}
        </div>
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('probation_months', 'Período de Prueba (meses)', ['class' => 'fw-bold']) !!}
        {!! Form::number('probation_months', null, ['class' => 'form-control', 'min' => 0, 'max' => 12, 'placeholder' => 'Opcional']) !!}
    </div>
</div>

<div class="mb-3">
    <label class="fw-bold d-block">¿Contrato activo? *</label>
    <div class="form-check form-switch">
        <input type="hidden" name="status" value="0">
        <input class="form-check-input" type="checkbox" role="switch" id="status" name="status" value="1"
               {{ ($contract->status ?? true) ? 'checked' : '' }}>
        <label class="form-check-label text-success fw-bold" for="status">Activo</label>
    </div>
</div>

<script>
    $(function () {
        // Buscador dentro del modal
        if ($('#user_id').length) {
            $('#user_id').select2({
                dropdownParent: $('#formModal'),
                width: '100%',
                placeholder: 'Seleccione al personal',
                allowClear: true
            });
        }

        // La fecha de fin solo se usa en contratos temporales
        function toggleEnd() {
            const temporal = $('#contractType').val() === 'temporal';
            $('#end_date').prop('disabled', !temporal).prop('required', temporal);
            if (!temporal) $('#end_date').val('');
        }

        $('#contractType').on('change', toggleEnd);
        toggleEnd();
    });
</script>