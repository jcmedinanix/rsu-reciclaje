<div class="mb-3">
    {!! Form::label('name', 'Nombre *', ['class' => 'fw-bold']) !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Ej: MANT. DICIEMBRE 2026', 'maxlength' => 100, 'required']) !!}
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        {!! Form::label('start_date', 'Fecha de inicio *', ['class' => 'fw-bold']) !!}
        {!! Form::date('start_date', null, ['class' => 'form-control', 'required']) !!}
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('end_date', 'Fecha de fin *', ['class' => 'fw-bold']) !!}
        {!! Form::date('end_date', null, ['class' => 'form-control', 'required']) !!}
    </div>
</div>

<script>
    // La fecha de fin no puede ser anterior a la de inicio
    $(function () {
        function ajustar() {
            $('#end_date').attr('min', $('#start_date').val());
        }
        $('#start_date').on('change', ajustar);
        ajustar();
    });
</script>