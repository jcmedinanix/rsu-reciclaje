<div class="mb-3">
    {!! Form::label('name', 'Nombre del Modelo *', ['class' => 'fw-bold']) !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Ej: Atego', 'required']) !!}
</div>

<div class="mb-3">
    {!! Form::label('code', 'Código del Modelo *', ['class' => 'fw-bold']) !!}
    {!! Form::text('code', null, ['class' => 'form-control', 'placeholder' => 'Ej: ATEGO-Hyu', 'required']) !!}
    <small class="text-muted">Código único para identificar el modelo</small>
</div>

<div class="mb-3">
    {!! Form::label('brand_id', 'Marca *', ['class' => 'fw-bold']) !!}
    {!! Form::select('brand_id', $brands, null, [
        'class' => 'form-control',
        'placeholder' => 'Seleccione una marca',
        'required',
    ]) !!}
</div>

<div class="mb-3">
    {!! Form::label('description', 'Descripción', ['class' => 'fw-bold']) !!}
    {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Agregue una descripción del modelo...']) !!}
</div>