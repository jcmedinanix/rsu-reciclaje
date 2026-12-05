@php
    $selDays = old('days', isset($group) ? ($group->days ?? []) : []);
    $selHelpers = isset($group) ? $group->helpers->pluck('id')->toArray() : [];
@endphp

<div class="row g-3">
    <div class="col-md-6">
        {!! Form::label('name', 'Nombre del Grupo *', ['class' => 'fw-bold']) !!}
        {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Ej: Grupo A', 'maxlength' => 100, 'required']) !!}
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Turno *</label>
        <select name="schedule_id" class="form-control select2" required>
            <option value="">Seleccione</option>
            @foreach ($schedules as $s)
                <option value="{{ $s->id }}" @selected(isset($group) && $group->schedule_id == $s->id)>
                    {{ $s->name }} ({{ substr($s->time_start, 0, 5) }} - {{ substr($s->time_end, 0, 5) }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Zona *</label>
        <select name="zone_id" class="form-control select2" required>
            <option value="">Seleccione</option>
            @foreach ($zones as $z)
                <option value="{{ $z->id }}" @selected(isset($group) && $group->zone_id == $z->id)>{{ $z->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Vehículo *</label>
        <select name="vehicle_id" id="vehicle_id" class="form-control select2" required>
            <option value="">Seleccione</option>
            @foreach ($vehicles as $v)
                <option value="{{ $v->id }}" data-capacity="{{ $v->occupant_capacity }}"
                        @selected(isset($group) && $group->vehicle_id == $v->id)>
                    {{ $v->code }} - {{ $v->name }} (Capacidad: {{ $v->occupant_capacity }})
                </option>
            @endforeach
        </select>
        <small class="text-primary" id="capacityInfo"></small>
    </div>

    <div class="col-12">
        <label class="fw-bold">Días de trabajo *</label>
        <div class="row">
            @foreach (\App\Models\StaffGroup::DAYS as $num => $label)
                <div class="col-6 col-md-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="days[]" value="{{ $num }}"
                               id="day{{ $num }}" @checked(in_array($num, $selDays))>
                        <label class="form-check-label" for="day{{ $num }}">{{ $label }}</label>
                    </div>
                </div>
            @endforeach
        </div>
        <small class="text-muted">Seleccione los días disponibles para este grupo</small>
    </div>

    <div class="col-12">
        <hr class="my-1">
        <small class="text-muted">Estos datos son para pre configuración, no son obligatorios</small>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Conductor</label>
        <select name="driver_id" class="form-control select2">
            <option value="">Sin asignar</option>
            @foreach ($drivers as $d)
                <option value="{{ $d->id }}" @selected(isset($group) && $group->driver_id == $d->id)>
                    {{ $d->full_name }} - DNI: {{ $d->dni }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Ayudantes</label>
        <select name="helpers[]" id="helpers" class="form-control select2" multiple>
            @foreach ($helpers as $h)
                <option value="{{ $h->id }}" @selected(in_array($h->id, $selHelpers))>
                    {{ $h->full_name }} - DNI: {{ $h->dni }}
                </option>
            @endforeach
        </select>
    </div>
        <div class="col-12">
        <div id="availabilityBox"></div>
    </div>

    <div class="col-md-6">
        {!! Form::label('status', 'Estado', ['class' => 'fw-bold']) !!}
        {!! Form::select('status', [1 => 'Activo', 0 => 'Inactivo'], $group->status ?? 1, ['class' => 'form-control']) !!}
    </div>
</div>

<script>
    $(function () {
        $('#formModal .select2').select2({ dropdownParent: $('#formModal'), width: '100%' });

        function mostrarCapacidad() {
            const cap = parseInt($('#vehicle_id option:selected').data('capacity'));
            $('#capacityInfo').text(cap ? 'Capacidad: ' + cap + ' personas (1 conductor + ' + (cap - 1) + ' ayudantes)' : '');
        }
        $('#vehicle_id').on('change', mostrarCapacidad);
        mostrarCapacidad();
                function revisarDisponibilidad() {
            const driver = $('select[name="driver_id"]').val();
            const helpers = $('#helpers').val() || [];
            const days = $('input[name="days[]"]:checked').map(function () { return this.value; }).get();

            if (!driver && helpers.length === 0) {
                $('#availabilityBox').html('');
                return;
            }

            $.get("{{ route('staffgroups.availability') }}", {
                days: days,
                schedule_id: $('select[name="schedule_id"]').val(),
                group_id: "{{ $group->id ?? '' }}",
                driver_id: driver,
                helpers: helpers
            }, function (list) {
                let html = '';
                list.forEach(function (p) {
                    if (p.ok) {
                        html += '<div class="alert alert-success py-2 mb-2">' +
                                '<i class="bi bi-check-circle-fill"></i> <b>' + p.name + '</b> ' +
                                '<small>(' + p.role + ' - DNI: ' + p.dni + ')</small><br>' +
                                '<small>Disponible para los días seleccionados</small></div>';
                    } else {
                        html += '<div class="alert alert-danger py-2 mb-2">' +
                                '<i class="bi bi-exclamation-triangle-fill"></i> <b>' + p.name + '</b> ' +
                                '<small>(' + p.role + ' - DNI: ' + p.dni + ')</small><ul class="mb-0">' +
                                p.problems.map(function (m) { return '<li>' + m + '</li>'; }).join('') +
                                '</ul></div>';
                    }
                });
                $('#availabilityBox').html(html);
            });
        }

        $('select[name="driver_id"], #helpers, select[name="schedule_id"], input[name="days[]"]')
            .on('change', revisarDisponibilidad);
        revisarDisponibilidad();

    });
</script>