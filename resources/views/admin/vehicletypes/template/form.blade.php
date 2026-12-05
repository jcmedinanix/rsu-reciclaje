<div class="mb-3">
    {!! Form::label('name', 'Nombre', ['class' => 'fw-bold']) !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Nombre del tipo de vehículo', 'required']) !!}
</div>
<div class="mb-3">
    {!! Form::label('description', 'Descripción', ['class' => 'fw-bold']) !!}
    {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Agregue una descripción']) !!}
</div>