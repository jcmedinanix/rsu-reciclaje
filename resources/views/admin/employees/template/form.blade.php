@php
    // La contraseña es obligatoria solo al registrar
    $passAttrs = ['class' => 'form-control', 'placeholder' => 'Mínimo 6 caracteres', 'autocomplete' => 'new-password'];
    if (!isset($employee)) {
        $passAttrs[] = 'required';
    }
@endphp

<div class="row">
    <div class="col-md-8">
        <div class="row">
            <div class="col-md-6 mb-3">
                {!! Form::label('dni', 'DNI *', ['class' => 'fw-bold']) !!}
                {!! Form::text('dni', null, ['class' => 'form-control', 'placeholder' => '12345678', 'maxlength' => 8, 'inputmode' => 'numeric', 'required']) !!}
                <small class="text-muted">8 dígitos únicos</small>
            </div>
            <div class="col-md-6 mb-3">
                {!! Form::label('usertype_id', 'Tipo de Personal *', ['class' => 'fw-bold']) !!}
                {!! Form::select('usertype_id', $usertypes, null, ['class' => 'form-control', 'placeholder' => 'Seleccione un tipo', 'required']) !!}
            </div>

            <div class="col-md-6 mb-3">
                {!! Form::label('name', 'Nombres *', ['class' => 'fw-bold']) !!}
                {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Ingrese los nombres', 'required']) !!}
            </div>
            <div class="col-md-6 mb-3">
                {!! Form::label('lastname', 'Apellidos *', ['class' => 'fw-bold']) !!}
                {!! Form::text('lastname', null, ['class' => 'form-control', 'placeholder' => 'Ingrese los apellidos', 'required']) !!}
            </div>

            <div class="col-md-6 mb-3">
                {!! Form::label('birthdate', 'Fecha de Nacimiento *', ['class' => 'fw-bold']) !!}
                {!! Form::date('birthdate', null, ['class' => 'form-control', 'max' => now()->subYears(18)->toDateString(), 'required']) !!}
                <small class="text-muted">Mayor de 18 años</small>
            </div>
            <div class="col-md-6 mb-3">
                {!! Form::label('license', 'Licencia de conducir', ['class' => 'fw-bold']) !!}
                {!! Form::text('license', null, ['class' => 'form-control text-uppercase', 'placeholder' => 'Q12345678', 'maxlength' => 9]) !!}
                <small class="text-muted">Obligatoria para conductores</small>
            </div>

            <div class="col-md-6 mb-3">
                {!! Form::label('phone', 'Teléfono', ['class' => 'fw-bold']) !!}
                {!! Form::text('phone', null, ['class' => 'form-control', 'placeholder' => '987654321', 'maxlength' => 9, 'inputmode' => 'numeric']) !!}
                <small class="text-muted">Número de teléfono (opcional)</small>
            </div>
            <div class="col-md-6 mb-3">
                {!! Form::label('email', 'Email *', ['class' => 'fw-bold']) !!}
                {!! Form::email('email', null, ['class' => 'form-control', 'placeholder' => 'personal@ejemplo.com', 'required']) !!}
            </div>

            <div class="col-md-6 mb-3">
                {!! Form::label('status', 'Estado *', ['class' => 'fw-bold']) !!}
                {!! Form::select('status', [1 => 'Activo', 0 => 'Inactivo'], $employee->status ?? 1, ['class' => 'form-control', 'required']) !!}
            </div>
            <div class="col-md-6 mb-3">
                {!! Form::label('password', 'Contraseña ' . (isset($employee) ? '' : '*'), ['class' => 'fw-bold']) !!}
                {!! Form::password('password', $passAttrs) !!}
                <small class="text-muted">
                    {{ isset($employee) ? 'Dejar vacío para no cambiarla' : 'Mínimo 6 caracteres' }}
                </small>
            </div>

            <div class="col-12 mb-3">
                {!! Form::label('address', 'Dirección *', ['class' => 'fw-bold']) !!}
                {!! Form::text('address', null, ['class' => 'form-control', 'placeholder' => 'Av. Principal 123, Distrito, Ciudad', 'required']) !!}
                <small class="text-muted">Dirección completa (mínimo 10 caracteres)</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <label class="fw-bold">Foto de Perfil</label>
        <div id="photoBox" class="text-center border rounded p-2" style="cursor:pointer;">
            <img id="photoPreview"
                 src="{{ isset($employee) ? $employee->photo_url : asset('images/no_user.svg') }}"
                 alt="Foto" style="width:100%; height:240px; object-fit:cover;">
            <small class="text-muted d-block mt-1">Haga click para seleccionar una imagen</small>
        </div>
        <input type="file" name="photo" id="photoInput" class="d-none" accept="image/*">
    </div>
</div>

<script>
    $('#photoBox').on('click', function () {
        $('#photoInput').click();
    });

    $('#photoInput').on('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#photoPreview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
</script>