<div class="row">
    <div class="col-md-6 mb-3">
        <label class="fw-bold">Personal *</label>
        @if (isset($vacation))
            {{-- Al editar, la persona no se puede cambiar --}}
            <input type="text" class="form-control" readonly
                   value="{{ $vacation->user->lastname }} {{ $vacation->user->name }} - {{ $vacation->user->dni }}">
            <input type="hidden" id="user_id_fixed" value="{{ $vacation->user_id }}">
        @else
            {!! Form::select('user_id', $employees, null, ['class' => 'form-control', 'id' => 'user_id', 'placeholder' => 'Buscar empleado por nombre o DNI', 'required']) !!}
        @endif
    </div>

    <div class="col-md-6 mb-3">
        {!! Form::label('days', 'Días Solicitados *', ['class' => 'fw-bold']) !!}
        {!! Form::number('days', null, ['class' => 'form-control', 'id' => 'days', 'min' => 1, 'max' => 30, 'placeholder' => 'Número de días', 'required']) !!}
        <small id="balanceHint" class="text-primary fw-bold"></small>
    </div>

    <div class="col-md-6 mb-3">
        {!! Form::label('start_date', 'Fecha de Inicio *', ['class' => 'fw-bold']) !!}
        {!! Form::date('start_date', isset($vacation) ? null : now()->toDateString(), ['class' => 'form-control', 'id' => 'start_date', 'min' => now()->toDateString(), 'required']) !!}
    </div>

    <div class="col-md-6 mb-3">
        <label class="fw-bold">Fecha de Fin</label>
        <input type="text" id="endDisplay" class="form-control" readonly placeholder="dd/mm/aaaa">
        <small class="text-muted">Se calcula según los días solicitados</small>
    </div>
</div>

<div class="mb-3">
    {!! Form::label('notes', 'Notas', ['class' => 'fw-bold']) !!}
    {!! Form::textarea('notes', null, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Observaciones o comentarios sobre la solicitud...']) !!}
</div>

<div class="border border-warning-subtle bg-warning-subtle text-body rounded p-3">
    <b><i class="bi bi-exclamation-triangle-fill"></i> Importante:</b>
    <ul class="mb-0">
        <li>Solo personal <b>nombrado</b> y <b>contrato permanente</b> puede solicitar vacaciones</li>
        <li>No se pueden solicitar vacaciones en fechas que coincidan con otras solicitudes aprobadas o pendientes</li>
        <li>Las solicitudes pendientes pueden ser editadas o eliminadas</li>
    </ul>
</div>

<script>
    $(function () {
        // Buscador de personal dentro del modal
        if ($('#user_id').length) {
            $('#user_id').select2({
                dropdownParent: $('#formModal'),
                width: '100%',
                placeholder: 'Buscar empleado por nombre o DNI',
                allowClear: true
            });
        }

        const dos = n => String(n).padStart(2, '0');

        // Fecha de fin = inicio + días - 1
        function updateEnd() {
            const start = $('#start_date').val();
            const days  = parseInt($('#days').val());

            if (!start || !days || days < 1) {
                $('#endDisplay').val('');
                return;
            }

            const [y, m, d] = start.split('-').map(Number);
            const fin = new Date(y, m - 1, d + days - 1);
            $('#endDisplay').val(dos(fin.getDate()) + '/' + dos(fin.getMonth() + 1) + '/' + fin.getFullYear());
        }

        // Días disponibles de la persona en el año de la fecha de inicio
        function updateBalance() {
            const userId = $('#user_id').val() || $('#user_id_fixed').val();
            const start  = $('#start_date').val();

            if (!userId || !start) {
                $('#balanceHint').text('');
                return;
            }

            $.get("{{ route('vacations.balance') }}", { user_id: userId, year: start.substring(0, 4) }, function (r) {
                $('#balanceHint').text('Días disponibles en ' + r.year + ': ' + r.available + ' de ' + r.max);
            });
        }

        $('#days, #start_date').on('input change', updateEnd);
        $('#user_id, #start_date').on('change', updateBalance);

        updateEnd();
        updateBalance();
    });
</script>