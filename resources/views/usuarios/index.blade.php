```php
<x-app-layout>

<div class="container mt-4">

    <div class="card shadow
    {{ auth()->user()->modo_oscuro
    ? 'bg-secondary text-white'
    : '' }}">

        <div class="card-header">

            Gestión de usuarios

        </div>

        <div class="card-body">

            <table class="table table-bordered
            {{ auth()->user()->modo_oscuro
            ? 'table-dark'
            : '' }}">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach(
                        $usuarios
                        as $usuario
                    )

                    <tr>

                        <td>
                            {{ $usuario->id }}
                        </td>

                        <td>
                            {{ $usuario->name }}
                            {{ $usuario->apellido }}
                        </td>

                        <td>
                            {{ $usuario->email }}
                        </td>

                        <td>
                            {{ $usuario->rol->nombre }}
                        </td>

                        <td>

    @if($usuario->activo)

        <span
            class="badge bg-success">

            Activo

        </span>

    @else

        <span
            class="badge bg-danger">

            Inactivo

        </span>

    @endif

</td>

                        <td>

    <a
        href="{{ route(
            'usuarios.edit',
            $usuario->id
        ) }}"
        class="
        btn btn-warning btn-sm">

        Editar

    </a>

    <form
        method="POST"
        action="{{ route(
            'usuarios.toggle',
            $usuario->id
        ) }}"
        class="d-inline">

        @csrf
        @method('PUT')

        <button
            class="
            btn btn-sm
            {{ $usuario->activo
            ? 'btn-danger'
            : 'btn-success' }}">

            {{ $usuario->activo
            ? 'Desactivar'
            : 'Activar' }}

        </button>

    </form>

</td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-app-layout>
```
