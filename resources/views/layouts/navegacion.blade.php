
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container-fluid px-4">

        <!-- Logotipo y nombre institucional -->
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center"
           href="{{ route('admin.encuestas.index') }}">
            <i class="bi bi-bar-chart-fill me-2 fs-4"></i>
            CECyTE
        </a>

        <!-- Botón para dispositivos móviles -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menuNavegacion"
                aria-controls="menuNavegacion"
                aria-expanded="false"
                aria-label="Mostrar menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Opciones de navegación -->
        <div class="collapse navbar-collapse" id="menuNavegacion">

            <!-- Menú principal -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <!-- Encuestas -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.encuestas.*') ? 'active fw-bold text-primary' : '' }}"
                       href="{{ route('admin.encuestas.index') }}">
                        <i class="bi bi-ui-checks-grid me-1"></i>
                        Encuestas
                    </a>
                </li>

                <!-- Resultados -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.resultados.*') ? 'active fw-bold text-primary' : '' }}"
                       href="{{ route('admin.resultados.index') }}">
                        <i class="bi bi-graph-up-arrow me-1"></i>
                        Resultados
                    </a>
                </li>

            </ul>

            <!-- Menú del usuario -->
            <ul class="navbar-nav ms-auto">

                <li class="nav-item dropdown">

                    <!-- Nombre del usuario -->
                    <a class="nav-link dropdown-toggle d-flex align-items-center"
                       href="#"
                       id="menuUsuario"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">

                        <i class="bi bi-person-circle fs-5 me-2"></i>
                        {{ Auth::user()->name }}

                    </a>

                    <!-- Opciones del usuario -->
                    <ul class="dropdown-menu dropdown-menu-end"
                        aria-labelledby="menuUsuario">

                        <!-- Perfil -->
                        <li>
                            <a class="dropdown-item"
                               href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i>
                                Perfil
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <!-- Cerrar sesión -->
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Cerrar sesión
                                </button>
                            </form>
                        </li>

                    </ul>
                </li>

            </ul>

        </div>
    </div>
</nav>
