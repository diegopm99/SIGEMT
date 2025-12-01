@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2>Gestión de Tipos</h2>
        <div>
            <button class="btn btn-outline-primary" id="reload">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Recargar</button>
            <button class="btn btn-primary" id="reg-tipo">
                <i class="fa-solid fa-plus"></i>
                Nuevo</button>
        </div>
    </div>
    <table id="tiposTable" class="table table-striped nowrap w-100">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Fecha de registro</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

    <!-- Modal Registrar/Editar Tipos -->
    <div class="modal fade" id="modalTipo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form-tipo">
                        <input type="hidden" id="id_tipo" />
                        <div class="mb-3">
                            <label class="form-label" for="id_cat">Categoría</label>
                            <select name="id_cat" id="id_cat">
                                {{-- Dinamico --}}
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="nom_tipo">Nombre del tipo</label>
                            <input class="form-control" name="nom_tipo" id="nom_tipo"
                                placeholder="Ingresar el nombre del tipo" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="descripcion">Descripción</label>
                            <input class="form-control" name="descripcion" id="descripcion"
                                placeholder="Ingresar la descripción del tipo" />
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" form="form-tipo"><i class="fa-solid fa-floppy-disk"></i>
                        Guardar</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {

            let tiposMap = {}

            let tabla = $('#tiposTable').DataTable({
                ajax: "/admin/tipos",
                columns: [{
                        data: 'id_tipo'
                    },
                    {
                        data: 'nom_tipo'
                    },
                    {
                        data: 'descripcion'
                    },
                    {
                        data: 'categoria.nom_cat'
                    },
                    {
                        data: 'created_at',
                        render: data => data || 's.f.'
                    },
                    {
                        data: 'deleted_at',
                        render: function(data) {
                            if (!data) {
                                return `<span class="badge bg-success">Activo</span>`
                            }
                            return `<span class="badge bg-danger">Inactivo</span>`
                        }
                    },
                    {
                        data: "id_tipo",
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            tiposMap[data] = row
                            if (!row.deleted_at) return `
                                <button class="btn btn-sm btn-primary btn-editar" data-id="${data}">
                                    <i class="fa-solid fa-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger btn-eliminar" data-id="${data}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            `
                            return `
                                <button class="btn btn-sm btn-primary btn-restaurar" data-id="${data}">
                                    <i class="fa-solid fa-trash-can-arrow-up"></i>
                                </button>
                            `
                        }
                    }
                ],
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/2.3.3/i18n/es-ES.json'
                },
                responsive: true,
                pageLength: 10,
                order: []
            })

            $('#reg-tipo').on('click', function() {
                $('#loader-admin').show()
                limpiarForm()
                $('.modal-title').text('Registrar tipo')
                Promise.all([cargarCategorias()]).then(() => {
                    $('#modalTipo').modal('show')
                    $('#loader-admin').hide()
                })
            })

            $('#tiposTable').on('click', '.btn-editar', function() {
                $('#loader-admin').show()
                limpiarForm()
                let id = $(this).data('id')
                let fila = tiposMap[id]
                $('#id_tipo').val(fila.id_tipo)
                $('#nom_tipo').val(fila.nom_tipo)
                $('#descripcion').val(fila.descripcion)
                $('.modal-title').text('Editar tipo')
                Promise.all([
                    cargarCategorias()
                ]).then(() => {
                    $('#id_cat').val(fila.categoria.id_cat).trigger('change')
                    $('#modalTipo').modal('show')
                    $('#loader-admin').hide()
                })
            })

            //Registrar/actualizar usuario
            $("#form-tipo").validate({
                rules: {
                    id_cat: {
                        required: true,
                    },
                    nom_tipo: {
                        required: true,
                        maxlength: 100
                    },
                    descripcion: {
                        required: true
                    },
                },
                messages: {
                    id_cat: {
                        required: "Debe seleccionar una categoría",
                    },
                    nom_tipo: {
                        required: "El nombre del tipo es obligatorio",
                        maxlength: "Máximo 100 caracteres"
                    },
                    descripcion: {
                        required: "La descripción es obligatoria",
                    }
                },
                errorPlacement: function(error, element) {
                    return false
                },
                invalidHandler: function(event, validator) {
                    if (validator.errorList.length) {
                        let errorMessage = validator.errorList[0].message;
                        toastr.error(errorMessage);
                    }
                },
                submitHandler: function(form) {
                    Swal.fire({
                        title: "¿Confirmar registro?",
                        text: "Se procederá a registrar el tipo",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3b5998",
                        cancelButtonColor: "#d33",
                        cancelButtonText: "Cancelar",
                        confirmButtonText: "Sí, registrar"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#loader-admin').show()
                            save()
                        }
                    })
                }
            })

            function save() {
                let formData = new FormData($('#form-tipo')[0])
                let id_tipo = $('#id_tipo').val()
                if (id_tipo) formData.append('id_tipo', id_tipo)
                let url = id_tipo ? '/admin/tipos/update' : '/admin/tipos/store'
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('#csrf-token').attr('content')
                    },
                    success: function(response) {
                        $('#loader-admin').hide()
                        tabla.ajax.reload(null, false);
                        if (response.success) {
                            $('#modalTipo').modal('hide')
                            Swal.fire({
                                title: "Completado!",
                                text: response.message,
                                icon: "success"
                            })
                        } else {
                            Swal.fire({
                                title: "Error!",
                                text: response.message,
                                icon: "error"
                            })
                        }
                    },
                    error: function() {
                        $('#loader-admin').hide()
                        toastr.error('Error de conexión con el servidor')
                    }
                })
            }

            // Eliminar tipos
            $('#tiposTable').on('click', '.btn-eliminar', function() {
                Swal.fire({
                    title: "Alerta",
                    text: 'Los datos se eliminarán permanentemente',
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3b5998",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Confirmar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loader-admin').show()
                        let id_tipo = $(this).data('id')
                        $.ajax({
                            url: `/admin/tipos/${id_tipo}`,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                $('#loader-admin').hide()
                                if (response.success) {
                                    tabla.ajax.reload(null, false);
                                    Swal.fire({
                                        title: "Completado!",
                                        text: response.message,
                                        icon: "success"
                                    })
                                } else {
                                    Swal.fire({
                                        title: "Error!",
                                        text: response.message,
                                        icon: "error"
                                    })
                                }
                            },
                            error: function() {
                                $('#loader-admin').hide()
                                toastr.error('Error de conexión con el servidor')
                            }
                        })
                    }
                })
            })

            //restaurar tipos
            $('#tiposTable').on('click', '.btn-restaurar', function() {
                Swal.fire({
                    title: "Alerta",
                    text: '¿Seguro que desea restaurar este usuario?',
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3b5998",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Confirmar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        let id_tipo = $(this).data('id')
                        $('#loader-admin').show()
                        $.ajax({
                            url: `/admin/tipos/restore/${id_tipo}`,
                            type: 'PUT',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                $('#loader-admin').hide()
                                if (response.success) {
                                    tabla.ajax.reload(null, false);
                                    Swal.fire({
                                        title: "Completado!",
                                        text: response.message,
                                        icon: "success"
                                    })
                                } else {
                                    Swal.fire({
                                        title: "Error!",
                                        text: response.message,
                                        icon: "error"
                                    })
                                }
                            },
                            error: function() {
                                $('#loader-admin').hide()
                                toastr.error('Error de conexión con el servidor')
                            }
                        })
                    }
                })
            })

            $('#modalTipo').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

            $('#reload').on('click', function() {
                tiposMap = {}
                tabla.ajax.reload();
            })

            function limpiarForm() {
                $('#form-tipo')[0].reset()
                $('#id_tipo').val('')
            }

            function cargarCategorias() {
                return $.get('/admin/categorias').then(response => {
                    $('#id_cat').empty().append('<option></option>')
                    response.data.forEach(c => {
                        $('#id_cat').append(
                            `<option value="${c.id_cat}">${c.nom_cat}</option>`
                        )
                    })
                })
            }

            $('#id_cat').select2({
                dropdownParent: $('#modalTipo'),
                theme: 'bootstrap-5',
                placeholder: 'Seleccione una categoría',
                allowClear: true,
                width: '100%'
            })
        })
    </script>
@endpush
