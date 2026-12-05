@php
    // En los tipos predefinidos el nombre queda bloqueado
    $nameAttrs = ['class' => 'form-control', 'placeholder' => 'Nombre del tipo de empleado', 'required'];
    if (isset($usertype) && $usertype->protected) {
        $nameAttrs[] = 'readonly';
    }
@endphp

<div class="mb-3">
    {!! Form::label('name', 'Nombre', ['class' => 'fw-bold']) !!}
    {!! Form::text('name', null, $nameAttrs) !!}
    @if (isset($usertype) && $usertype->protected)
        <small class="text-muted"><i class="bi bi-lock-fill"></i> Tipo predefinido: el nombre no se puede cambiar.</small>
    @endif
</div>
<div class="mb-3">
    {!! Form::label('description', 'Descripción', ['class' => 'fw-bold']) !!}
    {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Agregue una descripción (opcional)']) !!}
</div>