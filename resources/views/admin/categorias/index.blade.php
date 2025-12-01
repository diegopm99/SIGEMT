@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2>Gestión de Categorías</h2>
        <div>
            <button class="btn btn-outline-primary" id="reload">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Recargar</button>
            <button class="btn btn-primary" id="reg-categoria">
                <i class="fa-solid fa-plus"></i>
                Nuevo</button>
        </div>
    </div>
    <table id="categoriasTable" class="table table-striped nowrap w-100">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Fecha de registro</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

    <!-- Modal Registrar/Editar categoria -->
    <div class="modal fade" id="modalCategoria" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="form-categoria">
                    <div class="modal-header">
                        <h5 class="modal-title"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id_cat" />
                        <div class="mb-3">
                            <label class="form-label" for="nom_cat">Nombre:</label>
                            <input class="form-control" name="nom_cat" id="nom_cat"
                                placeholder="Ingresar el nombre de la categoría" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="descripcion">Descripción:</label>
                            <textarea class="form-control" name="descripcion" id="descripcion"
                                placeholder="Ingresar la descripción de la categoría"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i>
                            Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {

            let categoriasMap = {}

            let tabla = $('#categoriasTable').DataTable({
                ajax: "/admin/categorias",
                columns: [{
                        data: 'id_cat'
                    },
                    {
                        data: 'nom_cat'
                    },
                    {
                        data: 'descripcion'
                    },
                    {
                        data: 'created_at',
                        render: data => data || 's.f.'
                    },
                    {
                        data: 'deleted_at',
                        render: function(data, type, row) {
                            if (!data) {
                                return `<span class="badge bg-success">Activo</span>`
                            }
                            return `<span class="badge bg-danger">Inactivo</span>`
                        }
                    },
                    {
                        data: "id_cat",
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function(data, type, row) {
                            categoriasMap[data] = row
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

            //Registrar categoria
            $("#form-categoria").validate({
                rules: {
                    nom_cat: {
                        required: true,
                        maxlength: 100
                    },
                    descripcion: {
                        required: true,
                        maxlength: 255
                    }
                },
                messages: {
                    nom_cat: {
                        required: "El nombre de la categoría es obligatorio",
                        maxlength: "Máximo 100 caracteres"
                    },
                    descripcion: {
                        required: "La descripción de la categoría es obligatoria",
                        maxlength: "Máximo 255 caracteres"
                    }
                },
                errorPlacement: function(error, element) {
                    return false;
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
                        text: "Se procederá a registrar la categoría.",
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

            //Editar categoria
            $('#categoriasTable').on('click', '.btn-editar', function() {
                $('#loader-admin').show()
                limpiarForm()
                let id = $(this).data('id')
                let fila = categoriasMap[id]
                $('#id_cat').val(fila.id_cat)
                $('#nom_cat').val(fila.nom_cat)
                $('#descripcion').val(fila.descripcion)
                $('.modal-title').text('Editar categoría')
                $('#modalCategoria').modal('show')
                $('#loader-admin').hide()
            })

            //Eliminar categoria
            $('#categoriasTable').on('click', '.btn-eliminar', function() {
                let btn = $(this)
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
                        let id = btn.data('id')
                        $.ajax({
                            url: `/admin/categorias/${id}`,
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

            //restaurar categoria
            $('#categoriasTable').on('click', '.btn-restaurar', function() {
                Swal.fire({
                    title: "Alerta",
                    text: '¿Seguro que desea restaurar esta categoría?',
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3b5998",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Confirmar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        let id_cat = $(this).data('id')
                        $('#loader-admin').show()
                        $.ajax({
                            url: `/admin/categorias/restore/${id_cat}`,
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

            $('#reg-categoria').on('click', function() {
                limpiarForm()
                $('.modal-title').text('Registrar categoría')
                $('#modalCategoria').modal('show')
            })

            $('#modalCategoria').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

            $('#reload').on('click', function() {
                categoriasMap = {}
                tabla.ajax.reload()
            })

            function save() {
                let formData = new FormData($('#form-categoria')[0])
                let id_cat = $('#id_cat').val()
                if (id_cat) formData.append('id_cat', id_cat)
                let url = id_cat ? '/admin/categorias/update' : '/admin/categorias/store'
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
                            $('#modalCategoria').modal('hide')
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

            function limpiarForm() {
                $('#form-categoria')[0].reset()
                $('#id_cat').val('')
            }
        })
    </script>
@endpush
