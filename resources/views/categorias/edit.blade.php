<x-app-layout>

    <div class="container mt-4">

        <div class="card shadow
        {{ auth()->user()->modo_oscuro
            ? 'bg-secondary text-white'
            : '' }}">

            <div class="card-header">
                Editar categoría
            </div>

            <div class="card-body">

                <form
                    action="{{ route(
                        'categorias.update',
                        $categoria->id
                    ) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            Nombre
                        </label>

                        <input
                            type="text"
                            name="nombre"
                            class="form-control"
                            value="{{ $categoria->nombre }}"
                            required>
                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Color
                        </label>

                        <input
                            type="color"
                            name="color"
                            class="form-control form-control-color"
                            value="{{ $categoria->color }}"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Ícono
                        </label>

                        <input
                            type="text"
                            name="icono"
                            class="form-control"
                            value="{{ $categoria->icono }}">
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Actualizar

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>