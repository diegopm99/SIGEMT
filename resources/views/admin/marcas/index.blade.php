@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2>Gestión de Marcas</h2>
        <div>
            <button class="btn btn-outline-primary" id="reload">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Recargar</button>
            <button class="btn btn-primary" id="reg-marca">
                <i class="fa-solid fa-plus"></i>
                Nuevo</button>
        </div>
    </div>
    <table id="marcasTable" class="table table-striped nowrap w-100">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Fecha de registro</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

    <!-- Modal Registrar/Editar marca -->
    <div class="modal fade" id="modalMarca" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="form-marca">
                    <div class="modal-header">
                        <h5 class="modal-title"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id_marca" />
                        <div class="mb-3">
                            <label class="form-label" for="nom_marca">Nombre</label>
                            <input class="form-control" name="nom_marca" id="nom_marca"
                                placeholder="Ingresar el nombre de la marca" />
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

            let marcasMap = {}
            
            let tabla = $('#marcasTable').DataTable({
                ajax: "/admin/marcas",
                columns: [{
                        data: 'id_marca'
                    },
                    {
                        data: 'nom_marca'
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
                        data: "id_marca",
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function(data, type, row) {
                            marcasMap[data] = row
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

            //Registrar marca
            $("#form-marca").validate({
                rules: {
                    nom_marca: {
                        required: true,
                        maxlength: 100
                    }
                },
                messages: {
                    nom_marca: {
                        required: "El nombre de la marca es obligatorio",
                        maxlength: "Máximo 100 caracteres"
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
                        text: "Se procederá a registrar la marca",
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

            //Editar marca
            $('#marcasTable').on('click', '.btn-editar', function() {
                $('#loader-admin').show()
                limpiarForm()
                let id = $(this).data('id')
                let fila = marcasMap[id]
                $('#id_marca').val(fila.id_marca);
                $('#nom_marca').val(fila.nom_marca);
                $('.modal-title').text('Editar marca');
                $('#modalMarca').modal('show');
                $('#loader-admin').hide()
            })

            //Eliminar marca
            $('#marcasTable').on('click', '.btn-eliminar', function() {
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
                            url: `/admin/marcas/${id}`,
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

            //restaurar marca
            $('#marcasTable').on('click', '.btn-restaurar', function() {
                Swal.fire({
                    title: "Alerta",
                    text: '¿Seguro que desea restaurar esta marca?',
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3b5998",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Confirmar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        let id_marca = $(this).data('id')
                        $('#loader-admin').show()
                        $.ajax({
                            url: `/admin/marcas/restore/${id_marca}`,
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

            $('#reg-marca').on('click', function() {
                limpiarForm()
                $('.modal-title').text('Registrar marca')
                $('#modalMarca').modal('show')
            })

            $('#modalMarca').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

            $('#reload').on('click', function() {
                marcasMap = {}
                tabla.ajax.reload(null, false)
            })

            function save() {
                let formData = new FormData($('#form-marca')[0])
                let id_marca = $('#id_marca').val()
                if(id_marca) formData.append('id_marca', id_marca)
                let url = id_marca ? '/admin/marcas/update' : '/admin/marcas/store'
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
                            $('#modalMarca').modal('hide')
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
                $('#form-marca')[0].reset()
                $('#id_marca').val('')
            }
        })
    </script>
@endpush
