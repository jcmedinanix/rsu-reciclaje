<div class="mb-3">
    {!! Form::label('user_id', 'Empleado *', ['class' => 'fw-bold']) !!}
    {!! Form::select('user_id', $employees, null, ['class' => 'form-control', 'id' => 'user_id', 'placeholder' => 'Seleccione al empleado', 'required']) !!}
    <small class="text-muted">Busque por nombre, apellido o DNI del empleado</small>
</div>

{{-- Panel con datos del empleado y registros del día --}}
<!--<div id="infoBox" class="border rounded p-3 mb-3 d-none" style="background:#e8f4fb; border-color:#9fd3ee !important;"> -->
    <div id="infoBox" class="border border-info-subtle rounded p-3 mb-3 d-none bg-info-subtle text-body">
    <div class="row">
        <div class="col-md-6"><i class="bi bi-person-fill"></i> <b>Nombre completo:</b> <span id="infoName"></span></div>
        <div class="col-md-6"><i class="bi bi-person-vcard"></i> <b>DNI:</b> <span id="infoDni"></span></div>
        <div class="col-md-6"><i class="bi bi-envelope"></i> <b>Email:</b> <span id="infoEmail"></span></div>
        <div class="col-md-6"><i class="bi bi-telephone"></i> <b>Teléfono:</b> <span id="infoPhone"></span></div>
    </div>

    <!--<div class="bg-white border rounded p-2 mt-2">-->
    <div class="bg-body border rounded p-2 mt-2 text-body">
        <b><i class="bi bi-clock-history"></i> Registros del día (de todos los turnos):</b>
        <div id="infoRecords" class="mt-1"></div>
        <div id="infoHint" class="alert alert-warning py-1 px-2 mt-2 mb-0"></div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        {!! Form::label('date', 'Fecha *', ['class' => 'fw-bold']) !!}
        {!! Form::date('date', now()->toDateString(), ['class' => 'form-control', 'id' => 'date', 'max' => now()->toDateString(), 'required']) !!}
    </div>
    <div class="col-md-4 mb-3">
        {!! Form::label('time', 'Hora *', ['class' => 'fw-bold']) !!}
        {!! Form::time('time', now()->format('H:i'), ['class' => 'form-control', 'id' => 'time', 'step' => 60, 'required']) !!}
    </div>
    <div class="col-md-4 mb-3">
        {!! Form::label('turnName', 'Turno', ['class' => 'fw-bold']) !!}
        <input type="text" id="turnName" class="form-control" readonly>
        <small class="text-muted">Se asigna según la hora</small>
    </div>

    <div class="col-md-6 mb-3">
        {!! Form::label('typeName', 'Tipo', ['class' => 'fw-bold']) !!}
        <input type="text" id="typeName" class="form-control" readonly>
        <small class="text-muted">Se asigna según los registros del turno</small>
    </div>
    <div class="col-md-6 mb-3">
        {!! Form::label('status', 'Estado *', ['class' => 'fw-bold']) !!}
        {!! Form::select('status', ['presente' => 'Presente', 'ausente' => 'Ausente'], 'presente', ['class' => 'form-control', 'id' => 'status', 'required']) !!}
    </div>
</div>

<div class="mb-3">
    {!! Form::label('notes', 'Notas', ['class' => 'fw-bold']) !!}
    {!! Form::textarea('notes', null, ['class' => 'form-control', 'rows' => 2, 'placeholder' => 'Agregue notas adicionales sobre la asistencia...']) !!}
</div>

<script>
    $(function () {
        const $user = $('#user_id');

        $user.select2({
            dropdownParent: $('#formModal'),
            width: '100%',
            placeholder: 'Seleccione al empleado',
            allowClear: true
        });

        const cap = s => s ? s.charAt(0).toUpperCase() + s.slice(1) : '';

        // Consulta al servidor el turno, el tipo y los registros del día
        function refresh() {
            const userId = $user.val(), date = $('#date').val(), time = $('#time').val();

            if (!userId || !date || !time) {
                $('#infoBox').addClass('d-none');
                $('#turnName').val('');
                $('#typeName').val('');
                return;
            }

            $.get("{{ route('attendances.preview') }}", {
                user_id: userId, date: date, time: time, status: $('#status').val()
            }, function (r) {
                $('#infoBox').removeClass('d-none');
                $('#infoName').text(r.employee.full_name);
                $('#infoDni').text(r.employee.dni);
                $('#infoEmail').text(r.employee.email);
                $('#infoPhone').text(r.employee.phone);

                $('#turnName').val(r.schedule ? r.schedule.label : 'Sin turno');
                $('#typeName').val(cap(r.type));

                // Registros del día
                const $rec = $('#infoRecords').empty();
                if (!r.records.length) {
                    $rec.text('No hay registros para este día.');
                } else {
                    r.records.forEach(function (x) {
                        $rec.append($('<div></div>').text(
                            x.time + ' - ' + cap(x.type) + ' (' + cap(x.status) + ') - Turno ' + x.schedule
                        ));
                    });
                }

                // Mensaje de ayuda
                // Mensaje de ayuda (indica el turno al que se refiere)
                const turno = r.schedule ? r.schedule.label : 'sin turno';
                const $hint = $('#infoHint').removeClass('alert-warning alert-danger alert-success');

                if (r.error) {
                    $hint.addClass('alert-danger').text(r.error);
                } else if (r.type === 'entrada') {
                    $hint.addClass('alert-warning').text('Primer registro del turno ' + turno + ': será ENTRADA');
                } else {
                    $hint.addClass('alert-success').text('Ya hay una entrada en el turno ' + turno + ': será SALIDA');
                }
            });
        }

        $user.on('change', refresh);
        $('#date, #time, #status').on('change input', refresh);
        refresh();
    });
</script>