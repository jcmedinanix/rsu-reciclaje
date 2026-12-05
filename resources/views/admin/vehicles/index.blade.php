@extends('adminlte::page')

@section('title', 'Vehículos')

@section('content_header')
    <h1><i class="fas fa-car"></i> Lista de Vehículos</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-end">
            <button class="btn btn-primary btnNuevo"><i class="bi bi-plus-lg"></i> Nuevo Vehículo</button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover" id="DataTable">
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Código</th>
                        <th>Placa</th>
                        <th>Año</th>
                        <th>Capacidad (Tn)</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Tipo</th>
                        <th>Color</th>
                        <th>Estado</th>
                        <th width="130">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vehicles as $vehicle)
                        <tr>
                            <td>
                                <img src="{{ $vehicle->profile_image_url }}" class="rounded"
                                     style="width:60px; height:45px; object-fit:cover;">
                            </td>
                            <td class="fw-bold">{{ $vehicle->name }}</td>
                            <td><code>{{ $vehicle->code }}</code></td>
                            <td><code>{{ $vehicle->plate }}</code></td>
                            <td>{{ $vehicle->year }}</td>
                            <td>{{ number_format($vehicle->load_capacity, 2) }}</td>
                            <td>{{ $vehicle->brand->name ?? '-' }}</td>
                            <td>{{ $vehicle->model->name ?? '-' }}</td>
                            <td>{{ $vehicle->type->name ?? '-' }}</td>
                            <td>
                                <span class="d-inline-block rounded border"
                                      title="{{ $vehicle->color->name ?? '' }}"
                                      style="width:30px; height:20px; background: {{ $vehicle->color->code ?? '#fff' }};"></span>
                            </td>
                            <td>
                                @if ($vehicle->status)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm btnEditar" title="Editar" data-id="{{ $vehicle->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-info btn-sm btnImagenes" title="Imágenes"
                                        data-url="{{ route('vehicles.images', $vehicle->id) }}">
                                    <i class="bi bi-images"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar" title="Eliminar"
                                        data-url="{{ route('vehicles.destroy', $vehicle->id) }}">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.modal', ['size' => 'modal-lg'])
@stop

@section('js')
<script>
    const CRUD = {
        csrf: '{{ csrf_token() }}',
        createUrl: "{{ route('vehicles.create') }}",
        editUrl: "{{ route('vehicles.edit', ':id') }}",
        newTitle: '<i class="bi bi-truck"></i> Nuevo Vehículo',
        editTitle: '<i class="bi bi-truck"></i> Editar Vehículo',
        emptyText: 'No hay vehículos registrados',
        tableOptions: { scrollX: true }
    };
</script>
<script src="{{ asset('js/crud.js') }}"></script>

<script>
    // ================== Gestión de imágenes ==================
    let pendingFiles = [];      // imágenes elegidas que todavía no se guardan
    let imagesUrl = '';         // dirección para volver a cargar la ventana de imágenes
    let needReload = false;     // true si se cambió algo y la tabla debe refrescarse

    function loadImages(openModal) {
        $.get(imagesUrl, function (html) {
            pendingFiles = [];
            $('#formModalLabel').html('<i class="bi bi-images"></i> Gestión de Imágenes');
            $('#formModal .modal-body').html(html);
            if (openModal) $('#formModal').modal('show');
        }).fail(function () {
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo cargar la ventana de imágenes.' });
        });
    }

    // Abrir la ventana de imágenes de un vehículo
    $(document).on('click', '.btnImagenes', function () {
        imagesUrl = $(this).data('url');
        needReload = false;
        loadImages(true);
    });

    // Si se agregó, quitó o cambió una imagen, se refresca la tabla al cerrar
    document.getElementById('formModal').addEventListener('hidden.bs.modal', function () {
        if (needReload) location.reload();
    });

    // ---------- Elegir imágenes (clic o arrastrar) ----------
    $(document).on('click', '#dropZone', function () {
        $('#imagesInput').click();
    });

    $(document).on('change', '#imagesInput', function () {
        addFiles(this.files);
        this.value = '';
    });

    $(document).on('dragover', '#dropZone', function (e) {
    e.preventDefault();
    $(this).addClass('bg-info-subtle');
    });

    $(document).on('dragleave', '#dropZone', function (e) {
        e.preventDefault();
        $(this).removeClass('bg-info-subtle');
    });

    $(document).on('drop', '#dropZone', function (e) {
        e.preventDefault();
        $(this).removeClass('bg-info-subtle');
        addFiles(e.originalEvent.dataTransfer.files);
    });

    function addFiles(fileList) {
        const permitidos = ['image/jpeg', 'image/png', 'image/gif'];

        Array.from(fileList).forEach(function (file) {
            if (!permitidos.includes(file.type)) {
                Swal.fire({ icon: 'warning', title: 'Formato no permitido', text: file.name + ': use JPEG, PNG, JPG o GIF.' });
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({ icon: 'warning', title: 'Imagen muy pesada', text: file.name + ' supera los 2 MB.' });
                return;
            }
            pendingFiles.push(file);
        });

        renderPending();
    }

    function renderPending() {
        const $list = $('#pendingList').empty();

        pendingFiles.forEach(function (file, i) {
            const $card = $('<div class="position-relative border rounded p-1 text-center" style="width:120px;"></div>');
            $card.append($('<img>').attr('src', URL.createObjectURL(file))
                .css({ width: '100%', height: '80px', 'object-fit': 'cover' }));
            $card.append($('<small class="d-block text-truncate"></small>').text(file.name));
            $card.append($('<small class="text-muted"></small>').text((file.size / 1024).toFixed(2) + ' KB'));
            $card.append($('<button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 btnRemovePending"></button>')
                .attr('data-index', i).html('&times;'));
            $list.append($card);
        });
    }

    $(document).on('click', '.btnRemovePending', function () {
        pendingFiles.splice($(this).data('index'), 1);
        renderPending();
    });

    // ---------- Guardar las imágenes elegidas ----------
    $(document).on('click', '#btnSaveImages', function () {
        if (!pendingFiles.length) {
            Swal.fire({ icon: 'info', title: 'Sin imágenes nuevas', text: 'Agregue al menos una imagen para guardar.' });
            return;
        }

        const formData = new FormData();
        pendingFiles.forEach(function (file) { formData.append('images[]', file); });

        $.ajax({
            url: $('#imagesPanel').data('store-url'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                $('#formModal').modal('hide');
                Swal.fire({ icon: 'success', title: 'Proceso exitoso!', text: res.message })
                    .then(function () { location.reload(); });
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errores = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    Swal.fire({ icon: 'error', title: 'Revise las imágenes', html: errores });
                } else {
                    Swal.fire({ icon: 'error', title: 'Ocurrió un error', text: 'Error inesperado.' });
                }
            }
        });
    });

    // ---------- Imagen principal (corona) ----------
    $(document).on('click', '.btnSetProfile', function () {
        $.post($(this).data('url'), function () {
            needReload = true;
            loadImages(false);
        }).fail(function () {
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo cambiar la imagen principal.' });
        });
    });

    // ---------- Eliminar una imagen ----------
    $(document).on('click', '.btnDelImage', function () {
        const url = $(this).data('url');

        Swal.fire({
            title: 'Eliminar esta imagen?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, eliminar',
            cancelButtonText: 'Cancelar'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            $.ajax({
                url: url,
                type: 'DELETE',
                success: function () {
                    needReload = true;
                    loadImages(false);
                },
                error: function () {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo eliminar la imagen.' });
                }
            });
        });
    });

    // ---------- Ampliar una imagen ----------
    $(document).on('click', '.zoomImg', function () {
        Swal.fire({
            imageUrl: $(this).data('src'),
            imageAlt: 'Imagen del vehículo',
            showConfirmButton: false,
            showCloseButton: true,
            width: 'auto'
        });
    });
</script>
@stop