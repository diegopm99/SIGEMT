@extends('layouts.admin')

@push('styles')
    <style>
        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .detail-value {
            font-weight: 500;
            color: #1e293b;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
        }

        .section-title {
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
            font-weight: 600;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 0.3rem;
        }
    </style>
@endpush

@section('content')
    <h2>Gestión de Bienes</h2>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="filtroTipo">Filtrar por Tipo</label>
                        <select id="filtroTipo">
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="filtroMarca">Filtrar por Marca</label>
                        <select id="filtroMarca">
                        </select>
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="filtroModelo">Filtrar por Modelo</label>
                        <select id="filtroModelo">
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="filtroEstado">Filtrar por Garantía</label>
                        <select class="form-select" id="filtroGarantia">
                            <option value="" selected disabled>--Seleccionar--</option>
                            <option value="1">Vigente</option>
                            <option value="0">Expirada</option>
                        </select>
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
                    <button class="btn btn-outline-primary" id="reload">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Recargar</button>
                    <button class="btn btn-primary" id="reg-bien">
                        <i class="fa-solid fa-plus"></i>
                        Nuevo</button>
                </div>
            </div>
            <table id="bienesTable" class="table table-striped nowrap w-100">
                <thead class="align-middle">
                    <tr>
                        <th>ID</th>
                        <th class="text-wrap">Código Patrimonial</th>
                        <th class="text-wrap">Código de barras</th>
                        <th>Descripción</th>
                        <th>Modelo</th>
                        <th class="text-wrap">Número de serie</th>
                        <th>TipoId</th>
                        <th>Tipo</th>
                        <th>MarcaId</th>
                        <th>Marca</th>
                        <th>Fecha de alta</th>
                        <th>GarantíaId</th>
                        <th>Garantía</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Registrar Bien -->
    <div class="modal fade" id="modalRegistrarBien" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="modalRegistrarBien" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Bien</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="codigo-pat">Buscar en Patrimonio:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Ingrese el código patrimonial"
                                id="codigo-pat">
                            <button class="btn btn-primary" type="button" id="btn-buscar-patrimonio"><i
                                    class="bi bi-search"></i> Buscar</button>
                        </div>
                    </div>
                    <div id="info-patrimonio">
                        <form enctype="multipart/form-data" id="formRegistrarBien">
                            <div class="detail-patrimonio mb-3">
                                <h6 class="section-title">Datos de Patrimonio</h6>
                                <div class="detail-grid">
                                    <div class="detail-item">
                                        <span class="detail-label">Código patrimonial</span>
                                        <span class="detail-value" id="cod-pat"></span>
                                        <input type="hidden" name="cod-pat" />
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Código de barras</span>
                                        <span class="detail-value" id="barras-pat"></span>
                                        <input type="hidden" name="cod-barras" />
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Descripción</span>
                                        <span class="detail-value detail-tooltip" id="desc-pat" data-bs-toggle="tooltip"
                                            data-bs-placement="top"></span>
                                        <input type="hidden" name="descripcion" />
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Marca</span>
                                        <span class="detail-value" id="marca-pat"></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Modelo</span>
                                        <span class="detail-value" id="modelo-pat"></span>
                                        <input type="hidden" name="modelo" />
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Número de serie</span>
                                        <span class="detail-value" id="serie-pat"></span>
                                        <input type="hidden" name="numserie" />
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Dependencia</span>
                                        <span class="detail-value" id="depend-pat"></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Ubicacion</span>
                                        <span class="detail-value" id="ubicacion-pat"></span>
                                        <input type="hidden" name="ubicfisica" />
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Responsable</span>
                                        <span class="detail-value" id="usuario-pat"></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Fecha de alta</span>
                                        <span class="detail-value" id="fecha-pat"></span>
                                        <input type="hidden" name="fechaalta" />
                                    </div>
                                </div>
                            </div>
                            <div class="confirmar-datos">
                                <h6 class="section-title">Confirmar Datos Patrimoniales</h6>
                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label" for="select-marca-pat">Confirmar
                                            Marca(*)</label>
                                        <select name="marca" id="select-marca-pat">
                                            {{-- Dinamico --}}
                                        </select>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label" for="select-depend-pat">Confirmar
                                            Dependencia(*)</label>
                                        <select name="depcodigo" id="select-depend-pat">
                                            {{-- Dinamico --}}
                                        </select>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label" for="select-usuario-pat">Confirmar
                                            Responsable(*)</label>
                                        <select name="entcodigo" id="select-usuario-pat">
                                            {{-- Dinamico --}}
                                        </select>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">¿Tiene garantía activa?</label>
                                        <div class="btn-group w-100" role="group"
                                            aria-label="Basic radio toggle button group">
                                            <input type="radio" class="btn-check" value="1" name="garantia"
                                                id="garantia-si" autocomplete="off" checked>
                                            <label class="btn btn-outline-primary" for="garantia-si">Sí</label>
                                            <input type="radio" class="btn-check" value="0" name="garantia"
                                                id="garantia-no" autocomplete="off">
                                            <label class="btn btn-outline-primary" for="garantia-no">No</label>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="image-pat">Imagen</label>
                                        <input class="form-control" type="file" name="imagen-bien" id="image-pat" />
                                        <div class="form-text">Formatos aceptados: JPG, JPEG, PNG. Tamaño máximo: 2MB
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="clasificacion-interna">
                                <h6 class="section-title">Clasificación Interna</h6>
                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label" for="cat-pat">Categoria(*)</label>
                                        <select name="categoria" id="cat-pat">
                                            {{-- Dinamico --}}
                                        </select>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label" for="tipo-pat">Tipo(*)</label>
                                        <select name="tipo" id="tipo-pat">
                                            <option value="">--Seleccionar</option>
                                            {{-- Dinamico --}}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="asignacion-actual">
                                <h6 class="section-title">Asignación Actual</h6>
                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label" for="depend-actual">Dependencia actual</label>
                                        <select name="depactual" id="depend-actual">
                                            {{-- Dinamico --}}
                                        </select>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label" for="ubic-actual">Ubicación actual</label>
                                        <input class="form-control" type="text" placeholder="Ubicación actual"
                                            name="ubicactual" id="ubic-actual" />
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label" for="user-actual">Usuario actual</label>
                                        <select name="entactual" id="user-actual">
                                            {{-- Dinamico --}}
                                        </select>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Tipo de vínculo</label>
                                        <div class="btn-group w-100" role="group"
                                            aria-label="Basic radio toggle button group">
                                            <input type="radio" class="btn-check" value="Asignación" name="vinculo"
                                                id="asignacion">
                                            <label class="btn btn-outline-primary" for="asignacion">Asignación</label>
                                            <input type="radio" class="btn-check" value="Préstamo" name="vinculo"
                                                id="prestamo">
                                            <label class="btn btn-outline-primary" for="prestamo">Préstamo</label>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="observaciones">Observaciones</label>
                                        <textarea class="form-control" name="observaciones" id="observaciones" rows="2"
                                            placeholder="Observaciones respecto al vínculo del bien y el usuario"></textarea>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" form="formRegistrarBien"><i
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
            let bienesMap = {}

            let tabla = $('#bienesTable').DataTable({
                ajax: "/admin/bienes",
                columnDefs: [{
                    className: 'text-wrap',
                    targets: [0, 1, 2, 3, 4, 5, 6, 7, 9, 10, 11, 12, 13]
                }],
                columns: [{
                        data: 'id_bien'
                    },
                    {
                        data: 'codigo_pat'
                    },
                    {
                        data: 'cod_barras'
                    },
                    {
                        data: 'descripcion',
                        className: 'text-wrap'
                    },
                    {
                        data: 'modelo'
                    },
                    {
                        data: 'num_serie'
                    },
                    {
                        data: 'tipo.id_tipo',
                        visible: false,
                        searchable: true
                    },
                    {
                        data: 'tipo.nom_tipo'
                    },
                    {
                        data: 'marca.id_marca',
                        visible: false,
                        searchable: true
                    },
                    {
                        data: 'marca.nom_marca',
                    },
                    {
                        data: 'fecha_alta',
                        render: data => data || 's.f.'
                    },
                    {
                        data: 'garantia',
                        visible: false,
                        searchable: true
                    },
                    {
                        data: 'garantia',
                        render: function(data, type, row) {
                            if (data !== 0) {
                                return `<span class="badge bg-success">Vigente</span>`
                            }
                            return `<span class="badge bg-danger">Expirada</span>`
                        }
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
                        data: "id_bien",
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            bienesMap[data] = row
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
                        title: 'Reporte de Bienes',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 7, 9, 10, 12, 13]
                        },
                    },
                    {
                        extend: 'pdfHtml5',
                        title: 'Reporte de Bienes',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 7, 9, 10, 12, 13]
                        },
                        customize: function(doc) {
                            doc.defaultStyle.fontSize = 8;
                            doc.styles.tableHeader.fontSize = 9;
                            doc.pageMargins = [20, 40, 20, 40];
                        }
                    },
                    {
                        extend: 'print',
                        title: 'Reporte de Bienes',
                        orientation: 'landscape',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 7, 9, 10, 12, 13]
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

            $('#reload').on('click', function() {
                bienesMap = {}
                tabla.ajax.reload()
            })

            inicializarSelect2($('#filtroTipo, #filtroMarca, #filtroModelo, #filtroGarantia'))
            inicializarSelect2($('#info-patrimonio select'), '#modalRegistrarBien')
            cargarTipos($('#filtroTipo'))
            cargarMarcas($('#filtroMarca'))

            tabla.on('xhr.dt', function(e, settings, json) {
                let modelos = json.data.map(item => item.modelo)
                cargarModelos($('#filtroModelo'), modelos)
            })

            $('#reg-bien').on('click', function() {
                $('#loader-admin').show()
                Promise.all([
                    cargarMarcas($('#select-marca-pat')),
                    cargarEntes([$('#user-actual'), $('#select-usuario-pat')]),
                    cargarDependencias([$('#depend-actual'), $('#select-depend-pat')]),
                    cargarCategorias($('#cat-pat'))
                ]).then(() => {
                    $('#tipo-pat').prop('disabled', true)
                    $('#loader-admin').hide()
                    $('#modalRegistrarBien').modal('show')
                }).catch((error) => {
                    $('#loader-admin').hide()
                    errorServidor()
                })
            })

            $('#btn-buscar-patrimonio').on('click', function() {
                let codigo = $('#codigo-pat').val().trim()
                if (codigo === '' || codigo.length != 12 || !/^\d+$/.test(codigo)) {
                    toastr.error('El código patrimonial no es válido')
                    return
                }
                buscarEnPatrimonio(codigo)
            })

            $('#btnFiltrar').on('click', function() {
                let tipo = $('#filtroTipo').val() || ''
                let marca = $('#filtroMarca').val() || ''
                let modelo = $('#filtroModelo').val() || ''
                let garantia = $('#filtroGarantia').val() || ''

                tabla
                    .column(6).search(tipo, true, false)
                    .column(8).search(marca, true, false)
                    .column(4).search(modelo, true, false)
                    .column(11).search(garantia, true, false)
                    .draw()
            })

            function buscarEnPatrimonio(codigo) {
                $.ajax({
                    url: `/admin/patrimonio/${codigo}`,
                    method: 'GET',
                    success: function(response) {
                        $('#loader-admin').hide()
                        if (response.success) {
                            let data = response.data
                            limpiarForm()
                            cargarFormPatrimonio(data)
                            return
                        } else {
                            toastr.error(response.message)
                        }
                    },
                    error: function(xhr) {
                        $('#loader-admin').hide()
                        toastr.error('Error de conexión con el servidor')
                    }
                })
            }

            function cargarFormPatrimonio(data) {
                $('#cod-pat').text(data.codigo_patrimonial)
                $('input[name="cod-pat"]').val(data.codigo_patrimonial)
                $('#barras-pat').text(data.codigo_barra)
                $('input[name="cod-barras"]').val(data.codigo_barra)
                renderTooltip($('#desc-pat'), data.descripcion)
                $('input[name="descripcion"]').val(data.descripcion)
                $('#modelo-pat').text(data.modelo)
                $('input[name="modelo"]').val(data.modelo)
                $('#serie-pat').text(data.nro_serie)
                $('input[name="numserie"]').val(data.nro_serie)
                $('#marca-pat').text(data.marca)
                $('#depend-pat').text(data.nombre_depend)
                $('#ubicacion-pat').text(data.ubicac_fisica)
                $('input[name="ubicfisica"]').val(data.ubicac_fisica)
                $('#usuario-pat').text(data.usuario)
                $('#fecha-pat').text(data.fecha_alta)
                $('input[name="fechaalta"]').val(data.fecha_alta)
            }

            function renderTooltip($span, valor) {
                $span.text(valor);

                let tooltip = bootstrap.Tooltip.getInstance($span[0]);
                if (tooltip) {
                    tooltip.setContent({
                        '.tooltip-inner': valor
                    });
                } else {
                    $span.attr('title', valor);
                    new bootstrap.Tooltip($span[0]);
                }
            }

            function inicializarSelect2($select, modal = null) {
                const options = {
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: '--Seleccionar--',
                    allowClear: true
                }

                if (modal) {
                    options.dropdownParent = $(`${modal} .modal-content`)
                }

                $select.each(function() {
                    if ($(this).hasClass("select2-hidden-accessible")) {
                        $(this).select2('destroy');
                    }
                    $(this).select2(options);
                })
            }

            //Cargar marcas
            function cargarMarcas($select) {
                return $.get('/admin/marcas/index')
                    .then(response => {
                        $select.empty().append('<option></option>')
                        response.data.forEach(data => {
                            $select.append(
                                `<option value="${data.id_marca}">${data.nom_marca}</option>`)
                        })
                    })
            }

            //Cargar tipos
            function cargarTipos($select) {
                return $.get('/admin/tipos/filtrados')
                    .then(response => {
                        $select.empty().append('<option></option>')
                        response.data.forEach(data => {
                            $select.append(
                                `<option value="${data.id_tipo}">${data.nom_tipo}</option>`)
                        })
                    })
            }

            //Cargar modelos
            function cargarModelos($select, modelos) {
                let modelosUnicos = [...new Set(modelos)].sort()
                $select.empty().append('<option></option>')
                modelosUnicos.forEach(modelo => {
                    $select.append(
                        `<option value="${modelo}">${modelo}</option>`
                    )
                })
            }

            $('#bienesTable').on('click', '.btn-editar', function() {
                $('#loader-admin').show()
                limpiarForm()
                let id = $(this).data('id')
                let fila = bienMap[id]

            })

            // Evento para ELIMINAR
            $('#bienesTable').on('click', '.btn-eliminar', function() {
                let id = $(this).data('id')
            })

            //REPORTES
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
                $('#formRegistrarBien').find('select, textarea, input').val('').trigger('change')
            }
        })
    </script>
@endpush
