// Cada pantalla define antes un objeto CRUD con sus datos (ver index.blade.php)
$(function () {

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': CRUD.csrf } });

    // ---------- Tabla con búsqueda y paginación ----------
    $('#DataTable').DataTable($.extend({
        order: [],
        language: {
            search: 'Buscar:',
            lengthMenu: 'Mostrar _MENU_ registros',
            info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
            infoEmpty: 'Mostrando 0 a 0 de 0 registros',
            infoFiltered: '(filtrado de _MAX_ registros)',
            zeroRecords: 'No se encontraron resultados',
            emptyTable: CRUD.emptyText || 'No hay registros',
            paginate: { first: 'Primero', previous: 'Anterior', next: 'Siguiente', last: 'Último' }
        }
    }, CRUD.tableOptions || {}));

    // ---------- Abrir el modal con un formulario ----------
    function openModal(title, url) {
        $.get(url, function (html) {
            $('#formModalLabel').html(title);
            $('#formModal .modal-body').html(html);
            $('#formModal').modal('show');
            $(document).trigger('modal:loaded'); // por si un formulario necesita inicializar algo
        }).fail(function () {
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo cargar el formulario.' });
        });
    }

    $(document).on('click', '.btnNuevo', function () {
        openModal(CRUD.newTitle, CRUD.createUrl);
    });

    $(document).on('click', '.btnEditar', function () {
        openModal(CRUD.editTitle, CRUD.editUrl.replace(':id', $(this).data('id')));
    });

    // ---------- Guardar o actualizar por AJAX ----------
    $(document).on('submit', '.ajax-form', function (e) {
        e.preventDefault();
        const $btn = $(this).find('[type=submit]').prop('disabled', true);

        $.ajax({
            url: this.action,
            type: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function (res) {
                $('#formModal').modal('hide');
                Swal.fire({ icon: 'success', title: 'Proceso exitoso!', text: res.message })
                    .then(function () { location.reload(); });
            },
            error: function (xhr) {
                $btn.prop('disabled', false);
                if (xhr.status === 422) {
                    const errores = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    Swal.fire({ icon: 'error', title: 'Revise los datos', html: errores });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ocurrió un error',
                        text: (xhr.responseJSON && xhr.responseJSON.message) || 'Error inesperado.'
                    });
                }
            }
        });
    });

    // ---------- Eliminar con confirmación ----------
    $(document).on('click', '.btnEliminar', function () {
        const url = $(this).data('url');

        Swal.fire({
            title: CRUD.deleteTitle || 'Está seguro de eliminar?',
            text: CRUD.deleteText || 'Esto no se puede revertir!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: CRUD.deleteButton || 'Si, eliminar!',
            cancelButtonText: 'Cancelar'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            $.ajax({
                url: url,
                type: 'DELETE',
                success: function (res) {
                    Swal.fire({ icon: 'success', title: 'Proceso exitoso!', text: res.message })
                        .then(function () { location.reload(); });
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'No se pudo eliminar',
                        text: (xhr.responseJSON && xhr.responseJSON.message) || 'Error inesperado.'
                    });
                }
            });
        });
    });
});