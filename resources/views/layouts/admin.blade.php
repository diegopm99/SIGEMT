<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta id="csrf-token" name="csrf-token" content="{{ csrf_token() }}">
    <title>Panel de Administración</title>
    {{-- bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
    {{-- Datatables Buttons --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            background-color: #f8f9fa;
        }

        #loader-admin {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.8);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        /* ----- ESTILOS DEL SIDEBAR ----- */
        #sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: #212529;
            transition: transform 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
        }

        .main-content {
            margin-left: 280px;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
        }

        /* Sidebar colapsado */
        .sidebar-collapsed #sidebar {
            transform: translateX(-280px);
        }

        .sidebar-collapsed .main-content {
            margin-left: 0;
        }

        /* Para móviles (hasta 991px) */
        @media (max-width: 991px) {
            #sidebar {
                transform: translateX(-280px);
            }

            .main-content {
                margin-left: 0 !important;
            }

            /* Cuando se muestra en móviles */
            #sidebar.mobile-show {
                transform: translateX(0);
            }

            /* Overlay para móviles */
            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }

            .overlay.show {
                display: block;
            }
        }

        /* Estilos de los items del sidebar */
        .nav-link {
            border-radius: 0.25rem;
            margin-bottom: 0.25rem;
            color: rgba(255, 255, 255, 0.85);
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Loader -->
    <div id="loader-admin">
        <div class="spinner-border text-primary" role="status"></div>
        <span class="mt-2">Cargando...</span>
    </div>

    <!-- Overlay para móviles -->
    <div class="overlay" id="overlay"></div>

    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Contenido principal -->
    <div class="main-content">
        <!-- Navbar superior -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
            <div class="container-fluid">
                <button class="btn btn-dark btn-sm" id="sidebarToggle">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="d-flex align-items-center">
                    <span class="navbar-text me-3 d-none d-md-block text-muted">
                        <i class="fa-solid fa-calendar me-1"></i>
                        <span id="current-date"></span>
                    </span>
                    @if (Auth::user()->hasRole('Usuario'))
                        <a class="btn btn-primary me-3" href="{{ route('user.app') }}">Modulo mantenimiento</a>
                    @endif
                    <div class="dropdown">
                        <a href="#"
                            class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                            id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ asset('/profile-photo.png') }}" alt="User" width="32" height="32"
                                class="rounded-circle me-2">
                            <span class="d-none d-md-inline">
                                {{ Auth::user()->username ?? 'Invitado' }}
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Perfil</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Configuración</a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                    style="display: none;">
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

        <!-- Contenido dinámico -->
        <div class="container-fluid px-4 py-3">
            @yield('content')
        </div>
    </div>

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
    {{-- Datatables Buttons --}}
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    {{-- Exportar pdf y excel --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    {{-- ApexCharts --}}
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar')
            const sidebarToggle = document.getElementById('sidebarToggle')
            const overlay = document.getElementById('overlay')
            const body = document.body

            function updateSidebarState() {
                if (window.innerWidth >= 992) {
                    body.classList.remove('sidebar-collapsed')
                    if (overlay) overlay.classList.remove('show')
                } else {
                    body.classList.add('sidebar-collapsed')
                    if (overlay) overlay.classList.remove('show')
                }
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    if (window.innerWidth >= 992) {
                        body.classList.toggle('sidebar-collapsed')
                    } else {
                        sidebar.classList.toggle('mobile-show')
                        if (overlay) overlay.classList.toggle('show')
                    }
                })
            }

            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('mobile-show');
                    overlay.classList.remove('show');
                });
            }

            let resizeTimer
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer)
                resizeTimer = setTimeout(updateSidebarState, 100)
            })

            const now = new Date()
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            }
            document.getElementById('current-date').textContent = now.toLocaleDateString('es-ES', options)

            updateSidebarState()

            $('#loader-admin').fadeOut()
        })
    </script>

    @stack('scripts')
</body>

</html>
