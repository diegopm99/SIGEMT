@extends('layouts.admin')

@push('styles')
    <style>
    </style>
@endpush

@section('content')
    <h2>Gestión de Mantenimientos</h2>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="filtroTecnico">Filtrar por Técnico</label>
                        <select id="filtroTecnico">
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="filtroBien">Filtrar por Bien</label>
                        <input class="form-control" type="search" placeholder="Ingrese un código patrimonial"
                            id="filtroBien" />
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="filtroTipo">Filtrar por Tipo de Mantenimiento</label>
                        <select id="filtroTipo">
                            <option></option>
                            <option value="Preventivo">Preventivo</option>
                            <option value="Correctivo">Correctivo</option>
                        </select>
                    </div>
                    <div class="row mb-3">
                        <span class="form-label">Filtrar por fecha (Atención):</span>
                        <div class="col-xl-6 d-flex align-items-center">
                            <label for="minDate">Desde:</label>
                            <input type="date" class="ms-1 form-control" id="minDate">
                        </div>
                        <div class="col-xl-6 d-flex align-items-center">
                            <label for="maxDate">Hasta:</label>
                            <input type="date" class="ms-1 form-control" id="maxDate">
                        </div>
                    </div>
                </div>
                <div>
                    <button id="btnFiltrar" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
                    <button id="btnReset" class="btn btn-secondary"><i class="fa-solid fa-eraser"></i> Limpiar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <div>
                    <button class="btn btn-secondary me-1" id="btnExcel">
                        <i class="fa-solid fa-file-excel"></i> Excel
                    </button>
                    <button class="btn btn-secondary me-1" id="btnPDF">
                        <i class="fa-solid fa-file-pdf"></i> PDF
                    </button>
                    <button class="btn btn-secondary" id="btnPrint">
                        <i class="fa-solid fa-print"></i> Imprimir
                    </button>
                </div>
                <div>
                    <button class="btn btn-outline-primary me-1" id="reload">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Recargar</button>
                    <button class="btn btn-primary" id="reg-mant">
                        <i class="fa-solid fa-plus"></i>
                        Nuevo</button>
                </div>
            </div>

            <table id="mantTable" class="table table-striped nowrap w-100">
                <thead class="align-middle">
                    <tr>
                        <th>ID</th>
                        <th class="text-wrap">Código patrimonial</th>
                        <th>Equipo</th>
                        <th>Tecnico_id</th>
                        <th>Técnico</th>
                        <th>Mantenimiento</th>
                        <th>Recepcionado</th>
                        <th>Atendido</th>
                        <th>Descripción</th>
                        <th>Observaciones</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Editar mantenimiento -->
    <div class="modal fade" id="modalMant" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form enctype="multipart/form-data" id="form-mant">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="tipo-mant">Tipo de mantenimiento</label>
                                <select class="form-select" id="tipo-mant" name="tipo-mant">
                                    <option value="" selected disabled>--Seleccionar--</option>
                                    <option value="Preventivo">Preventivo</option>
                                    <option value="Correctivo">Correctivo</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="usuario-mant">Técnico encargado</label>
                                <select class="form-select" id="usuario-mant" name="usuario-mant">
                                    {{-- Dinamico --}}
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="fecha-ingreso">Fecha de internamiento</label>
                                <input class="form-control" type="date" id="fecha-ingreso" name="fecha-ingreso" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="fecha-salida">Fecha de alta</label>
                                <input class="form-control" type="date" id="fecha-salida" name="fecha-salida" />
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="descrip-mant">Descripción</label>
                            <textarea class="form-control" placeholder="Detallar mantenimiento" id="descrip-mant" name="descrip-mant"
                                rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="obser-mant">Observaciones</label>
                            <textarea class="form-control" placeholder="Ingresar observaciones" id="obser-mant" name="obser-mant"
                                rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="doc-mant">Documento</label>
                            <input class="form-control" type="file" id="doc-mant" name="doc-mant" />
                            <div class="form-text">Formatos aceptados: PDF, JPG, JPEG, PNG. Tamaño máximo: 5MB
                            </div>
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

            let mantMap = {}

            let tabla = $('#mantTable').DataTable({
                ajax: "/admin/mantenimientos",
                columnDefs: [{
                    className: 'text-wrap',
                    targets: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
                }],
                columns: [{
                        data: 'id_mantenimiento'
                    },
                    {
                        data: 'bien.codigo_pat'
                    },
                    {
                        data: 'bien.descripcion'
                    },
                    {
                        data: 'tecnico.id',
                        visible: false,
                        searchable: true
                    },
                    {
                        data: 'tecnico.nombre_completo'
                    },
                    {
                        data: 'tipo_mantenimiento'
                    },
                    {
                        data: 'fecha_ingreso',
                        render: data => data || 's.f.'
                    },
                    {
                        data: 'fecha_salida',
                        render: data => data || 's.f.'
                    },
                    {
                        data: 'descripcion'
                    },
                    {
                        data: 'observaciones'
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
                        data: "id_mantenimiento",
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            mantMap[data] = row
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
                dom: 'lrtip',
                buttons: [{
                        extend: 'excelHtml5',
                        title: 'Reporte de Mantenimientos',
                        exportOptions: {
                            columns: [1, 2, 4, 5, 6, 7, 8, 9, 10]
                        },
                    },
                    {
                        extend: 'pdfHtml5',
                        title: 'Reporte de Mantenimientos',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        exportOptions: {
                            columns: [1, 2, 4, 5, 6, 7, 8, 9, 10]
                        },
                        customize: function(doc) {
                            doc.defaultStyle.fontSize = 8;
                            doc.styles.tableHeader.fontSize = 9;
                            doc.pageMargins = [20, 40, 20, 40];
                        }
                    },
                    {
                        extend: 'print',
                        title: 'Reporte de Mantenimientos',
                        orientation: 'landscape',
                        exportOptions: {
                            columns: [1, 2, 4, 5, 6, 7, 8, 9, 10]
                        },
                        customize: function(win) {
                            $(win.document.body)
                                .css('font-size', '10px')
                                .css('line-height', '1.2')
                            $(win.document.body).find('table')
                                .addClass('compact')
                                .css('font-size', 'inherit')
                            $(win.document.body).find('h1')
                                .css('text-align', 'center')
                                .css('font-size', '14px')
                        }
                    }
                ],
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/2.3.3/i18n/es-ES.json'
                },
                autoWidth: false,
                responsive: true,
                pageLength: 10,
                order: []
            })

            $('#mantTable').on('click', '.btn-editar', function() {
                $('#loader-admin').show()
                limpiarForm()
                let id = $(this).data('id')
                let fila = mantMap[id]
                $('#tipo-mant').val(fila.tipo_mantenimiento)
                $('#fecha-ingreso').val(fila.fecha_ingreso.split(" ")[0])
                $('#fecha-salida').val(fila.fecha_salida.split(" ")[0])
                $('#descrip-mant').val(fila.descripcion)
                $('#obser-mant').val(fila.observaciones)
                //$('#doc-mant').val(fila.doc_name)
                $('.modal-title').text('Editar mantenimiento')
                Promise.all([
                    cargarTecnicos($('#usuario-mant'))
                ]).then(() => {
                    $('#usuario-mant').val(fila.realizado_por)
                    $('#modalMant').modal('show')
                    $('#loader-admin').hide()
                })
            })

            cargarTecnicos($('#filtroTecnico'))
            inicializarSelect2($('#filtroTecnico'))
            inicializarSelect2($('#filtroTipo'))

            $('#btnFiltrar').on('click', function() {
                let tecnicoId = $('#filtroTecnico').val()
                let codigoPat = $('#filtroBien').val()
                let tipo = $('#filtroTipo').val()
                let min = $('#minDate').val()
                let max = $('#maxDate').val()
                tabla.columns().search('')
                $.fn.dataTable.ext.search = []
                if (tecnicoId) {
                    tabla.column(3).search('^' + tecnicoId + '$', true, false)
                }
                if (codigoPat) {
                    tabla.column(1).search(codigoPat, true, false)
                }
                if (tipo) {
                    tabla.column(5).search(tipo, true, false)
                }
                if (min || max) {
                    let minDate = min ? new Date(min + 'T00:00:00') : null
                    let maxDate = max ? new Date(max + 'T23:59:59.999') : null

                    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                        let rowData = tabla.row(dataIndex).data()
                        let fechaRaw = rowData.fecha_salida
                        if (!fechaRaw) return false
                        let fechaISO = new Date(fechaRaw)
                        if (isNaN(fechaISO)) {
                            const m = fechaRaw.match(/^(\d{4})-(\d{2})-(\d{2})/);
                            if (m) {
                                fechaISO = new Date(m[1], m[2] - 1, m[3]);
                            } else {
                                return false;
                            }
                        }
                        if (minDate && fechaISO < minDate) return false
                        if (maxDate && fechaISO > maxDate) return false
                        return true
                    })
                }
                tabla.draw()
            })

            $('#btnReset').on('click', function() {
                $('#filtroTecnico').val(null).trigger('change')
                $('#filtroBien').val('')
                $('#filtroTipo').val(null).trigger('change')
                $('#minDate').val('')
                $('#maxDate').val('')
                $.fn.dataTable.ext.search = []
                tabla.columns().search('')
                tabla.draw()
            })

            function cargarTecnicos($select) {
                return $.get('/user/ente/tecnicos')
                    .then(response => {
                        $select.empty().append('<option></option>')
                        response.forEach(data => {
                            $select.append(
                                `<option value="${data.id}">${data.nombre_completo}</option>`)
                        })
                    })
            }

            function inicializarSelect2($select) {
                $select.select2({
                    theme: 'bootstrap-5',
                    placeholder: "Seleccione una opción",
                    allowClear: true,
                    width: '100%'
                })
            }

            //Excel
            $('#btnExcel').on('click', function() {
                tabla.button('.buttons-excel').trigger()
            })

            // PDF
            $('#btnPDF').on('click', function() {
                tabla.button('.buttons-pdf').trigger()
            })

            // Print
            $('#btnPrint').on('click', function() {
                tabla.button('.buttons-print').trigger()
            })

            function limpiarForm() {
                $('#form-mant').find('select, textarea, input').val('').trigger('change')
            }

        })
    </script>
@endpush
