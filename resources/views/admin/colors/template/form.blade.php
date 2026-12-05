<div class="mb-3">
    {!! Form::label('name', 'Nombre del Color', ['class' => 'fw-bold']) !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Ej: Azul', 'required']) !!}
</div>

<div class="mb-3">
    {!! Form::label('colorCode', 'Código del Color (RGB)', ['class' => 'fw-bold']) !!}
    <div class="input-group">
        {!! Form::text('code', $color->code ?? '#808080', [
            'class' => 'form-control',
            'maxlength' => 7,
            'placeholder' => '#RRGGBB',
            'required',
            'id' => 'colorCode',
        ]) !!}
        <input type="color" id="colorPicker" class="form-control form-control-color"
               value="{{ $color->code ?? '#808080' }}" style="max-width:60px;">
    </div>
    <small class="text-muted">Haga clic en el selector de color o ingrese el código hexadecimal</small>
</div>

<div class="mb-3">
    {!! Form::label('description', 'Descripción', ['class' => 'fw-bold']) !!}
    {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Agregue una descripción del color']) !!}
</div>

<div class="fw-bold mb-1">Vista Previa del Color:</div>
<div id="colorPreview" class="rounded text-white text-center fw-bold py-4 border"
     style="background: {{ $color->code ?? '#808080' }};">{{ $color->code ?? '#808080' }}</div>

<script>
    (function () {
        function pintar(valor) {
            $('#colorPreview').css('background', valor).text(valor.toUpperCase());
        }

        // Al elegir en la paleta, se escribe el código
        $('#colorPicker').on('input', function () {
            $('#colorCode').val(this.value.toUpperCase());
            pintar(this.value);
        });

        // Al escribir el código, se actualiza la paleta (si el formato es válido)
        $('#colorCode').on('input', function () {
            if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                $('#colorPicker').val(this.value);
                pintar(this.value);
            }
        });
    })();
</script>