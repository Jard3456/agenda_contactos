
<x-app-layout>

<div class="container mt-4">

    <div class="card shadow
        {{ auth()->user()->modo_oscuro
            ? 'bg-secondary text-white'
            : '' }}">

        <div class="card-header">
            Crear contacto
        </div>

        <div class="card-body">

            <form
                action="{{ route('contactos.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nombre
                        </label>

                        <input
                            type="text"
                            name="nombre"
                            class="form-control
                            {{ auth()->user()->modo_oscuro ? 'bg-dark text-white border-light' : '' }}"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Apellido
                        </label>

                        <input
                            type="text"
                            name="apellido"
                            class="form-control
                            {{ auth()->user()->modo_oscuro ? 'bg-dark text-white border-light' : '' }}">

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Teléfono
                    </label>

                    <input
                        type="text"
                        name="telefono"
                        class="form-control
                        {{ auth()->user()->modo_oscuro ? 'bg-dark text-white border-light' : '' }}"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Correo
                    </label>

                    <input
                        type="email"
                        name="correo"
                        class="form-control
                        {{ auth()->user()->modo_oscuro ? 'bg-dark text-white border-light' : '' }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Dirección
                    </label>

                    <textarea
                        name="direccion"
                        class="form-control
                        {{ auth()->user()->modo_oscuro ? 'bg-dark text-white border-light' : '' }}"></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Fecha nacimiento
                    </label>

                    <input
                        type="date"
                        name="fecha_nacimiento"
                        class="form-control
                        {{ auth()->user()->modo_oscuro ? 'bg-dark text-white border-light' : '' }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Categoría
                    </label>

                    <select
                        name="categoria_id"
                        class="form-select
                        {{ auth()->user()->modo_oscuro ? 'bg-dark text-white border-light' : '' }}"
                        required>

                        <option value="">
                            Seleccione
                        </option>

                        @foreach($categorias as $categoria)

                            <option value="{{ $categoria->id }}">
                                {{ $categoria->nombre }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

    <label class="form-label">
        Foto
    </label>

    <div class="input-group">

        <label
            for="foto"
            class="btn btn-primary">

            Seleccionar imagen

        </label>

        <span
            id="nombreArchivo"
            class="form-control
            {{ auth()->user()->modo_oscuro
            ? 'bg-dark text-white border-light'
            : '' }}">

            Ningún archivo seleccionado

        </span>

    </div>

    <input
        type="file"
        id="foto"
        name="foto"
        class="d-none"
        accept="image/*">

</div>

                <button
                    type="submit"
                    class="btn btn-success">

                    Guardar contacto

                </button>

            </form>

        </div>

    </div>

</div>

</x-app-layout>
```
