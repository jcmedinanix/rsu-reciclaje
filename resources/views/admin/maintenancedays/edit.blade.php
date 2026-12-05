{!! Form::model($day, [
    'route' => ['maintenancedays.update', $day->id],
    'method' => 'PUT',
    'files' => true,
    'class' => 'ajax-form',
]) !!}
    <div class="mb-3">
        <label class="fw-bold">Fecha</label>
        <input type="text" class="form-control" readonly value="{{ $day->date->format('d/m/Y') }}">
    </div>

    <div class="mb-3">
        {!! Form::label('observation', 'Observación', ['class' => 'fw-bold']) !!}
        {!! Form::textarea('observation', null, ['class' => 'form-control', 'rows' => 3, 'maxlength' => 500, 'placeholder' => 'Ej: Todo conforme']) !!}
    </div>

    <div class="mb-3">
        <label class="fw-bold">Imagen</label>
        <div class="mb-2">
            <img id="dayPreview"
                 src="{{ $day->image ? asset('storage/' . $day->image) : '' }}"
                 style="max-height:140px; {{ $day->image ? '' : 'display:none;' }}" class="rounded border">
        </div>
        <input type="file" name="image" id="dayImage" class="form-control" accept="image/*">
        <small class="text-muted">Máximo 2 MB. Si no elige un archivo, se conserva la imagen actual.</small>
    </div>

    <div class="form-check mb-1">
        <input type="hidden" name="done" value="0">
        <input class="form-check-input" type="checkbox" id="done" name="done" value="1"
               {{ $day->status === 'realizado' ? 'checked' : '' }}>
        <label class="form-check-label fw-bold" for="done">Mantenimiento realizado</label>
    </div>
    <small class="text-muted d-block">
        Si guarda sin marcar la casilla, el día quedará como "No realizado".
    </small>

    @include('partials.form-buttons')
{!! Form::close() !!}

<script>
    $('#dayImage').on('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#dayPreview').attr('src', e.target.result).show();
            };
            reader.readAsDataURL(file);
        }
    });
</script>