@extends('layouts.app')

@section('title', 'Gestión de mantenimientos')

@section('content')
    <div style="margin: 6rem 0rem 3rem;">
        <h2 class="mb-4 fw-bolder">Gestión de Mantenimiento de Equipos</h2>
        <!-- Buscador -->
        <div class="row">
            <div class="col-md-8 mb-2">
                <input type="text" class="form-control" placeholder="Escanea o ingresa el código patrimonial"
                    id="buscar-input">
            </div>
            <div class="col-md-4 mb-4">
                <button class="btn btn-primary w-100" id="btn-buscar"><i class="bi bi-search"></i></button>
            </div>
        </div>
        <!-- Alerta bien no encontrado-->
        <div class="alert alert-warning" id="registrarBien">
            <div class="d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                    El equipo no se encuentra registrado.
                </span>
                <button class="btn btn-success" id=btnRegBien>Registrar equipo</button>
            </div>
        </div>
        <input type="hidden" value="" id="id_bien">
        <input type="hidden" value="" id="cod-patrimonial">
        <!--Información del equipo-->
        <div id="detallesEquipo">
            <!-- Botones -->
            <div class="mb-3">
                <btn class="btn btn-primary mb-2" id="btn-reg-mant">
                    <i class="fa-solid fa-circle-plus"></i>
                    Registrar Mantenimiento
                </btn>
                <div class="btn-group mb-2">
                    <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false"><i class="fa-solid fa-clock-rotate-left"></i>
                        Historial
                    </button>
                    <ul class="dropdown-menu">
                        <li><button class="dropdown-item" id="btnHistorialMant">Mantenimientos</a></button>
                        <li><button class="dropdown-item" id="btnHistorialComp">Componentes</a></button>
                        <li><button class="dropdown-item" id="btnHistorialSoft">Software</a></button>
                        <li><button class="dropdown-item" id="btnHistorialEntes">Usuarios</a></button>
                    </ul>
                </div>
            </div>

            <!-- Detalle del bien -->
            <div class="row align-items-stretch">
                <div class="col-12 col-xl-8 mb-3" id="detalle-bien">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            Detalles del bien
                            <button class="icon-btn d-block" id="btn-image">
                                <i class="fa-solid fa-image"></i>
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <span class="detail-label">Código patrimonial</span>
                                    <span class="detail-value" id="codigo-patrimonial"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Código de inventario</span>
                                    <span class="detail-value" id="codigo-inventario"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Descripción</span>
                                    <span class="detail-value detail-tooltip" id="descripcion" data-bs-toggle="tooltip"
                                        data-bs-placement="top"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Categoría</span>
                                    <span class="detail-value" id="categoria"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Tipo</span>
                                    <span class="detail-value" id="tipo"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Marca</span>
                                    <span class="detail-value" id="marca"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Modelo</span>
                                    <span class="detail-value" id="modelo"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Número de serie</span>
                                    <span class="detail-value" id="num-serie"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Estado</span>
                                    <span class="badge" id="estado"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Fecha de registro</span>
                                    <span class="detail-value" id="fecha_ingreso"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Garantía</span>
                                    <span class="badge" id="garantia"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Fecha de alta</span>
                                    <span class="detail-value" id="fecha_alta"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 mb-3 d-none" id="detail-image">
                    <div class="card" style="height: -webkit-fill-available;">
                        <div class="card-body align-content-center">
                            <div class="detail-image p-4">
                                <img class="w-100" src="#" name="image-bien" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Vinculos-->
                <div class="col-12 col-lg-7 mb-3">
                    <div class="card h-100">
                        <div class="card-header">
                            Detalle de vínculos
                        </div>
                        <div class="card-body" id="detail-vinculos">
                            <div class="detail-patrimonio mb-3">
                                <div class="border-bottom mb-3">
                                    <p class="mb-0">Vínculos patrimonio</p>
                                </div>
                                <div class="detail-grid">
                                    <div class="detail-item">
                                        <span class="detail-label">Dependencia</span>
                                        <span class="detail-value" id="detail-dep"></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Ubicación</span>
                                        <span class="detail-value" id="detail-ubi"></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Usuario</span>
                                        <span class="detail-value" id="detail-user"></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Tipo de vínculo</span>
                                        <span class="detail-value" id="detail-vinculo"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="detail-actual mb-3">
                                <div class="border-bottom mb-3">
                                    <p class="mb-0">Vínculos actuales</p>
                                </div>
                                <div class="detail-grid">
                                    <div class="detail-item">
                                        <span class="detail-label">Dependencia</span>
                                        <span class="detail-value" id="detail-depactual"></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Ubicación</span>
                                        <span class="detail-value" id="detail-ubiactual"></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Usuario</span>
                                        <span class="detail-value" id="detail-useractual"></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Tipo de vínculo</span>
                                        <span class="detail-value" id="detail-vinculoactual"></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Observaciones</span>
                                        <span class="detail-value" id="detail-observ"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Software --}}
                <div class="col-12 col-lg-5 mb-3">
                    <div class="card" style="height: -webkit-fill-available;">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                Softwares Instalado
                                <div>
                                    <button class="icon-btn" id="btn-registrar-soft">
                                        <i class="fa-solid fa-floppy-disk"></i>
                                    </button>
                                    <button class="icon-btn" id="editar-software"><i
                                            class="fa-solid fa-pen-to-square"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="detail-label" for="so">Sistema Operativo:</label>
                                <select class="form-select select-soft" id="so">
                                    {{-- dinamico --}}
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="detail-label" for="ofimatica">Paquete de Ofimática:</label>
                                <select class="form-select select-soft" id="ofimatica">
                                    {{-- dinamico --}}
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="detail-label" for="antivirus">Antivirus:</label>
                                <select class="form-select select-soft" id="antivirus">
                                    {{-- dinamico --}}
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="detail-label" for="otros">Otros Programas:</label>
                                <textarea class="form-control" rows="4" id="otros" placeholder="Programas adicionales instalados."
                                    disabled></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Componentes instalados v2-->
            <div class="card mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        Componentes Instalados
                        <div>
                            <button class="icon-btn" id="btn-reload"><i class="fa-solid fa-rotate-right"></i></button>
                            <button class="icon-btn" id="btn-reg-comp"><i class="fa-solid fa-circle-plus"></i></button>

                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table id="componentesTable" class="table table-striped nowrap w-100">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Marca</th>
                                <th>Capacidad/Velocidad</th>
                                <th>Modelo</th>
                                <th>Nº Serie</th>
                                <th>Otra características</th>
                                <th>Detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Dinámico -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalComp" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" style="max-width: 90%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Registrar componentes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div style="overflow-x: auto;">
                        <table class="table table-bordered table-hover mb-1" id="componentes-table"
                            style="min-width: 1200px;">
                            <thead class="table-dark">
                                <tr>
                                    <th>Tipo</th>
                                    <th>Marca</th>
                                    <th>Capacidad/&#8203;Velocidad</th>
                                    <th>Modelo</th>
                                    <th>Nº Serie</th>
                                    <th>Otra características</th>
                                    <th>Borrar</th>
                                </tr>
                            </thead>
                            <tbody id="componentes-body">
                                <tr>
                                    <td class="text-center" colspan="7">No hay componentes por registrar.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button class="btn btn-outline-primary" id="btn-agregar-comp">
                        <i class="fa-solid fa-circle-plus"></i>
                        Agregar
                    </button>
                    <button class="btn btn-primary" id="btn-registrar-comp"><i class="fa-solid fa-floppy-disk"></i>
                        Guardar</button>
                </div>
            </div>
        </div>
    </div>
    {{-- <!-- Modal Detalle de Entes-Bien -->
        <div class="modal fade" id="modalDetalleBien" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Información General</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="detail-content mb-3">
                            <div class="border-bottom mb-3">
                                <p class="mb-0 fw-bold">Datos de Patrimonio</p>
                            </div>
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <span class="detail-label">Dependencia</span>
                                    <span class="detail-value" id="detail-dep"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Ubicación</span>
                                    <span class="detail-value" id="detail-ubi"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Usuario</span>
                                    <span class="detail-value" id="detail-user"></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Tipo de vínculo</span>
                                    <span class="detail-value" id="detail-vinculo"></span>
                                </div>
                            </div>
                        </div>
                        <div class="editable-content">
                            <div class="border-bottom mb-2">
                                <p class="mb-0 fw-bold">Datos Actuales</p>
                            </div>
                            <div class="mb-2">
                                <label class="detail-label" for="detail-depactual">Dependencia Actual:(*)</label>
                                <select id="detail-depactual">
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="detail-label" for="detail-ubiactual">Ubicación Actual:(*)</label>
                                <input type="text" class="form-control" id="detail-ubiactual"
                                    placeholder="Ingrese la ubicación actual">
                            </div>
                            <div class="mb-2">
                                <label class="detail-label" for="detail-useractual">Usuario Actual:(*)</label>
                                <select type="text" class="form-select" id="detail-useractual">
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="detail-label">Tipo de vínculo:(*)</label>
                                <div class="btn-group w-100" role="group" aria-label="Basic radio toggle button group">
                                    <input type="radio" class="btn-check" value="Asignación" name="vinculo"
                                        id="detail-asignacion">
                                    <label class="btn btn-outline-primary" for="detail-asignacion">Asignación</label>
                                    <input type="radio" class="btn-check" value="Préstamo" name="vinculo"
                                        id="detail-prestamo">
                                    <label class="btn btn-outline-primary" for="detail-prestamo">Préstamo</label>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="detail-label" for="detail-observ">Observaciones:</label>
                                <textarea class="form-control" id="detail-observ" rows="3"
                                    placeholder="Observaciones respecto al vínculo del bien y el usuario"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button class="btn btn-primary" id="btn-actualizar-ente">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Guardar
                        </button>
                    </div>
                </div>
            </div>
        </div> --}}

    {{-- Modal Imagen Bien --}}
    <div class="modal fade" id="modalImageBien" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Fotografía del bien</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="card">
                        <div class="card-body align-content-center">
                            <div class="detail-image p-4">
                                <img class="w-100" src="#" name="image-bien" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
                                aria-label="" aria-describedby="" id="codigo-pat">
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

    <!-- Modal Editar Componente -->
    <div class="modal fade" id="modalEditComp" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalle de Componente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-id" />
                    <div class="mb-2">
                        <label class="form-label" for="edit-tipo">Tipo:</label>
                        <select class="form-select edit-comp-select" id="edit-tipo">
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="edit-marca">Marca:</label>
                        <select class="form-select edit-comp-select" id="edit-marca">
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="edit-capacidad">Modelo:</label>
                        <input class="form-control" type="text" placeholder="Ingrese el modelo"
                            id="edit-capacidad" />
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="edit-modelo">Modelo:</label>
                        <input class="form-control" type="text" placeholder="Ingrese el modelo" id="edit-modelo" />
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="edit-serie">Número de serie:</label>
                        <input class="form-control" type="text" placeholder="Ingrese el número de serie"
                            id="edit-serie" />
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="edit-otros">Otras características:</label>
                        <textarea class="form-control" placeholder="Ingrese un comentario" id="edit-otros" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btn-editar-comp"><i
                            class="fa-solid fa-floppy-disk"></i> Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal historial de mantenimientos -->
    <div class="modal fade" id="modalHistorialMant" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 90%">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Historial de mantenimientos</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table id="historialMantTable" class="table table-striped nowrap w-100">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Técnico</th>
                                <th>Recepcionado</th>
                                <th>Atendido</th>
                                <th>Descripción</th>
                                <th>Observaciones</th>
                                <th>Documento</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="offcanvas offcanvas-end w-75" tabindex="-1" id="offcanvas-doc">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Previsualización</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <iframe id="preview-doc" src="" width="100%" height="99%"></iframe>
            </div>
        </div>
    </div>

    <!-- Modal historial de componentes -->
    <div class="modal fade" id="modalHistorialComp" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 90%">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Historial de componentes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table id="historialCompTable" class="table table-striped nowrap w-100">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                                <th>Serie</th>
                                <th>Estado</th>
                                <th>Fecha Instalación</th>
                                <th>Fecha Retiro</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal historial de software -->
    <div class="modal fade" id="modalHistorialSoft" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 90%">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Historial de software</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table id="historialSoftTable" class="table table-striped nowrap w-100">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Nombre</th>
                                <th>Fabricante</th>
                                <th>Fecha Instalación</th>
                                <th>Fecha Retiro</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal historial de entes --}}
    <div class="modal fade" id="modalHistorialEntes" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 90%">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Historial de usuarios</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table id="historialEntesTable" class="table table-striped nowrap w-100">
                        <thead>
                            <tr>
                                <th>Responsable</th>
                                <th>Código</th>
                                <th>Vínculo</th>
                                <th>Origen</th>
                                <th>Fecha inicio</th>
                                <th>Fecha fin</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal registrar mantenimiento -->
    <div class="modal fade" id="modalRegistrarMant" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" id="modalMant">
            <div class="modal-content position-relative">
                <div class="modal-header">
                    <h5 class="modal-title">Registrar mantenimiento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div id="seccion-mant">
                            <form enctype="multipart/form-data" id="formRegistrarMant">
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
                                        <label class="form-label" for="ingreso-mant">Fecha de internamiento</label>
                                        <input class="form-control" type="date" id="ingreso-mant"
                                            name="ingreso-mant" />
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label" for="salida-mant">Fecha de alta</label>
                                        <input class="form-control" type="date" id="salida-mant"
                                            name="salida-mant" />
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
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="check-mant" name="check_mant">
                                    <label class="form-check-label" for="check-mant">¿Instalación o reemplazo de
                                        componentes?</label>
                                </div>
                            </form>
                        </div>
                        <div id="seccion-comp" style="position: relative;">
                            <div class="" id="loader-mant">
                                <div class="spinner-border" role="status">
                                    <span class="sr-only"></span>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="mant-tipo" id="instalacion"
                                        value="instalacion">
                                    <label class="form-check-label" for="instalacion">Instalación</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="mant-tipo" id="reemplazo"
                                        value="reemplazo">
                                    <label class="form-check-label" for="reemplazo">Reemplazo</label>
                                </div>
                            </div>
                            <div id="cont-dinamico">
                                <div id="instalacion-cont">
                                    <p class="form-label">Componente instalado:</p>
                                </div>
                                <div id="reemplazo-cont">
                                    <div class="d-flex">
                                        <div class="mb-2 pe-2" style="width: 60%">
                                            <label class="form-label" for="comp-reemplazado">Componente
                                                extraído:</label>
                                            <select id="comp-reemplazado">
                                                <!--dinamico-->
                                            </select>
                                        </div>
                                        <div class="mb-2" style="width: 40%">
                                            <label class="form-label" for="select-estado">Estado:</label>
                                            <select class ="form-select" id="select-estado">
                                                <option value="" disabled selected>--Seleccionar--
                                                </option>
                                                <option value="Operativo">Operativo</option>
                                                <option value="Obsoleto">Obsoleto</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="form-label">Componente de reemplazo:</p>
                                    </div>
                                </div>
                                <div>
                                    <nav>
                                        <div class="nav nav-tabs mb-2" role="tablist">
                                            <button class="nav-link active" id="nuevo-tab" data-bs-toggle="tab"
                                                data-bs-target="#nuevo" type="button" role="tab"
                                                aria-controls="nuevo" aria-selected="true">Nuevo</button>
                                            <button class="nav-link" id="existente-tab" data-bs-toggle="tab"
                                                data-bs-target="#existente" type="button" role="tab"
                                                aria-controls="existente" aria-selected="false">Existente</button>
                                        </div>
                                    </nav>
                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="nuevo" role="tabpanel"
                                            aria-labelledby="nuevo-tab">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="mb-2">
                                                        <label class="form-label" for="select-tipo">Tipo:</label>
                                                        <select class ="form-select" id="select-tipo">
                                                            <!--dinamico-->
                                                        </select>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label"
                                                            for="input-capacidad">Capacidad/Velocidad:</label>
                                                        <input class ="form-control" id="input-capacidad"
                                                            placeholder="Capacidad / Velocidad" />
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="mb-2">
                                                        <label class="form-label" for="select-marca">Marca:</label>
                                                        <select class ="form-select" id="select-marca">
                                                            <!--dinamico-->
                                                        </select>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label" for="input-modelo">Modelo:</label>
                                                        <input class ="form-control" id="input-modelo"
                                                            placeholder="Modelo" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label" for="input-serie">Nº de serie(*)</label>
                                                <input class ="form-control" id="input-serie"
                                                    placeholder="Nº de serie" />
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label" for="otros-nuevo">Otras
                                                    características(*)</label>
                                                <textarea class="form-control" placeholder="Ingresar características adicionales" id="otros-nuevo" rows="2"></textarea>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label" for="obser-nuevo">Observaciones:</label>
                                                <textarea class="form-control" placeholder="Ingresar observaciones" id="obser-nuevo" rows="2"></textarea>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="existente" role="tabpanel"
                                            aria-labelledby="existente-tab">
                                            <div class="mb-2">
                                                <label class="form-label" for="select-disponibles">Componentes
                                                    disponibles:</label>
                                                <select class ="form-select" id="select-disponibles">
                                                    <!--dinamico-->
                                                </select>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label" for="obser-exist">Observaciones:</label>
                                                <textarea class="form-control" placeholder="Ingresar observaciones" id="obser-exist" rows="2"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- Boton guardar cambios --}}
                                <div class="d-flex justify-content-end">
                                    <button class="btn btn-primary" id="btn-guardar-componentes">
                                        <i class="bi bi-plus-circle"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-secondary" type="button" id="ver-componentes"><i
                            class="fa-solid fa-circle-info"></i>
                        Ver detalle</button>
                    <button type="submit" class="btn btn-primary" form="formRegistrarMant">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Guardar</button>
                </div>
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasComp"
                    aria-labelledby="offcanvasCompLabel">
                    <div class="offcanvas-header pb-0">
                        <h5 id="offcanvasCompLabel" class="fw-bold">Resumen de mantenimiento</h5>
                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                            aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body pt-0">
                        <div class="border-bottom mb-2">
                            <p class="mb-0 fw-bold">Instalación</p>
                        </div>
                        <div id="componentes-instalados">
                            <p>Sin componentes instalados</p>
                            <div id="comp-nuevos-inst">
                                {{-- Dinamico --}}
                            </div>
                            <div id="comp-existentes-inst">
                                {{-- Dinamico --}}
                            </div>
                        </div>
                        <div class="border-bottom mb-2">
                            <p class="mb-0 fw-bold">Reemplazo</p>
                        </div>
                        <div id="componentes-reemplazados">
                            {{-- Dinamico --}}
                            <p>Sin componentes reemplazados</p>
                            <div id="comp-nuevos-reem">
                                {{-- Dinamico --}}
                            </div>
                            <div id="comp-existentes-reem">
                                {{-- Dinamico --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>


@endsection

@push('scripts')
    <script>
        $(function() {



            function buscar($input, $button) {
                $input.on('keypress', function(e) {
                    if (e.which === 13) {
                        $button.click()
                    }
                })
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

            //Cargar Entes
            function cargarEntes(controles) {
                return $.get('/user/entes')
                    .then(response => {
                        $.each(controles, function(index, $select) {
                            $select.empty().append('<option></option>')
                            response.forEach(data => {
                                let nombreCompleto = [
                                    data.entpaterno?.trim(),
                                    data.entmaterno?.trim(),
                                    data.entnombres?.trim()
                                ].filter(Boolean).join(' ')
                                $select.append(
                                    `<option value="${data.entcodigo}" data-uejcodigo="${data.uejcodigo}">${nombreCompleto}</option>`
                                )
                            })
                        })
                    })
            }

            //Cargar marcas
            function cargarMarcas($select) {
                return $.get('/user/marcas')
                    .then(response => {
                        $select.empty().append('<option></option>')
                        response.data.forEach(data => {
                            $select.append(
                                `<option value="${data.id_marca}">${data.nom_marca}</option>`)
                        })
                    })
            }

            //Cargar dependencias
            function cargarDependencias(controles) {
                return $.get('/user/dependencias')
                    .then(response => {
                        $.each(controles, function(index, $select) {
                            $select.empty().append('<option></option>')
                            response.forEach(data => {
                                $select.append(
                                    `<option value="${data.depcodigo}" data-uejcodigo="${data.uejcodigo}">${data.depdesc}</option>`
                                )
                            })
                        })
                    })
            }

            //Cargar categorias
            function cargarCategorias($select) {
                return $.get('/user/categorias/getCategoriasSinComponentes')
                    .then(response => {
                        $select.empty().append('<option></option>')
                        response.forEach(data => {
                            $select.append(`<option value="${data.id_cat}">${data.nom_cat}</option>`)
                        })
                    })
            }

            //Cargar tipos
            $('#cat-pat').on('change', function() {
                let $selectTipo = $('#tipo-pat')
                let id_cat = $(this).val()
                $selectTipo.prop('disabled', true)
                if (!id_cat) {
                    $selectTipo.empty().append(
                        '<option value="" selected disabled>--Seleccionar--</option>')
                    return
                }
                $.get(`/user/tipos/${id_cat}`)
                    .then(response => {
                        $selectTipo.empty().append('<option></option>')
                        response.data.forEach(data => {
                            $selectTipo.append(
                                `<option value="${data.id_tipo}">${data.nom_tipo}</option>`)
                        })
                        $selectTipo.prop('disabled', false)
                    })
                    .catch(() => {
                        toastr.error('Error de conexión con el servidor')
                    })
            })

            //Habilitar edición en form de software
            function habilitarFormSoftware(deshabilitado) {
                deshabilitado ? $('#btn-registrar-soft').show() : $('#btn-registrar-soft').hide()
                $('#so').prop('disabled', !deshabilitado)
                $('#ofimatica').prop('disabled', !deshabilitado)
                $('#antivirus').prop('disabled', !deshabilitado)
                $('#otros').prop('disabled', !deshabilitado)
                $('#btn-registrar-soft').prop('disabled', !deshabilitado)
            }

            let softwareInstalados = []
            let otrosSoftwares
            //seleccionar selects de sotware
            function seleccionarSoftwareBien(software, tipos) {
                software.forEach(soft => {
                    const tipo = soft.tipo.nom_tipo
                    const selector = tipos[tipo]
                    if (selector) {
                        $(selector).val(soft.id_soft).trigger('change')
                    }
                })
                softwareInstalados = $('.select-soft').map(function() {
                    return $(this).val() || null
                }).get()
                otrosSoftwares = $("#otros").val()
            }

            //------------------------------------------------------
            // BIENES
            //------------------------------------------------------

            //Ocultar detalle del bien
            $('#detallesEquipo').hide()

            //Ocultar alert bien no encontrado 
            $('#registrarBien').hide()

            //Buscar con boton enter
            buscar($('#buscar-input'), $('#btn-buscar'))
            buscar($('#codigo-pat'), $('#btn-buscar-patrimonio'))

            //Busca el bien ingresado
            $('#btn-buscar').on('click', function() {
                $('#detallesEquipo').hide()
                $('#registrarBien').hide()
                let id_bien = $('#buscar-input').val().trim()
                if (id_bien === '' || id_bien.length != 12 || !/^\d+$/.test(id_bien)) {
                    toastr.warning('Introduzca un código patrimonial válido')
                    return
                }
                $.get(`/user/bienes/find/${id_bien}`, function(response) {
                    if (response.status == 'success') {
                        console.log(response.bien)
                        cargarDetallesBien(response.bien)
                    } else {
                        $('#registrarBien').fadeIn()
                    }
                }).fail(function() {
                    toastr.warning('Ingrese un código válido.')
                })
            })

            //Carga detalles del bien buscado
            function cargarDetallesBien(bien) {
                $('#detalle-bien .detail-value').text('')
                $('#id_bien').val(bien.id_bien)
                $('#cod-patrimonial').val(bien.codigo_pat)
                $('#codigo-patrimonial').text(bien.codigo_pat)
                $('#codigo-inventario').text(bien.cod_barras)
                renderTooltip($('#descripcion'), bien.descripcion)
                $('#categoria').text(bien.tipo.categoria.nom_cat)
                $('#tipo').text(bien.tipo.nom_tipo)
                $('#marca').text(bien.marca.nom_marca)
                $('#modelo').text(bien.modelo)
                $('#num-serie').text(bien.num_serie)
                $('#estado').text(bien.estado.nom_estado)
                $('#fecha_alta').text(bien.fecha_alta || 'Sin fecha de alta')
                $('#fecha_ingreso').text(bien.fecha_ingreso || 'Sin fecha de registro')
                switch (bien.estado.nom_estado) {
                    case "Operativo":
                        $('#estado').addClass("bg-success")
                        break
                    case "En mantenimiento":
                        $('#estado').addClass("bg-warning")
                        break
                    default:
                        $('#estado').addClass("bg-danger")
                }
                if (bien.garantia == 0) {
                    $('#garantia').addClass("bg-danger")
                    $('#garantia').text('Caducada')
                } else {
                    $('#garantia').addClass("bg-success")
                    $('#garantia').text('Vigente')
                }
                $('img[name="image-bien"]').attr('src', bien.img_route ? `/storage/${bien.img_route}` :
                    '/images/no-image.jpg')
                cargarVinculos(bien.entes, bien.dependencias)
                limpiarSoftware()
                $('#otros').val(bien.otros_software)
                seleccionarSoftwareBien(bien.software, selectoresSoftware)
                cargarComponentes(bien.id_bien)
                $('#detallesEquipo').fadeIn()
            }

            function cargarVinculos(entes, dependencias) {
                $.each(entes, function(index, data) {
                    if (data.pivot.origen == "Oficial") {
                        $('#detail-user').text(
                            `${data.entpaterno} ${data.entmaterno} ${data.entnombres}`
                        )
                        $('#detail-vinculo').text(data.pivot.vinculo)
                    }
                    if (data.pivot.origen == "Actual") {
                        $('#detail-useractual').text(
                            `${data.entpaterno} ${data.entmaterno} ${data.entnombres}`
                        )
                        $('#detail-vinculoactual').text(data.pivot.vinculo)
                        $('#detail-observ').text(data.pivot.observaciones)
                    }
                })
                $.each(dependencias, function(index, data) {
                    if (data.pivot.origen == "Oficial") {
                        $('#detail-dep').text(data.depdesc)
                        $('#detail-ubi').text(data.pivot.ubic_fisica)
                    }
                    if (data.pivot.origen == "Actual") {
                        $('#detail-depactual').text(data.depdesc)
                        $('#detail-ubiactual').text(data.pivot.ubic_fisica)

                    }
                })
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

            $('#btn-image').on('click', function() {
                $('#modalImageBien').modal('show')
            })

            $('modalImageBien').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

            inicializarSelect2($('#info-patrimonio select'), '#modalRegistrarBien')

            //Abrir formulario de consulta a patrimonio
            $('#btnRegBien').on('click', function() {
                let codigo_pat = $('#buscar-input').val().trim()
                if (codigo_pat === '' || codigo_pat.length != 12 || !/^\d+$/.test(codigo_pat)) {
                    toastr.error('El código patrimonial no es válido')
                    return
                }
                mostrarLoader(true)
                $('#codigo-pat').val(codigo_pat)
                buscarEnPatrimonio(codigo_pat).then((resultado) => {
                    if (!resultado.ok) {
                        mostrarLoader(false)
                        return
                    }
                    Promise.all([
                        cargarMarcas($('#select-marca-pat')),
                        cargarEntes([$('#user-actual'), $('#select-usuario-pat')]),
                        cargarDependencias([$('#depend-actual'), $('#select-depend-pat')]),
                        cargarCategorias($('#cat-pat'))
                    ]).then(() => {
                        $('#tipo-pat').prop('disabled', true)
                        mostrarLoader(false)
                        $('#modalRegistrarBien').modal('show')
                    }).catch((error) => {
                        mostrarLoader(false)
                        errorServidor()
                    })
                })
            })

            $('#modalRegistrarBien').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

            //Buscar bien en patrimonio
            $('#btn-buscar-patrimonio').on('click', function() {
                let codigo_pat = $('#codigo-pat').val().trim()
                if (codigo_pat === '') {
                    toastr.warning('Por favor, ingrese un código patrimonial.')
                    return
                }
                buscarEnPatrimonio(codigo_pat)
            })

            function buscarEnPatrimonio(codigo_pat) {
                return $.get(`/user/patrimonio/find/${codigo_pat}`)
                    .then(function(response) {
                        if (response.success) {
                            let data = response.data
                            limpiarFormPatrimonio()
                            cargarFormPatrimonio(data)
                            return {
                                ok: true
                            }
                        } else {
                            toastr.error(response.message)
                            return {
                                ok: false
                            }
                        }
                    })
                    .catch(function() {
                        toastr.error('Error de conexión con el servidor')
                        return {
                            ok: false
                        }
                    })
            }

            //Cargar datos del bien en el formulario de patrimonio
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

            //Limpiar formulario de patrimonio
            function limpiarFormPatrimonio() {
                $('#info-patrimonio').find('select, textarea, input:not([type="radio"])').val('').trigger('change')
                $('input[name="vinculo"]').prop('checked', false)
                ultimoRadio = null
            }

            //Limpiar software
            function limpiarSoftware() {
                $('.select-soft').val('').trigger('change')
                $('#otros').val('')
                habilitarFormSoftware(false)
            }

            let ultimoRadio = null
            $('#info-patrimonio input[name="vinculo"]').on('click', function() {
                if (ultimoRadio === this) {
                    this.checked = false
                    ultimoRadio = null
                } else {
                    ultimoRadio = this
                }
            })

            $('#image-pat').on('change', function(event) {
                const file = this.files[0]
                if (!file) return
                let extensiones = ['jpeg', 'png', 'jpg']
                let fileName = file.name.toLowerCase()
                let fileExtension = fileName.split('.').pop()

                if (!extensiones.includes(fileExtension)) {
                    toastr.warning('Formato de imagen no válido')
                    $(this).val('')
                    return
                }

                let maxSize = 2 * 1024 * 1024 // 2MB
                if (file.size > maxSize) {
                    toastr.warning('El tamaño de la imagen excede el límite de 2MB')
                    $(this).val('')
                    return
                }
            })

            //registrar bien a partir de form patrimonio
            $('#formRegistrarBien').validate({
                rules: {
                    codigo_pat: {
                        required: true,
                        digits: true,
                        minlength: 12,
                        maxlength: 12
                    },
                    cod_barras: {
                        required: true
                    },
                    descripcion: {
                        required: true
                    },
                    marca: {
                        required: true
                    },
                    modelo: {
                        required: true
                    },
                    num_serie: {
                        required: true
                    },
                    categoria: {
                        required: true
                    },
                    tipo: {
                        required: true
                    },
                    garantia: {
                        required: true
                    },
                    entcodigo: {
                        required: true
                    },
                    depcodigo: {
                        required: true
                    },
                    ubicfisica: {
                        required: true
                    },
                    depactual: {
                        grupoCompleto: ["#depend-actual", "#ubic-actual", "#user-actual",
                            "input[name='vinculo']", "#observaciones"
                        ]
                    },
                    ubicactual: {
                        grupoCompleto: ["#depend-actual", "#ubic-actual", "#user-actual",
                            "input[name='vinculo']", "#observaciones"
                        ]
                    },
                    entactual: {
                        grupoCompleto: ["#depend-actual", "#ubic-actual", "#user-actual",
                            "input[name='vinculo']", "#observaciones"
                        ]
                    },
                    vinculo: {
                        grupoCompleto: ["#depend-actual", "#ubic-actual", "#user-actual",
                            "input[name='vinculo']", "#observaciones"
                        ]
                    },
                    observaciones: {
                        grupoCompleto: ["#depend-actual", "#ubic-actual", "#user-actual",
                            "input[name='vinculo']", "#observaciones"
                        ]
                    }
                },
                messages: {
                    codigo_pat: {
                        digits: "Solo se permiten números",
                        minlength: "El código patrimonial debe tener 12 dígitos",
                        maxlength: "El código patrimonial debe tener 12 dígitos"
                    },
                },
                errorPlacement: function(error, element) {
                    return false;
                },
                invalidHandler: function(event, validator) {
                    if (validator.errorList.length) {
                        let errorMessage = validator.errorList[0].message;
                        toastr.error(errorMessage);
                    }
                    let firstError = validator.errorList[0];
                    if (firstError.method === "grupoCompleto") {
                        let selectors = [
                            "#depend-actual",
                            "#ubic-actual",
                            "#user-actual",
                            "input[name='vinculo']",
                            "#observaciones"
                        ];
                        for (let sel of selectors) {
                            let $campo = $(sel);
                            if ($campo.is(":radio")) {
                                if ($(`input[name="${$campo.attr('name')}"]:checked`).length === 0) {
                                    $campo.first().focus();
                                    $campo.parent().addClass("custom-focus");
                                    break;
                                } else {
                                    $campo.parent().removeClass("custom-focus");
                                }
                            } else {
                                if (!$campo.val() || $campo.val().trim() === "") {
                                    $campo.focus();
                                    break;
                                }
                            }
                        }
                    } else {
                        firstError.element.focus();
                    }
                },
                submitHandler: function(form) {
                    let camposAsignacion = [
                        "#depend-actual",
                        "#ubic-actual",
                        "#user-actual",
                        "input[name='vinculo']:checked",
                        "#observaciones"
                    ]
                    let algunLleno = camposAsignacion.some(sel => {
                        if (sel.includes(":checked")) {
                            return $(sel).length > 0
                        }
                        return $(sel).val() && $(sel).val().trim() !== "";
                    })
                    let textoConfirmacion = algunLleno ?
                        "Se guardarán todos los datos" :
                        "No se registrarán datos de asignación actual";
                    Swal.fire({
                        title: "¿Confirmar registro?",
                        text: textoConfirmacion,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3b5998",
                        cancelButtonColor: "#d33",
                        cancelButtonText: "Cancelar",
                        confirmButtonText: "Sí, registrar"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            registrarBien()
                        }
                    })
                }
            })

            $.extend($.validator.messages, {
                required: "Debe completar los campos obligatorios"
            })

            $.validator.addMethod("grupoCompleto", function(value, element, selectors) {
                let filled = 0
                selectors.forEach(sel => {
                    if ($(sel).is(":radio")) {
                        if ($(`input[name="${$(sel).attr('name')}"]:checked`).length > 0) filled++
                    } else {
                        if ($(sel).val().trim() !== "") filled++
                    }
                })
                return filled === 0 || filled === selectors.length
            }, "Debe completar todos los campos de asignación actual")

            function registrarBien() {
                mostrarLoader(true)
                let formData = new FormData($('#formRegistrarBien')[0])
                formData.append('entuejcodigo', $('#select-usuario-pat option:selected').data('uejcodigo'))
                formData.append('depuejcodigo', $('#select-depend-pat option:selected').data('uejcodigo'))
                formData.append('entuejactual', $('#user-actual option:selected').data('uejcodigo'))
                formData.append('depuejactual', $('#depend-actual option:selected').data('uejcodigo'))
                $.ajax({
                    url: '/user/bienes/store',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('#csrf-token').attr('content')
                    },
                    success: function(response) {
                        mostrarLoader(false)
                        $('#modalRegistrarBien').modal('hide')
                        if (response.success) {
                            $('#registrarBien').hide()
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
                    error: function(xhr) {
                        mostrarLoader(false)
                        console.log(console.error('Error en la petición:', xhr.responseText))
                        toastr.error('Error de conexión con el servidor')
                    }
                })
            }

            /*
            ---------------------------------------
            ENTES
            ---------------------------------------
            */
            /*$('#btn-actualizar-ente').on('click', function() {
                let data = {
                    _token: $('#csrf-token').attr('content'),
                    id_bien: $('#id_bien').val().trim(),
                    depcodigo: $('#detail-depactual').val().trim(),
                    depuejcodigo: $('#detail-depactual option:selected').data('uejcodigo'),
                    ubic_fisica: $('#detail-ubiactual').val().trim(),
                    entcodigo: $('#detail-useractual').val().trim(),
                    entuejcodigo: $('#detail-useractual option:selected').data('uejcodigo'),
                    vinculo: $('input[name="vinculo"]:checked').val(),
                    observaciones: $('#detail-observ').val()
                }
                if (!validarVinculosBien(data)) {
                    return
                }
                Swal.fire({
                    title: "¿Confirmar registro?",
                    text: 'Los datos se almacenarán permanentemente.',
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3b5998",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Sí, registrar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        registrarEnteBien(data)
                    }
                })
            })

            function validarVinculosBien(data) {
                let incompleto
                $.each(data, function(index, value) {
                    if (index !== 'observaciones' && (value == null || value == '')) {
                        incompleto = true
                        return false;
                    }
                })
                if (incompleto) {
                    toastr.warning('Debe completar los campos obligatorios.')
                    return false;
                }
                if (data.entcodigo == usuarioActual && data.depcodigo == dependenciaActual && data.vinculo ==
                    vinculoActual) {
                    toastr.warning('No hay cambios en los vínculos.')
                    return false
                }
                return true
            }

            function registrarEnteBien(data) {
                mostrarLoader(true)
                $.ajax({
                    url: '/ente/store',
                    method: 'POST',
                    data: data,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#modalDetalleBien').modal('hide')
                            mostrarLoader(false)
                            registroExitoso()
                            return
                        }
                        mostrarLoader(false)
                        errorServidor()
                    },
                    error: function() {
                        mostrarLoader(false)
                        errorServidor()
                    }
                })
            }*/

            /*
            ---------------------------------------
            COMPONENTES
            ---------------------------------------
            */
            let componentesMap = {}
            let componentesTable = $('#componentesTable').DataTable({
                data: [],
                columns: [{
                        data: 'tipo.nom_tipo'
                    },
                    {
                        data: 'marca.nom_marca'
                    },
                    {
                        data: 'capacidad'
                    },
                    {
                        data: 'modelo'
                    },
                    {
                        data: 'num_serie'
                    },
                    {
                        data: 'otros'
                    },
                    {
                        data: "id_componente",
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            componentesMap[data] = row
                            return `
                                <button class="icon-btn btn-editar-comp" data-id="${data}">
                                    <i class="fa-solid fa-circle-info"></i>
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

            function cargarComponentes(id_bien) {
                componentesTable
                    .ajax.url(`/user/componentes/getInstalled/${id_bien}`)
                    .load(() => {
                        componentesTable.columns.adjust().responsive.recalc();
                    });
            }

            componentesTable.on('draw', function() {
                componentesTable.columns.adjust().responsive.recalc()
            })

            $('#btn-reload').on('click', function() {
                componentesMap = {}
                componentesTable.ajax.reload()
            })

            $('#btn-reg-comp').on('click', function() {
                if (contador == 0) {
                    $("#btn-registrar-comp").hide()
                }
                $('#modalComp').modal('show')
            })

            let contador = 0
            //Agregar nueva fila en tabla componentes
            $('#btn-agregar-comp').on('click', function() {
                if (contador == 0) {
                    $('#componentes-body').empty()
                }
                let $loader = $(loaderFilas(7))
                let $fila = $(nuevaFila())
                let $marca = $fila.find('select[name="marca"]')
                let $tipo = $fila.find('select[name="tipo"]')
                $('#componentes-body').append($loader)
                Promise.all([
                    cargarMarcas($marca),
                    cargarTiposComponentes($tipo)
                ]).then(() => {
                    inicializarSelect2($fila.find('select'), '#modalComp')
                    $loader.remove()
                    $('#componentes-body').append($fila)
                    $("#btn-registrar-comp").show()
                    contador++
                }).catch((error) => {
                    $loader.remove()
                    errorServidor()
                })
            })

            //Dibujar nueva fila de componente
            function nuevaFila() {
                return `<tr class="nueva-fila align-middle">
                    <td>
                        <select name="tipo" class="form-control select-tipo">
                        </select>
                    </td>
                    <td>
                        <select name="marca" class="form-control select-marca">
                        </select>
                    </td>
                    <td><input type="text" name="capacidad" class="form-control" placeholder="Capacidad/Velocidad"></td>
                    <td><input type="text" name="modelo" class="form-control" placeholder="Modelo"></td>
                    <td><input type="text" name="num_serie" class="form-control" placeholder="Nº de serie"></td>
                    <td><textarea class="form-control" name="otros" placeholder="Otras características"></textarea></td>
                    <td class="text-center">
                        <button type="button" class="icon-btn icon-btn-danger btn-quitar">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>`
            }

            //Eliminar nueva fila agregada en tabla componentes
            $('#componentes-body').on('click', '.btn-quitar', function() {
                $(this).closest('tr').remove()
                contador--
                if (contador == 0) {
                    $("#btn-registrar-comp").hide()
                    $('#componentes-body').append(
                        '<tr class="text-center"><td colspan="7">No hay componentes por registrar.</td></tr>'
                    )
                }
            })

            //Registrar componentes nuevos
            $('#btn-registrar-comp').on('click', function() {
                let id_bien = $('#id_bien').val()
                let codigo_patrimonial = $('#cod-patrimonial').val()
                let componentes = []
                $('.nueva-fila').each(function() {
                    let fila = $(this)
                    let componente = {
                        id_tipo: fila.find('[name="tipo"]').val(),
                        id_marca: fila.find('[name="marca"]').val(),
                        capacidad: fila.find('[name="capacidad"]').val(),
                        modelo: fila.find('[name="modelo"]').val(),
                        num_serie: fila.find('[name="num_serie"]').val(),
                        otros: fila.find('[name="otros"]').val() ||
                            'Sin datos registrados',
                        id_bien: id_bien,
                    }
                    if (componente.id_tipo && componente.id_marca &&
                        componente.capacidad && componente.modelo && componente.num_serie) {
                        componentes.push(componente)
                    }
                })
                if (componentes.length != contador) {
                    toastr.warning('Debe completar todos los campos.')
                    return
                }
                Swal.fire({
                    title: "¿Confirmar registro?",
                    text: 'Se registrarán los componentes',
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3b5998",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Sí, registrar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        registrarComponentes(componentes)
                    }
                })
            })

            function registrarComponentes(componentes) {
                mostrarLoader(true)
                $.ajax({
                    url: '/user/componentes/store-multiple',
                    method: 'POST',
                    data: {
                        _token: $('#csrf-token').attr('content'),
                        componentes: componentes
                    },
                    success: function(r) {
                        Promise.all([
                            componentesTable.ajax.reload()
                        ]).then(() => {
                            $('#modalComp').modal('hide')
                            mostrarLoader(false)
                            registroExitoso()
                        }).catch((error) => {
                            mostrarLoader(false)
                            Swal.fire({
                                icon: "warning",
                                title: "Advertencia",
                                text: "No se pudo refrescar la tabla de componentes. Se recomienda recargar la página.",
                                confirmButtonText: "OK",
                                confirmButtonColor: '#3b5998'
                            })
                        })
                    },
                    error: function(e) {
                        mostrarLoader(false)
                        errorServidor()
                    }
                })
            }

            function limpiarFormComponente() {
                $('#modalEditComp').find('select, textarea, input').val('').trigger('change')
            }

            //Muestra formulario editar componente
            componentesTable.on('click', '.btn-editar-comp', function() {
                mostrarLoader(true)
                limpiarFormComponente()
                let id = $(this).data('id')
                let fila = componentesMap[id]
                $('#edit-id').hide().val(fila.id_componente)
                $('#edit-capacidad').val(fila.capacidad)
                $('#edit-modelo').val(fila.modelo)
                $('#edit-serie').val(fila.num_serie)
                $('#edit-otros').val(fila.otros)
                Promise.all([
                    cargarMarcas($('#edit-marca')),
                    cargarTiposComponentes($('#edit-tipo'))
                ]).then(() => {
                    $('#edit-marca').val(fila.marca.id_marca).trigger('change')
                    $('#edit-tipo').val(fila.tipo.id_tipo).trigger('change')
                    $('#modalEditComp').modal('show')
                    mostrarLoader(false)
                }).catch((error) => {
                    mostrarLoader(false)
                    errorServidor()
                })
            })

            //Manejar evento cuando se cierra el modal de editar componente
            $('#modalEditComp').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

            //Actualizar componente
            $('#btn-editar-comp').on('click', function() {
                mostrarLoader(true)
                let data = {
                    _token: $('#csrf-token').attr('content'),
                    id_componente: $('#edit-id').val(),
                    id_tipo: $('#edit-tipo').val(),
                    id_marca: $('#edit-marca').val(),
                    capacidad: $('#edit-capacidad').val(),
                    modelo: $('#edit-modelo').val(),
                    num_serie: $('#edit-serie').val(),
                    otros: $('#edit-otros').val() || 'Sin datos registrados'
                }
                //realizar validaciones
                $.ajax({
                    url: '/user/componentes/update',
                    method: 'PUT',
                    data: data,
                    success(r) {
                        let codigo_patrimonial = $('#cod-patrimonial').val()
                        Promise.all([
                            componentesTable.ajax.reload()
                        ]).then(() => {
                            mostrarLoader(false)
                            registroExitoso()
                        }).catch((error) => {
                            mostrarLoader(false)
                            Swal.fire({
                                icon: "warning",
                                title: "Advertencia",
                                text: "No se pudo refrescar la tabla de componentes. Se recomienda recargar la página.",
                                confirmButtonText: "OK",
                                confirmButtonColor: '#3b5998'
                            })
                        })
                        $('#modalEditComp').modal('hide')
                    },
                    error(e) {
                        mostrarLoader(false)
                        errorRegistro()
                    }
                })
            })

            //--------------------------------
            //SOFTWARE
            //--------------------------------

            const selectoresSoftware = {
                'Sistema Operativo': '#so',
                'Ofimática': '#ofimatica',
                'Antivirus': '#antivirus'
            }

            //cargar data de software en los select
            Promise.all([
                cargarSoftware(selectoresSoftware)
            ]).then(() => {
                inicializarSelect2($(".select-soft"))
            }).catch((error) => {
                errorServidor()
            })

            //cargar data en los select de software
            function cargarSoftware(tipos) {
                return $.get('/user/software')
                    .then(response => {
                        Object.values(tipos).forEach(selector => {
                            $(selector).empty().append(
                                '<option value="" disabled selected>--Seleccionar--</option>')
                        })
                        response.data.forEach(data => {
                            const tipo = data.tipo.nom_tipo
                            const selector = tipos[tipo]
                            if (selector) {
                                $(selector).append(
                                    `<option value="${data.id_soft}">${data.nom_soft}</option>`)
                            }
                        })
                    })
            }

            //Habilitar edicion de form software
            $('#editar-software').on('click', function() {
                let deshabilitado = $('#so').prop('disabled')
                console.log(deshabilitado)
                habilitarFormSoftware(deshabilitado)
            })

            //Registrar en el historial de software
            $('#btn-registrar-soft').on('click', function() {
                const data = {
                    _token: $('#csrf-token').attr('content'),
                    id_bien: $('#id_bien').val()
                }
                const software = $('.select-soft').map(function() {
                    return $(this).val() || null
                }).get().filter(item => item && !softwareInstalados.includes(item))
                if (software.length == 0 && otrosSoftwares == $('#otros').val()) {
                    toastr.warning("No se realizó ningún cambio.")
                    return
                }
                if (software.length > 0) {
                    data.softwares = software
                }
                if (otrosSoftwares != $('#otros').val()) {
                    data.otros_software = $('#otros').val()
                }
                $.ajax({
                    url: '/user/software/store',
                    method: 'POST',
                    data: data,
                    success: function(response) {
                        seleccionarSoftwareBien(response.bien.software, selectoresSoftware)
                        $('#otros').val(response.bien.otros_software)
                        habilitarFormSoftware(false)
                        registroExitoso()
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        errorRegistro()
                        console.error('Error AJAX:', textStatus, errorThrown, jqXHR
                            .responseJSON?.message);
                    }
                })
            })

            //-----------------------------------
            //MANTENIMIENTO
            //-----------------------------------

            inicializarSelect2($('#select-tipo'), '#modalRegistrarMant')
            inicializarSelect2($('#select-marca'), '#modalRegistrarMant')
            inicializarSelect2($('#usuario-mant'), '#modalRegistrarMant')

            $("#reemplazo-cont").hide()

            //Abrir modal mantenimiento
            $("#btn-reg-mant").on("click", function() {
                mostrarLoader(true)
                $("#seccion-comp").hide()
                $('#ver-componentes').hide()
                $('#check-mant').prop('checked', false).change()
                $('#ingreso-mant').val(new Date().toISOString().slice(0, 10))
                Promise.all([
                    cargarTecnicos($('#usuario-mant'))
                ]).then(() => {
                    $('#modalRegistrarMant').modal('show')
                    mostrarLoader(false)
                })
            })

            $("#modalRegistrarMant").on("hide.bs.modal", function() {
                compInstaladosNuevos = []
                compInstaladosExistentes = []
                compReemplazadosNuevos = []
                compReemplazadosExistentes = []
                limpiarFormMantenimiento()
                document.activeElement.blur()
            })

            $("#check-mant").on("change", function() {
                let anchoViewport = window.innerWidth
                if (!$(this).is(":checked")) {
                    $("#seccion-comp").fadeOut(500, function() {
                        $("#seccion-mant").removeClass().addClass("col-12")
                        $('input[name="mant-tipo"]').prop('checked', false)
                        $("#modalMant").removeClass("mw-65")
                        $('#ver-componentes').hide()
                    })
                } else {
                    $("#modalMant").addClass("mw-65")
                    $("#seccion-mant").removeClass().addClass("col-6")
                    $("#seccion-comp").removeClass().addClass("col-6")
                    $('#loader-mant').show()
                    $("#seccion-comp").show()
                    $('#instalacion').prop('checked', true).trigger('change')
                    Promise.all([
                        cargarTiposComponentes($('#select-tipo')),
                        cargarMarcas($('#select-marca')),
                        cargarComponentesInstalados($('#comp-reemplazado'), $('#id_bien').val()),
                        cargarComponentesExtraidos($('#select-disponibles'))
                    ]).then(() => {
                        $('#loader-mant').fadeOut(500)
                        $('#ver-componentes').show()
                    })
                }
            })

            $('input[name="mant-tipo"]').on('change', function() {
                if ($("#instalacion").is(":checked")) {
                    $("#reemplazo-cont").fadeOut(function() {
                        $("#instalacion-cont").fadeIn()
                    })
                } else if ($("#reemplazo").is(":checked")) {
                    $("#instalacion-cont").fadeOut(function() {
                        $("#reemplazo-cont").fadeIn()
                    })
                }
            })

            const hasValidId = obj => obj && obj.id !== "" && !isNaN(Number(obj.id))

            //Guardar componentes temporalmente
            let compInstaladosNuevos = []
            let compInstaladosExistentes = []
            let compReemplazadosNuevos = []
            let compReemplazadosExistentes = []

            let componentesInstaladosSeleccionados = []
            $('#btn-guardar-componentes').on('click', function() {
                //Seccion instalacion de componentes
                if ($('#instalacion-cont').is(":visible")) {
                    let tipoComponente = $('#cont-dinamico button.active').text()
                    const data = {
                        id: generarId()
                    }
                    if (tipoComponente == "Nuevo") {
                        //Guardar componente nuevo instalado
                        guardarNuevoComp(data, compInstaladosNuevos)
                        return
                    }
                    //Guardar componente existente instalado
                    data.instalacion = true
                    guardarExistenteComp(data, compInstaladosExistentes)
                }
                //seccion reemplazo de componentes
                else {
                    let tipoComponente = $('#cont-dinamico button.active').text()
                    let extraido = $("#comp-reemplazado").select2('data')[0]
                    const data = {
                        extraido: extraido,
                        estado: $("#select-estado").val(),
                        id: generarId()
                    }
                    //Validaciones
                    if (!hasValidId(data.extraido) || !data.estado) {
                        toastr.error("Debe seleccionar el componente reemplazado y su estado.")
                        return
                    }
                    //Guardar componentes reemplazados nuevos
                    if (tipoComponente == "Nuevo") {
                        if (guardarNuevoComp(data, compReemplazadosNuevos)) {
                            componentesInstaladosSeleccionados.push(extraido)
                            componentesInstalados = componentesInstalados.filter(c => c.id != extraido.id)
                            renderizarSelect($("#comp-reemplazado"), componentesInstalados)
                            limpiarFormExtraido()
                        }
                        return
                    }
                    //Guardar componentes reemplazados existentes
                    if (guardarExistenteComp(data, compReemplazadosExistentes)) {
                        componentesInstaladosSeleccionados.push(extraido)
                        componentesInstalados = componentesInstalados.filter(c => c.id != extraido.id)
                        renderizarSelect($("#comp-reemplazado"), componentesInstalados)
                        limpiarFormExtraido()
                    }
                }
            })

            //Visualizar resumen de componentes
            $('#ver-componentes').on('click', function() {
                $("#componentes-instalados > p").show()
                $('#comp-nuevos-inst').empty()
                if (compInstaladosNuevos.length > 0) {
                    $("#componentes-instalados > p").hide()
                    $.each(compInstaladosNuevos, function(index, value) {
                        $('#comp-nuevos-inst').append(dibujarComponenteInstalado(value))
                    })
                }
                $('#comp-existentes-inst').empty()
                if (compInstaladosExistentes.length > 0) {
                    $("#componentes-instalados > p").hide()
                    $.each(compInstaladosExistentes, function(index, value) {
                        $('#comp-existentes-inst').append(dibujarComponenteInstalado(value))
                    })
                }
                $('#componentes-reemplazados > p').show()
                $('#comp-nuevos-reem').empty()
                if (compReemplazadosNuevos.length > 0) {
                    $('#componentes-reemplazados > p').hide()
                    $.each(compReemplazadosNuevos, function(index, value) {
                        $('#comp-nuevos-reem').append(dibujarComponenteReemplazado(value))
                    })
                }
                $('#comp-existentes-reem').empty()
                if (compReemplazadosExistentes.length > 0) {
                    $('#componentes-reemplazados > p').hide()
                    $.each(compReemplazadosExistentes, function(index, value) {
                        $('#comp-existentes-reem').append(dibujarComponenteReemplazado(value))
                    })
                }
                let offcanvas = new bootstrap.Offcanvas($('#offcanvasComp')[0])
                offcanvas.show()
            })

            //Evento cuando se cierra el offcanvas resumen de componentes
            $('#offcanvasComp').on('hide.bs.offcanvas', function() {
                document.activeElement.blur()
            })

            //eliminar cards de componentes instalados
            $('#componentes-instalados').on('click', '.btn', function() {
                let card = $(this).closest('.card')
                let id = card
                    .find('input[name="id-item"]')
                    .val()
                let id_comp = card
                    .find('input[name="id-comp"]')
                    .val()
                let nuevo = card
                    .find('input[name="estado-comp"]')
                    .val()
                if (nuevo === "true") {
                    compInstaladosNuevos = compInstaladosNuevos.filter(item => item.id !== id)
                } else {
                    compInstaladosExistentes = compInstaladosExistentes.filter(item => item.id !== id)
                    let eliminado = componentesSeleccionados.find(item => item.id == id_comp)
                    componentesDisponibles.push(eliminado)
                    renderizarSelect($('#select-disponibles'), componentesDisponibles)
                }
                card.remove()
                if (compInstaladosNuevos.length == 0 && compInstaladosExistentes.length == 0) {
                    $('#componentes-instalados > p').show()
                }
            })

            //eliminar cards de componentes reemplazados
            $('#componentes-reemplazados').on('click', '.btn', function() {
                let card = $(this).closest('.card')
                let id = card
                    .find('input[name="id-item"]')
                    .val()
                let id_comp = card
                    .find('input[name="id-comp"]')
                    .val()
                let id_extra = card
                    .find('input[name="id-extra"]')
                    .val()
                let nuevo = card
                    .find('input[name="estado-comp"]')
                    .val()
                if (nuevo === "true") {
                    compReemplazadosNuevos = compReemplazadosNuevos.filter(item => item.id !== id)
                } else {
                    compReemplazadosExistentes = compReemplazadosExistentes.filter(item => item.id !== id)
                    let eliminado = componentesSeleccionados.find(item => item.id == id_comp)
                    componentesDisponibles.push(eliminado)
                    renderizarSelect($('#select-disponibles'), componentesDisponibles)
                }
                let eliminado = componentesInstaladosSeleccionados.find(item => item.id == id_extra)
                componentesInstalados.push(eliminado)
                renderizarSelect($('#comp-reemplazado'), componentesInstalados)
                card.remove()
                if (compReemplazadosNuevos.length == 0 && compReemplazadosExistentes.length == 0) {
                    $('#componentes-reemplazados > p').show()
                }
            })

            //registrar mantenimiento
            $('#doc-mant').on('change', function(event) {
                const file = this.files[0]
                if (!file) return
                let extensiones = ['pdf', 'jpeg', 'png', 'jpg']
                let fileName = file.name.toLowerCase()
                let fileExtension = fileName.split('.').pop()

                if (!extensiones.includes(fileExtension)) {
                    toastr.warning('Formato de documento no válido')
                    $(this).val('')
                    return
                }

                let maxSize = 5 * 1024 * 1024 // 5MB
                if (file.size > maxSize) {
                    toastr.warning('El tamaño de la imagen excede el límite de 2MB')
                    $(this).val('')
                    return
                }
            })

            function registrarMantenimiento(data) {
                mostrarLoader(true)
                let formData = new FormData($('#formRegistrarMant')[0])
                formData.append('bien', $('#id_bien').val())
                let existInst = []
                let existReemp = []
                let nuevosInst = []
                let nuevosReemp = []
                if (compInstaladosNuevos.length > 0) {
                    // instalado nuevo
                    nuevosInst = compInstaladosNuevos.map(c => ({
                        capacidad: c.capacidad,
                        modelo: c.modelo,
                        num_serie: c.num_serie,
                        id_tipo: c.tipo.id,
                        id_marca: c.marca.id,
                        otros: c.otros,
                        observaciones: c.observaciones
                    }))
                }
                if (compInstaladosExistentes.length > 0) {
                    // instalado existente
                    existInst = compInstaladosExistentes.map(c => ({
                        instalado: c.instalado.id,
                        observaciones: c.observaciones
                    }))
                }
                if (compReemplazadosNuevos.length > 0) {
                    nuevosReemp = compReemplazadosNuevos.map(c => ({
                        // extraido
                        extraido: c.extraido.id,
                        estado: c.estado,
                        //nuevo
                        capacidad: c.capacidad,
                        modelo: c.modelo,
                        num_serie: c.num_serie,
                        id_tipo: c.tipo.id,
                        id_marca: c.marca.id,
                        otros: c.otros,
                        observaciones: c.observaciones
                    }))
                }
                if (compReemplazadosExistentes.length > 0) {
                    existReemp = compReemplazadosExistentes.map(c => ({
                        //extraido
                        extraido: c.extraido.id,
                        estado: c.estado,
                        //instalado
                        instalado: c.instalado.id,
                        observaciones: c.observaciones
                    }))
                }
                formData.append('existentes', JSON.stringify(existInst.concat(existReemp)))
                formData.append('nuevos', JSON.stringify(nuevosInst.concat(nuevosReemp)))
                $.ajax({
                    url: '/user/mantenimiento/store',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('#csrf-token').attr('content')
                    },
                    success: function(response) {
                        mostrarLoader(false)
                        $('#modalRegistrarMant').modal('hide')
                        if (response.success) {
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
                        mostrarLoader(false)
                        toastr.error("Error de conexión con el servidor.")
                    }
                })
            }

            $('#formRegistrarMant').validate({
                rules: {
                    'tipo-mant': {
                        required: true
                    },
                    'usuario-mant': {
                        required: true
                    },
                    'ingreso-mant': {
                        required: true,
                        dateISO: true
                    },
                    'salida-mant': {
                        required: true,
                        dateISO: true
                    },
                    'descrip-mant': {
                        required: true
                    },
                    'obser-mant': {
                        required: true
                    },
                    'doc-mant': {
                        required: true
                    }
                },
                messages: {},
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
                        text: "Se almacenarán los datos permanentemente",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3b5998",
                        cancelButtonColor: "#d33",
                        cancelButtonText: "Cancelar",
                        confirmButtonText: "Sí, registrar"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            registrarMantenimiento()
                        }
                    })
                }
            })

            $.extend($.validator.messages, {
                required: "Debe completar los campos obligatorios"
            })

            function guardarNuevoComp(data, array) {
                data.nuevo = true
                data.tipo = $("#select-tipo").select2('data')[0]
                data.marca = $("#select-marca").select2('data')[0]
                data.capacidad = $('#input-capacidad').val()?.trim()
                data.modelo = $("#input-modelo").val()?.trim()
                data.num_serie = $("#input-serie").val()?.trim()
                data.otros = $("#otros-nuevo").val()?.trim()
                data.observaciones = $("#obser-nuevo").val()?.trim()
                if (!hasValidId(data.tipo) || !hasValidId(data.marca) || !data.capacidad || !data.modelo || !data
                    .num_serie || !data.otros || !data.observaciones) {
                    toastr.error("Complete todos los campos del nuevo componente.")
                    return false
                }
                array.push(data)
                toastr.success("Cambios guardados.")
                limpiarFormNuevo()
                return true
            }

            let componentesSeleccionados = []

            function guardarExistenteComp(data, array) {
                let seleccionado = $('#select-disponibles').select2('data')[0]
                data.nuevo = false
                data.instalado = seleccionado
                data.observaciones = $("#obser-exist").val()?.trim()
                if (!hasValidId(data.instalado)) {
                    toastr.error("Seleccione un componente disponible ");
                    return false
                } else if (!data.observaciones) {
                    toastr.error("Complete todos los campos.");
                    return false
                }
                componentesSeleccionados.push(seleccionado)
                componentesDisponibles = componentesDisponibles.filter(c => c.id != seleccionado.id)
                array.push(data)
                toastr.success("Cambios guardados.")
                renderizarSelect($('#select-disponibles'), componentesDisponibles)
                $('#obser-exist').val("")
                return true
            }

            function dibujarComponenteInstalado(data) {
                const bloque = (titulo, item, color) => `
                    <div class="d-flex justify-content-between">
                        <span class="badge ${color}">${titulo}</span>
                        <button class="btn border-0 p-0 lh-1"><i class="bi bi-x"></i></button>
                    </div>
                    <div class="row">
                        <div class="col">
                            <small class="d-block"><strong>Tipo: </strong>${item.tipo?.nom_tipo || item.tipo?.text || ''}</small>
                            <small class="d-block"><strong>Marca: </strong>${item.marca?.nom_marca || item.marca?.text || ''}</small>
                        </div>
                        <div class="col">
                            <small class="d-block"><strong>Modelo: </strong>${item.modelo || ''}</small>
                            <small class="d-block"><strong>Serie: </strong>${item.num_serie || ''}</small>
                        </div>
                    </div>
                `
                return `
                    <div class="card mb-2 shadow-sm">
                        <input name="id-item" value="${data.id}" hidden/>
                        <input name="estado-comp" value="${data.nuevo}" hidden/>
                        ${data.instalado
                        ? `<input name="id-comp" value="${data.instalado.id}" hidden/>` 
                        : ''}
                        <div class="card-body p-2">
                            ${data.nuevo
                                ? bloque("Nuevo", data, "bg-success") 
                                : bloque("Existente", data.instalado, "bg-primary")}
                        </div>
                    </div>
                `
            }

            function dibujarComponenteReemplazado(data) {
                const bloque = (titulo, item, color, button) => `
                    <div class="d-flex justify-content-between">
                        <span class="badge ${color}">${titulo}</span>
                        ${button !== null && button !== undefined 
                            ? `<button class="btn border-0 p-0 lh-1"><i class="bi bi-x"></i></button>` 
                            : ''}
                        ${button !== null && button !== undefined 
                            ? `<input name="id-extra" value="${item.id}" hidden/>` 
                            : `<input name="id-comp" value="${item.id}" hidden/>`}
                    </div>
                    <div class="row">
                        <div class="col">
                            <small class="d-block"><strong>Tipo: </strong>${item.tipo?.nom_tipo || item.tipo?.text || ''}</small>
                            <small class="d-block"><strong>Marca: </strong>${item.marca?.nom_marca || item.marca?.text || ''}</small>
                        </div>
                        <div class="col">
                            <small class="d-block"><strong>Modelo: </strong>${item.modelo || ''}</small>
                            <small class="d-block"><strong>Serie: </strong>${item.num_serie || ''}</small>
                        </div>
                    </div>
                `
                return `
                    <div class="card mb-2 shadow-sm">
                        <input name="id-item" value="${data.id}" hidden/>
                        <input name="estado-comp" value="${data.nuevo}" hidden/>
                        <div class="card-body p-2">
                            ${bloque("Extraído", data.extraido, "bg-danger", true)}
                            ${data.nuevo 
                                ? bloque("Nuevo", data, "bg-success")
                                : bloque("Reemplazo", data.instalado, "bg-primary")}
                        </div>
                    </div>
                `
            }

            function cargarTiposComponentes($select) {
                return $.get('/user/tipos/getTiposComponentes')
                    .then(response => {
                        $select.empty().append('<option value="" disabled selected>--Seleccionar--</option>')
                        response.data.forEach(data => {
                            $select.append(`<option value="${data.id_tipo}">${data.nom_tipo}</option>`)
                        })
                    })
            }

            let componentesInstalados = []

            function cargarComponentesInstalados($select, id) {
                return $.get(`/user/componentes/${id}`)
                    .then(response => {
                        console.log(response.data)
                        componentesInstalados = response.data
                            .filter(c => c.estado === "Instalado")
                            .map(c => ({
                                id: c.id_componente,
                                text: `${c.tipo.nom_tipo} ${c.marca.nom_marca} ${c.modelo} ${c.capacidad}`,
                                tipo: c.tipo,
                                marca: c.marca,
                                modelo: c.modelo,
                                num_serie: c.num_serie,
                                estado: c.estado
                            }))
                        $select.empty().append('<option></option>')
                            .select2({
                                placeholder: 'Seleccionar componente',
                                data: componentesInstalados,
                                theme: 'bootstrap-5',
                                dropdownParent: $('#modalRegistrarMant')
                            })
                    })
                    .fail(function() {
                        toastr.error('Ocurrió un error en el servidor.');
                    })
            }

            let componentesDisponibles = []

            function cargarComponentesExtraidos($select) {
                return $.get('/user/componentes/listar-extraidos')
                    .then(response => {
                        if (response.data.length > 0) {
                            componentesDisponibles = response.data
                                .map(c => ({
                                    id: c.id_componente,
                                    text: `${c.tipo.nom_tipo} ${c.modelo} ${c.num_serie}`,
                                    tipo: c.tipo,
                                    marca: c.marca,
                                    modelo: c.modelo,
                                    num_serie: c.num_serie,
                                    estado: c.estado
                                }))
                            $select.empty().append('<option></option>').select2({
                                placeholder: "Seleccionar componentes",
                                data: componentesDisponibles,
                                theme: 'bootstrap-5',
                                dropdownParent: $('#modalRegistrarMant')
                            })
                            return
                        }
                        $select.empty().append(
                            '<option disabled selected>No hay componentes disponibles</option>')
                    }).fail(function() {
                        toastr.error('Ocurrió un error en el servidor.')
                    })
            }

            function renderizarSelect($select, array) {
                $select.empty().append('<option></option>')
                    .select2({
                        placeholder: 'Seleccionar componente',
                        data: array,
                        theme: 'bootstrap-5',
                        dropdownParent: $('#modalRegistrarMant')
                    })
                $select.val("").trigger('change')
            }

            function cargarTecnicos($select) {
                return $.get('/user/ente/tecnicos')
                    .then(response => {
                        $select.empty().append('<option value="" disabled selected>-- Seleccionar--</option>')
                        response.forEach(data => {
                            $select.append(
                                `<option value="${data.id}">${data.nombre_completo}</option>`)
                        })
                    })
            }

            function normalizarNombre(nombre) {
                return nombre
                    .normalize("NFD")
                    .replace(/[\u0300-\u036f]/g, "")
                    .toLowerCase()
                    .replace(/[.,]/g, "")
                    .replace(/\s+/g, '')
                    .trim()
            }

            function limpiarFormMantenimiento() {
                $('#tipo-mant').val("")
                $('#ingreso-mant').val(new Date().toISOString().slice(0, 10))
                $('#salida-mant').val("")
                $('#descrip-mant').val("")
                $('#obser-mant').val("")
                $('#doc-mant').val("")
            }

            function limpiarFormExtraido() {
                $('#comp-reemplazado').val("").change()
                $('#select-estado').val("")
            }

            function limpiarFormNuevo() {
                $('#select-tipo').val("").change()
                $('#select-marca').val("").change()
                $('#input-modelo').val("")
                $('#input-serie').val("")
                $('#input-capacidad').val("")
                $('#otros-nuevo').val("")
            }

            function loaderFilas(columnas, sm = false) {
                const sizeClass = sm ? " spinner-border-sm" : "";
                return `
                    <tr class="text-center">
                        <td colspan="${columnas}">
                            <div class="spinner-border${sizeClass} text-primary" role="status">
                                <span class="visually-hidden"></span>
                            </div>
                        </td>
                    </tr>
                `
            }

            function mostrarLoader(boolean) {
                if (boolean) {
                    $('#loader').css('background-color', 'rgba(255, 255, 255, 0.6)')
                    $('#loader').show()
                    return
                }
                $('#loader').fadeOut()
            }

            const generarId = () => crypto.randomUUID?.() || Math.random().toString(36).substr(2, 9);

            function errorServidor() {
                return Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Ocurrió un error en el servidor",
                    confirmButtonText: "OK",
                    confirmButtonColor: '#3b5998'
                })
            }

            function errorRegistro() {
                return Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Ocurrió un al registrar los datos.",
                    confirmButtonText: "OK",
                    confirmButtonColor: '#3b5998'
                })
            }

            function registroExitoso() {
                return Swal.fire({
                    icon: "success",
                    title: "Éxito",
                    text: "Se realizó el registro exitosamente.",
                    confirmButtonText: "OK",
                    confirmButtonColor: '#3b5998'
                })
            }

            //Inicializar datatables
            function initDataTable(selector, url, columnas) {
                return $(selector).DataTable({
                    ajax: url ? {
                        url: url
                    } : null,
                    columns: columnas,
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/2.3.3/i18n/es-ES.json'
                    },
                    responsive: true,
                    pageLength: 10,
                    order: []
                })
            }

            //-----------------------------------
            //HISTORIALES
            //-----------------------------------

            //MANTENIMIENTOS
            let historialMantTable = initDataTable('#historialMantTable', null,
                [{
                        data: 'tipo_mantenimiento'
                    },
                    {
                        data: 'tecnico.nombre_completo'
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
                        data: 'descripcion',
                        render: function(data) {
                            if (!data) return ""
                            return data.replace(/\n/g, "<br>")
                        }
                    },
                    {
                        data: 'observaciones',
                        render: function(data) {
                            if (!data) return ""
                            return data.replace(/\n/g, "<br>")
                        }
                    },
                    {
                        data: 'doc_route',
                        render: function(data, type, row) {
                            console.log(row)
                            if (!data) return ""
                            return `
                                <div class="d-flex justify-content-center">
                                    <button class="icon-btn btn-preview" data-file="/mantenimientos/${row.id_mantenimiento}/${data}">
                                        <i class="fa-solid fa-file"></i>
                                    </button>
                                </div>
                            `
                        }
                    }
                ])

            $('#btnHistorialMant').on('click', function() {
                let id_bien = $('#id_bien').val()
                historialMantTable.ajax.url(`/user/mantenimientos/${id_bien}`).load()
                $('#modalHistorialMant').modal('show')
            })

            $('#modalHistorialMant').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

            $(document).on('click', '.btn-preview', function() {
                let fileUrl = $(this).data('file')
                $('#preview-doc').attr('src', fileUrl)
                let offcanvas = new bootstrap.Offcanvas('#offcanvas-doc')
                offcanvas.show()
            })

            //COMPONENTES
            let historialCompTable = initDataTable('#historialCompTable', null, [{
                    data: 'tipo.nom_tipo'
                },
                {
                    data: 'marca.nom_marca'
                },
                {
                    data: 'modelo'
                },
                {
                    data: 'num_serie'
                },
                {
                    data: 'estado'
                },
                {
                    data: 'pivot.fecha_inicio',
                    render: data => data || 's.f.'
                },
                {
                    data: 'pivot.fecha_fin',
                    render: data => data || 's.f.'
                }
            ])

            $('#btnHistorialComp').on('click', function() {
                let id_bien = $('#id_bien').val()
                historialCompTable.ajax.url(`/user/componentes/${id_bien}`).load()
                $('#modalHistorialComp').modal('show')
            })

            $('#modalHistorialComp').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

            //SOFTWARE
            let historialSoftTable = initDataTable('#historialSoftTable', null, [{
                    data: 'tipo.nom_tipo'
                },
                {
                    data: 'nom_soft'
                },
                {
                    data: 'fabricante'
                },
                {
                    data: 'pivot.fecha_inicio',
                    render: data => data || 's.f.'
                },
                {
                    data: 'pivot.fecha_fin',
                    render: data => data || 's.f.'
                },
                {
                    data: 'pivot.observaciones'
                }
            ])

            $('#btnHistorialSoft').on('click', function() {
                let id_bien = $('#id_bien').val()
                historialSoftTable.ajax.url(`/user/software/${id_bien}`).load()
                $('#modalHistorialSoft').modal('show')
            })

            $('#modalHistorialSoft').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

            //ENTES
            let historialEntesTable = initDataTable('#historialEntesTable', null, [{
                    data: 'entnombres',
                    render: function(data, type, row) {
                        return `${data} ${row.entpaterno} ${row.entmaterno}`;
                    }
                },
                {
                    data: 'entcodigo',
                },
                {
                    data: 'pivot.vinculo',
                },
                {
                    data: 'pivot.origen',
                },
                {
                    data: 'pivot.fecha_inicio',
                    render: data => data || 's.f.'
                },
                {
                    data: 'pivot.fecha_fin',
                    render: data => data || 's.f.'
                },
                {
                    data: 'pivot.observaciones'
                }
            ])

            $('#btnHistorialEntes').on('click', function() {
                let id_bien = $('#id_bien').val()
                historialEntesTable.ajax.url(`/user/entes/${id_bien}`).load()
                $('#modalHistorialEntes').modal('show')
            })

            $('#modalHistorialEntes').on('hide.bs.modal', function() {
                document.activeElement.blur()
            })

        })
    </script>
@endpush
