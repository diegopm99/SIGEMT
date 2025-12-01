@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2>Gestión de Componentes</h2>
        <div>
            <button class="btn btn-outline-primary" id="reload">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Recargar</button>
            <button class="btn btn-primary" id="reg-componente">
                <i class="fa-solid fa-plus"></i>
                Nuevo</button>
        </div>
    </div>
    <table id="compTable" class="table table-striped nowrap w-100">
        <thead>
            <tr>
                <th>ID</th>
                <th>Modelo</th>
                <th>Capacidad</th>
                <th>Otras características</th>
                <th>Tipo</th>
                <th>Marca</th>
                <th>Estado 1</th>
                <th>Estado 2</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
@endsection

@push('scripts')
    <script>
        $(function() {
            let tabla = $('#compTable').DataTable({
                ajax: "/admin/componentes",
                columns: [{
                        data: 'id_componente'
                    },
                    {
                        data: 'modelo'
                    },
                    {
                        data: 'capacidad'
                    },
                    {
                        data: 'otros'
                    },
                    {
                        data: 'tipo.nom_tipo'
                    },
                    {
                        data: 'marca.nom_marca'
                    },
                    {
                        data: 'estado'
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
                        data: "id_componente",
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-primary btn-editar" data-id="${data}">
                                    <i class="fa-solid fa-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger btn-eliminar" data-id="${data}">
                                    <i class="fa-solid fa-trash"></i>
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

            $('#compTable').on('click', '.btn-editar', function() {
                let id = $(this).data('id');
                let fila = tabla.row($(this).parents('tr')).data();
                alert(
                    `Editar fila con ID: ${id}, Descripcion: ${fila.descripcion}`
                );
                // Aquí podrías abrir un modal Bootstrap para editar
            });

            // Evento para ELIMINAR
            $('#compTable').on('click', '.btn-eliminar', function() {
                let id = $(this).data('id');
                //tabla.row($(this).parents('tr')).remove().draw();
                alert(`Fila con ID ${id} eliminada`);
            });
        })
    </script>
@endpush
