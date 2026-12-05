<div class="row">
    <div class="col-8">
        <div class="mb-3">
            {!! Form::label('name', 'Nombre', ['class' => 'fw-bold']) !!}
            {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Nombre de la marca', 'required']) !!}
        </div>
        <div class="mb-3">
            {!! Form::label('description', 'Descripción', ['class' => 'fw-bold']) !!}
            {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => 4, 'placeholder' => 'Agregue una descripción']) !!}
        </div>
    </div>

    <div class="col-4">
        <div id="imageButton" style="width:100%; text-align:center; padding:10px;">
            <img id="imagePreview"
                 src="{{ isset($brand) && $brand->logo ? asset('storage/' . $brand->logo) : asset('images/no_logo.svg') }}"
                 alt="Vista previa" style="width:100%; height:160px; object-fit:contain; cursor:pointer;">
            <p style="font-size:12px" class="mb-0">Haga click para seleccionar una imagen</p>
        </div>
        <input type="file" name="logo" id="imageInput" class="d-none" accept="image/*">
    </div>
</div>

<script>
    $('#imageButton').on('click', function () {
        $('#imageInput').click();
    });

    $('#imageInput').on('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#imagePreview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
</script>