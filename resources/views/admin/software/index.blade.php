@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2>Gestión de Softwares</h2>
        <div>
            <button class="btn btn-outline-primary" id="reload">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Recargar</button>
            <button class="btn btn-primary" id="reg-soft">
                <i class="fa-solid fa-plus"></i>
                Nuevo</button>
        </div>
    </div>
    <table id="softwareTable" class="table table-striped nowrap w-100">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Fabricante</th>
                <th>Versión</th>
                <th>Fecha de registro</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

    <!-- Modal Registrar/Editar Software -->
    <div class="modal fade" id="modalSoftware" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form-software">
                        <input type="hidden" id="id_soft" />
                        <div class="mb-3">
                            <label class="form-label" for="id_tipo">Tipo</label>
                            <select name="id_tipo" id="id_tipo">
                                {{-- Dinamico --}}
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="nom_soft">Nombre del Software</label>
                            <input class="form-control" name="nom_soft" id="nom_soft"
                                placeholder="Ingresar el nombre del software" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="fabricante">Fabricante</label>
                            <input class="form-control" name="fabricante" id="fabricante"
                                placeholder="Ingresar el fabricante del software" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="version">Versión</label>
                            <input class="form-control" name="version" id="version"
                                placeholder="Ingresar la versión del software" />
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" form="form-software"><i
                            class="fa-solid fa-floppy-disk"></i>
                        Guardar</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {

            let softwareMap = {}

            let tabla = $('#softwareTable').DataTable({
                ajax: "/admin/software",
                columns: [{
                        data: 'id_soft'
                    },
                    {
                        data: 'nom_soft'
                    },
                    {
                        data: 'tipo.nom_tipo'
                    },
                    {
                        data: 'fabricante'
                    },
                    {
                        data: 'version'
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
                        data: "id_soft",
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function(data, type, row) {
                            softwareMap[data] = row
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

            $('#reg-soft').on('click', function() {
                limpiarForm()
                $('#loader-admin').show()
                $('.modal-title').text('Registrar software')
                Promise.all([
                    cargarTipos()
                ]).then(() => {
                    $('#loader-admin').hide()
                    $('#modalSoftware').modal('show')
                })
            })

            $('#softwareTable').on('click', '.btn-editar', function() {
                $('#loader-admin').show()
                limpiarForm()
                let id = $(this).data('id')
                let fila = softwareMap[id]
                $('#id_soft').val(fila.id_soft)
                $('#nom_soft').val(fila.nom_soft)
                $('#fabricante').val(fila.fabricante)
                $('#version').val(fila.version)
                $('.modal-title').text('Editar software')
                Promise.all([
                    cargarTipos()
                ]).then(() => {
                    $('#id_tipo').val(fila.tipo.id_tipo).trigger('change')
                    $('#loader-admin').hide()
                    $('#modalSoftware').modal('show')
                })
            })

            //Registrar/actualizar usuario
            $("#form-software").validate({
                rules: {
                    id_tipo: {
                        required: true,
                    },
                    nom_soft: {
                        required: true,
                    },
                    fabricante: {
                        required: true
                    },
                    version: {
                        required: true
                    }
                },
                messages: {
                    id_tipo: {
                        required: "Debe seleccionar una tipo",
                    },
                    nom_soft: {
                        required: "El nombre del software es obligatorio",
                    },
                    fabricante: {
                        required: "La descripción es obligatoria",
                    },
                    version: {
                        required: "Debe ingresar la versión del software"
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
                        text: "Se procederá a registrar el software",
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
                let formData = new FormData($('#form-software')[0])
                let id_soft = $('#id_soft').val()
                if (id_soft) formData.append('id_soft', id_soft)
                let url = id_soft ? '/admin/software/update' : '/admin/software/store'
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
                            $('#modalSoftware').modal('hide')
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

            // Eliminar software
            $('#softwareTable').on('click', '.btn-eliminar', function() {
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
                        let id_soft = $(this).data('id')
                        $.ajax({
                            url: `/admin/software/${id_soft}`,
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
            $('#softwareTable').on('click', '.btn-restaurar', function() {
                Swal.fire({
                    title: "Alerta",
                    text: '¿Seguro que desea restaurar este software?',
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3b5998",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Confirmar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        let id_soft = $(this).data('id')
                        $('#loader-admin').show()
                        $.ajax({
                            url: `/admin/software/restore/${id_soft}`,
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

            $('#modalSoftware').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

            $('#reload').on('click', function() {
                softwareMap = {}
                tabla.ajax.reload()
            })

            function cargarTipos() {
                return $.get('/admin/tipos/software').then(response => {
                    $('#id_tipo').empty().append('<option></option>')
                    response.data.forEach(t => {
                        $('#id_tipo').append(
                            `<option value="${t.id_tipo}">${t.nom_tipo}</option>`
                        )
                    })
                })
            }

            $('#id_tipo').select2({
                dropdownParent: $('#modalSoftware'),
                theme: 'bootstrap-5',
                placeholder: 'Seleccione un tipo',
                allowClear: true,
                width: '100%'
            })

            function limpiarForm() {
                $('#form-software')[0].reset()
                $('#id_soft').val('')
            }

        })
    </script>
@endpush
