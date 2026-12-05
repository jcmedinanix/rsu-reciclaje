<div class="mb-3">
    {!! Form::label('date', 'Fecha del Feriado *', ['class' => 'fw-bold']) !!}
    {!! Form::date('date', null, ['class' => 'form-control', 'required']) !!}
    <small class="text-muted">Día: <b id="dayName" class="text-primary">Seleccione una fecha</b></small>
</div>

<div class="mb-3">
    {!! Form::label('description', 'Descripción *', ['class' => 'fw-bold']) !!}
    {!! Form::text('description', null, ['class' => 'form-control', 'placeholder' => 'Descripción del día feriado', 'maxlength' => 150, 'required']) !!}
</div>

<div class="mb-3">
    {!! Form::label('status', 'Estado', ['class' => 'fw-bold']) !!}
    {!! Form::select('status', [1 => 'Activo', 0 => 'Inactivo'], $holiday->status ?? 1, ['class' => 'form-control']) !!}
    <small class="text-muted">Los feriados inactivos no se considerarán en las validaciones de programación.</small>
</div>

<div class="border border-info-subtle bg-info-subtle text-body rounded p-3">
    <b><i class="bi bi-info-circle-fill"></i> Información:</b>
    <ul class="mb-0">
        <li>Los días feriados afectan la programación de rutas</li>
        <li>Puede cargar los feriados oficiales de Perú usando el botón "Cargar Feriados Perú"</li>
        <li>Los feriados inactivos no se consideran en las validaciones</li>
    </ul>
</div>

<script>
    $(function () {
        const dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];

        function mostrarDia() {
            const valor = $('#date').val();
            if (!valor) {
                $('#dayName').text('Seleccione una fecha');
                return;
            }
            const [y, m, d] = valor.split('-').map(Number);
            $('#dayName').text(dias[new Date(y, m - 1, d).getDay()]);
        }

        $('#date').on('change input', mostrarDia);
        mostrarDia();
    });
</script>