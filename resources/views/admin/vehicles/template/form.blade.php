<div class="row">
    <div class="col-md-6 mb-3">
        {!! Form::label('code', 'Código *', ['class' => 'fw-bold']) !!}
        {!! Form::text('code', null, ['class' => 'form-control', 'placeholder' => 'Ej: VEH-001', 'maxlength' => 50, 'required']) !!}
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('type_id', 'Tipo de Vehículo *', ['class' => 'fw-bold']) !!}
        {!! Form::select('type_id', $types, null, ['class' => 'form-control', 'placeholder' => 'Seleccione un tipo', 'required']) !!}
    </div>

    <div class="col-md-6 mb-3">
        {!! Form::label('name', 'Nombre del Vehículo *', ['class' => 'fw-bold']) !!}
        {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Ej: Vehículo 01', 'required']) !!}
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('plate', 'Placa *', ['class' => 'fw-bold']) !!}
        {!! Form::text('plate', null, ['class' => 'form-control text-uppercase', 'placeholder' => 'Ej: ABC-123', 'maxlength' => 7, 'required']) !!}
        <small class="text-muted">Formatos: XXXXXX, XX-XXXX o XXX-XXX</small>
    </div>

    <div class="col-md-6 mb-3">
        {!! Form::label('year', 'Año *', ['class' => 'fw-bold']) !!}
        {!! Form::number('year', null, ['class' => 'form-control', 'placeholder' => 'Ej: ' . date('Y'), 'min' => 1980, 'max' => date('Y') + 1, 'required']) !!}
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('color_id', 'Color *', ['class' => 'fw-bold']) !!}
        {!! Form::select('color_id', $colors, null, ['class' => 'form-control', 'placeholder' => 'Seleccione un color', 'required']) !!}
    </div>

    <div class="col-md-6 mb-3">
        {!! Form::label('brand_id', 'Marca *', ['class' => 'fw-bold']) !!}
        {!! Form::select('brand_id', $brands, null, ['class' => 'form-control', 'placeholder' => 'Seleccione una marca', 'required']) !!}
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('model_id', 'Modelo *', ['class' => 'fw-bold']) !!}
        {!! Form::select('model_id', $models, null, ['class' => 'form-control', 'placeholder' => 'Seleccione un modelo', 'required']) !!}
    </div>

    <div class="col-md-6 mb-3">
        {!! Form::label('load_capacity', 'Capacidad de Carga (Tn) *', ['class' => 'fw-bold']) !!}
        {!! Form::number('load_capacity', null, ['class' => 'form-control', 'step' => '0.01', 'min' => 0, 'placeholder' => 'Ej: 9528', 'required']) !!}
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('fuel_capacity', 'Capacidad de Combustible (L) *', ['class' => 'fw-bold']) !!}
        {!! Form::number('fuel_capacity', null, ['class' => 'form-control', 'step' => '0.01', 'min' => 0, 'placeholder' => 'Ej: 60', 'required']) !!}
    </div>

    <div class="col-md-6 mb-3">
        {!! Form::label('compaction_capacity', 'Capacidad de Compactación (Tn) *', ['class' => 'fw-bold']) !!}
        {!! Form::number('compaction_capacity', null, ['class' => 'form-control', 'step' => '0.01', 'min' => 0, 'placeholder' => 'Ej: 180', 'required']) !!}
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('occupant_capacity', 'Capacidad de Personas *', ['class' => 'fw-bold']) !!}
        {!! Form::number('occupant_capacity', null, ['class' => 'form-control', 'min' => 1, 'max' => 20, 'placeholder' => 'Ej: 3', 'required']) !!}
    </div>

    <div class="col-12 mb-3">
        {!! Form::label('description', 'Descripción', ['class' => 'fw-bold']) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Ingrese la descripción']) !!}
    </div>

    <div class="col-md-6 mb-3">
        {!! Form::label('status', 'Estado *', ['class' => 'fw-bold']) !!}
        {!! Form::select('status', [1 => 'Activo', 0 => 'Inactivo'], $vehicle->status ?? 1, ['class' => 'form-control', 'required']) !!}
    </div>
</div>

<script>
    $(function () {
        const $model = $('#model_id');

        // El modelo se habilita al elegir una marca
        if (!$('#brand_id').val()) {
            $model.prop('disabled', true);
        }

        // Al cambiar la marca, se cargan solo sus modelos
        $('#brand_id').on('change', function () {
            const id = $(this).val();
            $model.html('<option value="">Seleccione un modelo</option>');

            if (!id) {
                $model.prop('disabled', true);
                return;
            }

            $.get("{{ url('brands') }}/" + id + "/models", function (models) {
                models.forEach(function (m) {
                    $model.append(new Option(m.name, m.id));
                });
                $model.prop('disabled', false);
            });
        });
    });
</script>