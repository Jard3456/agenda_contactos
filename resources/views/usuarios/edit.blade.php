```php
<x-app-layout>

<div class="container mt-4">

    <div class="card shadow
    {{ auth()->user()->modo_oscuro
    ? 'bg-secondary text-white'
    : '' }}">

        <div class="card-header">

            Editar usuario

        </div>

        <div class="card-body">

            <form
                method="POST"
                action="{{ route(
                    'usuarios.update',
                    $usuario->id
                ) }}">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">

                        Nombre

                    </label>

                    <input
                        type="text"
                        class="form-control
                        {{ auth()->user()->modo_oscuro
                        ? 'bg-dark text-white border-light'
                        : '' }}"
                        value="{{ $usuario->name }}
                        {{ $usuario->apellido }}"
                        disabled>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Correo

                    </label>

                    <input
                        type="text"
                        class="form-control
                        {{ auth()->user()->modo_oscuro
                        ? 'bg-dark text-white border-light'
                        : '' }}"
                        value="{{ $usuario->email }}"
                        disabled>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Rol

                    </label>

                    <select
                        name="rol_id"
                        class="form-select
                        {{ auth()->user()->modo_oscuro
                        ? 'bg-dark text-white border-light'
                        : '' }}">

                        @foreach(
                            $roles
                            as $rol
                        )

                        <option
                            value="{{ $rol->id }}"
                            @selected(
                                $usuario->rol_id
                                ==
                                $rol->id
                            )>

                            {{ $rol->nombre }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <button
                    class="btn btn-success">

                    Guardar cambios

                </button>

            </form>

        </div>

    </div>

</div>

</x-app-layout>
```
