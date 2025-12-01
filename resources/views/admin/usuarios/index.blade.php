@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2>Gestión de Usuarios</h2>
        <div>
            <button class="btn btn-outline-primary" id="reload">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Recargar</button>
            <button class="btn btn-primary" id="reg-usuario">
                <i class="fa-solid fa-plus"></i>
                Nuevo</button>
        </div>
    </div>
    <table id="usuariosTable" class="table table-striped nowrap w-100">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Roles</th>
                <th>Fecha de registro</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

    <!-- Modal Editar Usuario -->
    <div class="modal fade" id="modalUsuario" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form-usuario">
                        <input type="hidden" id="id_user" />
                        <div class="mb-3">
                            <label class="form-label" for="username">Nombre de usuario:</label>
                            <input class="form-control" name="username" id="username"
                                placeholder="Ingresar el nombre del usuario" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email:</label>
                            <input class="form-control" name="email" id="email"
                                placeholder="Ingresar el email del usuario" />
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Ingresa tu contraseña">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fa-solid fa-eye" id="iconShow"></i>
                                    <i class="fa-solid fa-eye-slash d-none" id="iconHide"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="roles">Rol:</label>
                            <select name="roles[]" id="roles" multiple>
                                {{-- Dinamico --}}
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" form="form-usuario"><i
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

            let usuariosMap = {}

            let tabla = $('#usuariosTable').DataTable({
                ajax: "/admin/usuarios",
                columns: [{
                        data: 'id_user'
                    },
                    {
                        data: 'username'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'roles',
                        render: function(data) {
                            if (!data || data.length === 0) return 'Sin rol';
                            return data.map(role => role.nombre).join(', ');
                        }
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
                        data: "id_user",
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            usuariosMap[data] = row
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

            //Editar usuarios
            $('#usuariosTable').on('click', '.btn-editar', function() {
                $('#loader-admin').show()
                limpiarForm()
                let id = $(this).data('id')
                let fila = usuariosMap[id]
                $('#id_user').val(fila.id_user)
                $('#username').val(fila.username)
                $('#email').val(fila.email)
                $('#password').val('')
                $('.modal-title').text('Editar usuario')
                Promise.all([
                    cargarRoles()
                ]).then(() => {
                    let rolesIds = fila.roles.map(r => r.id_rol)
                    $('#roles').val(rolesIds).trigger('change')
                    $('#loader-admin').hide()
                    $('#modalUsuario').modal('show')
                })
            })

            //Eliminar usuarios
            $('#usuariosTable').on('click', '.btn-eliminar', function() {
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
                        let id = $(this).data('id')
                        $.ajax({
                            url: `/admin/usuarios/${id}`,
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

            $('#reg-usuario').on('click', function() {
                limpiarForm()
                $('#loader-admin').show()
                $('.modal-title').text('Registrar usuario')
                Promise.all([cargarRoles()]).then(() => {
                    $('#loader-admin').hide()
                    $('#modalUsuario').modal('show')
                })
            })

            $('#modalUsuario').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

            $('#reload').on('click', function() {
                usuariosMap = {}
                tabla.ajax.reload(null, false);
            })

            $('#togglePassword').on('click', function() {
                let $input = $('#password')
                $('#iconShow, #iconHide').toggleClass('d-none')
                $input.attr('type', $input.attr('type') === 'password' ? 'text' : 'password')
            })

            //Registrar/actualizar usuario
            $("#form-usuario").validate({
                rules: {
                    username: {
                        required: true,
                        maxlength: 100
                    },
                    email: {
                        required: true,
                        maxlength: 100
                    },
                    password: {
                        required: function() {
                            return $('#id_user').val() === ""
                        },
                        minlength: 8
                    }
                },
                messages: {
                    username: {
                        required: "El nombre de usuario es obligatorio",
                        maxlength: "Máximo 100 caracteres"
                    },
                    email: {
                        required: "El correo electrónico es obligatorio",
                        maxlength: "Máximo 100 caracteres"
                    },
                    password: {
                        required: "La contraseña es obligatoria",
                        minlength: "Mínimo 8 caracteres"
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
                        text: "Se procederá a registrar el usuario.",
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
                let formData = new FormData($('#form-usuario')[0])
                let id_user = $('#id_user').val()
                if (id_user) formData.append('id_user', id_user)
                let url = id_user ? '/admin/usuarios/update' : '/admin/usuarios/store'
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
                            $('#modalUsuario').modal('hide')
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

            function cargarRoles() {
                return $.get('/admin/roles').then(response => {
                    $('#roles').empty()
                    response.data.forEach(rol => {
                        $('#roles').append(
                            `<option value="${rol.id_rol}">${rol.nombre}</option>`
                        )
                    })
                })
            }

            function limpiarForm() {
                $('#form-usuario')[0].reset()
                $('#id_user').val('')
            }

            $('#roles').select2({
                dropdownParent: $('#modalUsuario'),
                theme: 'bootstrap-5',
                placeholder: 'Seleccione uno o varios roles',
                allowClear: true,
                width: '100%'
            })

            //restaurar usuario
            $('#usuariosTable').on('click', '.btn-restaurar', function() {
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
                        let id_user = $(this).data('id')
                        $('#loader-admin').show()
                        $.ajax({
                            url: `/admin/usuarios/restore/${id_user}`,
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
        })
    </script>
@endpush
