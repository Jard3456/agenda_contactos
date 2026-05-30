
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

    <div class="container-fluid">

        <a
            class="navbar-brand"
            href="{{ route('dashboard') }}">

            Agenda de Contactos

        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarPrincipal">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div
            class="collapse navbar-collapse"
            id="navbarPrincipal">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="{{ route('dashboard') }}">

                        Inicio

                    </a>

                </li>

                <!-- CONTACTOS -->

                <li class="nav-item dropdown">

                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown">

                        Contactos

                    </a>

                    <ul class="dropdown-menu">

                        <li>

                            <a
                                class="dropdown-item"
                                href="{{ route('contactos.index') }}">

                                Listar contactos

                            </a>

                        </li>

                        <li>

                            <a
                                class="dropdown-item"
                                href="{{ route('contactos.create') }}">

                                Agregar contacto

                            </a>

                        </li>

                        <li>

                            <a
                                class="dropdown-item"
                                href="{{ route('contactos.papelera') }}">

                                Papelera

                            </a>

                        </li>

                    </ul>

                </li>

                <!-- CATEGORÍAS -->

                <li class="nav-item dropdown">

                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown">

                        Categorías

                    </a>

                    <ul class="dropdown-menu">

                        <li>

                            <a
                                class="dropdown-item"
                                href="{{ route('categorias.index') }}">

                                Ver categorías

                            </a>

                        </li>

                        <li>

                            <a
                                class="dropdown-item"
                                href="{{ route('categorias.create') }}">

                                Crear categoría

                            </a>

                        </li>

                    </ul>

                </li>

                @if(auth()->user()->rol_id == 1)

<li class="nav-item dropdown">

    <a
        class="nav-link dropdown-toggle"
        href="#"
        role="button"
        data-bs-toggle="dropdown">

        Usuarios

    </a>

    <ul class="dropdown-menu">

        <li>

            <a
                class="dropdown-item"
                href="{{ route(
                    'usuarios.index'
                ) }}">

                Gestionar usuarios

            </a>

        </li>

    </ul>

</li>

@endif

                <!-- AYUDA -->

                <li class="nav-item dropdown">

                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown">

                        Ayuda

                    </a>

                    <ul class="dropdown-menu">

                        <li>

                            <a
                                class="dropdown-item"
                                href="{{ route('acerca') }}">

                                Acerca de Agenda

                            </a>

                        </li>

                    </ul>

                </li>

            </ul>

            <!-- DERECHA -->

            <div class="d-flex align-items-center gap-2">

                <a
                    href="{{ route('modo.oscuro') }}"
                    class="btn btn-secondary btn-sm">

                    @if(auth()->user()->modo_oscuro)

                        ☀️ Claro

                    @else

                        🌙 Oscuro

                    @endif

                </a>

                <span class="text-white fw-bold">

                    {{ Auth::user()->name }}
(
{{ Auth::user()->rol->nombre }}
)

                </span>

                <form
    method="POST"
    action="{{ route('logout') }}"
    class="m-0 d-inline">

    @csrf

    <button
        type="submit"
        class="btn btn-danger btn-sm">

        Cerrar sesión

    </button>

</form>

            </div>

        </div>

    </div>

</nav>

