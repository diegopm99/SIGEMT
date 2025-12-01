<nav id="sidebar" class="bg-dark">
    <div class="d-flex flex-column vh-100">
        <!-- Logo/Brand -->
        <div class="p-3 border-bottom border-secondary">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none">
                <span class="fs-4 fw-bold">Panel de Administración</span>
            </a>
        </div>

        <!-- Menu Items -->
        <div class="flex-grow-1 overflow-auto">
            <ul class="nav nav-pills flex-column mb-auto p-2">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard.index') }}"
                        class="nav-link text-white {{ request()->is('admin/dashboard*') ? 'active' : '' }}"
                        aria-current="page">
                        <i class="fa-solid fa-gauge me-2"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.bienes.index') }}"
                        class="nav-link text-white {{ request()->is('admin/bienes*') ? 'active' : '' }}">
                        <i class="fa-solid fa-box me-2"></i>
                        Bienes
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.componentes.index') }}"
                        class="nav-link text-white {{ request()->is('admin/componentes*') ? 'active' : '' }}">
                        <i class="fa-solid fa-gears me-2"></i>
                        Componentes
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.mantenimientos.index') }}"
                        class="nav-link text-white {{ request()->is('admin/mantenimientos*') ? 'active' : '' }}">
                        <i class="fa-solid fa-wrench me-2"></i>
                        Mantenimientos
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.usuarios.index') }}"
                        class="nav-link text-white {{ request()->is('admin/usuarios*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users me-2"></i>
                        Usuarios
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.categorias.index') }}"
                        class="nav-link text-white {{ request()->is('admin/categorias*') ? 'active' : '' }}">
                        <i class="fa-solid fa-layer-group me-2"></i>
                        Categorías
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.tipos.index') }}"
                        class="nav-link text-white {{ request()->is('admin/tipos*') ? 'active' : '' }}">
                        <i class="fa-solid fa-tags me-2"></i>
                        Tipos
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.marcas.index') }}"
                        class="nav-link text-white {{ request()->is('admin/marcas*') ? 'active' : '' }}">
                        <i class="fa-solid fa-copyright me-2"></i>
                        Marcas
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.software.index') }}"
                        class="nav-link text-white {{ request()->is('admin/software*') ? 'active' : '' }}">
                        <i class="fa-solid fa-laptop-code me-2"></i>
                        Software
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.patrimonio.index') }}"
                        class="nav-link text-white {{ request()->is('admin/patrimonio*') ? 'active' : '' }}">
                        <i class="fa-solid fa-database me-2"></i>
                        Patrimonio
                    </a>
                </li>
            </ul>
        </div>

        <!-- User Section -->
        <div class="p-3 border-top border-secondary">
            <div class="text-center">
                <img src="{{ asset('/profile-photo.png') }}" alt="User" width="64" height="64"
                    class="rounded-circle mb-2">
                <p class="mb-0 text-white">{{ Auth::user()->username ?? 'Invitado' }}</p>
                <small class="text-white">{{ Auth::user()->email ?? 'invitado@une.edu.pe' }}</small>
            </div>
        </div>
    </div>
</nav>
