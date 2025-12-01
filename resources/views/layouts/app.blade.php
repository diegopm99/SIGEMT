<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta id="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    {{-- bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    {{-- toastr --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" />
    {{-- select2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    {{-- font-awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- Fuente --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    {{-- DataTable --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    {{-- estilos css --}}
    <style>
        body {
            font-family: "Poppins", sans-serif;
            font-weight: 400;
            font-style: normal;
        }

        #loader-mant {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 255);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .contenedor {
            margin-left: 10%;
            margin-right: 10%;
        }

        .dropdown-menu btn {
            cursor: pointer;
        }

        .mw-65 {
            max-width: 65% !important;
        }

        #buscar-input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0px 1000px white inset !important;
            box-shadow: 0 0 0px 1000px white inset !important;
        }

        #buscar-input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0px 1000px white inset, 0 0 0 .25rem rgba(13, 110, 253, .25) !important;
            box-shadow: 0 0 0px 1000px white inset, 0 0 0 .25rem rgba(13, 110, 253, .25) !important;
        }

        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: white;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .icon-btn {
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 4px;
        }

        .icon-btn:hover {
            color: var(--bs-primary);
        }

        .icon-btn-danger:hover {
            color: #b92e2e;
        }

        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 0px;
        }

        .card-header {
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 24px;
        }

        .card-body {
            padding: 16px 24px;
        }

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

        .detail-tooltip {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
            max-width: 100%;
        }

        .badge {
            width: fit-content;
            padding: 7px 10px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
        }

        @media (min-width:576px) and (max-width:1400px) {
            #detail-vinculos .detail-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        #componentes-table th {
            font-size: 14px;
        }

        :root {
            --bs-primary: #3b5998;
            --bs-primary-rgb: 59, 89, 152;
        }

        .btn-primary {
            --bs-btn-bg: var(--bs-primary);
            --bs-btn-border-color: var(--bs-primary);

            --bs-btn-hover-bg: color-mix(in srgb, var(--bs-primary), black 15%);
            --bs-btn-hover-border-color: color-mix(in srgb, var(--bs-primary), black 20%);

            --bs-btn-active-bg: color-mix(in srgb, var(--bs-primary), black 25%);
            --bs-btn-active-border-color: color-mix(in srgb, var(--bs-primary), black 30%);

            --bs-btn-disabled-bg: var(--bs-primary);
            --bs-btn-disabled-border-color: var(--bs-primary);

            color: #fff;
        }

        .btn-outline-primary {
            --bs-btn-color: var(--bs-primary);
            --bs-btn-border-color: var(--bs-primary);

            --bs-btn-hover-bg: var(--bs-primary);
            --bs-btn-hover-border-color: var(--bs-primary);
            --bs-btn-hover-color: #fff;

            --bs-btn-active-bg: color-mix(in srgb, var(--bs-primary), black 25%);
            --bs-btn-active-border-color: color-mix(in srgb, var(--bs-primary), black 30%);
            --bs-btn-active-color: #fff;

            --bs-btn-disabled-color: var(--bs-primary);
            --bs-btn-disabled-border-color: var(--bs-primary);
        }

        .dropdown-item:active,
        .dropdown-item.active {
            background-color: var(--bs-primary) !important;
            color: #fff !important;
        }

        .form-check-input:checked {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }

        .form-check-input:focus {
            border-color: color-mix(in srgb, var(--bs-primary), white 50%);
            box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.25);
        }

        .nav-tabs .nav-link {
            color: var(--bs-primary);
        }

        .tooltip-inner {
            background-color: var(--bs-primary);
        }

        @media (min-width: 1200px) {
            #detail-image {
                display: block !important;
            }

            #btn-image {
                display: none !important;
            }
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 0.3rem;
            font-size: 15px;
        }

        /*.form-control,
        .form-select,
        .select2-selection__placeholder {
            font-size: 15px;
            padding: 0.5rem 0.75rem;
        }*/

        .form-check-label,
        .nav-tabs {
            font-size: 15px;
        }

        .form-text {
            font-size: 13px;
        }

        .modal-content {
            border-radius: 0.5rem;
        }

        .modal-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .section-title {
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
            font-weight: 600;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 0.3rem;
        }

        .custom-focus {
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .25);
        }
    </style>
</head>

<body style="background-color: rgb(241 245 249);">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fixed-top">
        <div class="container-fluid">
            <div class="navbar-text me-3 d-none d-md-block text-muted">
                <i class="fa-solid fa-calendar me-1"></i>
                <span id="current-date"></span>
            </div>
            <div class="d-flex">
                @if (Auth::user()->hasRole('Administrador'))
                    <a class="btn btn-primary me-3" href="{{ route('admin.dashboard.index') }}">Modulo administración</a>
                @endif
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                        id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset('/profile-photo.png') }}" alt="User" width="32" height="32"
                            class="rounded-circle me-2">
                        <span class="d-none d-md-inline" id="user">
                            {{ Auth::user()->username ?? 'Invitado' }}
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Perfil</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Configuración</a>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                            <button class="dropdown-item" type="submit" form="logout-form"><i
                                    class="bi bi-box-arrow-right me-2"></i>Cerrar
                                sesión</button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <main>
        <div id="loader">
            <div class="spinner-border" role="status">
                <span class="sr-only"></span>
            </div>
        </div>
        <div class="container">
            @yield('content')
        </div>
    </main>
    {{-- jquery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    {{-- bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    {{-- select2 --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    {{-- toastr --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    {{-- escaner --}}
    <script src="https://unpkg.com/onscan.js@1.5.2/onscan.min.js"></script>
    {{-- sweetalert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- font-awesome --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    {{-- DataTable --}}
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    {{-- scripts --}}
    <script>
        $(function() {
            $('#loader').fadeOut()
            onScan.attachTo(document, {
                suffixKeyCodes: [13],
                onScan: function(sCode, iQty) {
                    console.log('Escaneado:', sCode)
                }
            })

            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            }
            $('#current-date').text(now.toLocaleDateString('es-ES', options))


        })
    </script>
    @stack('scripts')

</body>

</html>
