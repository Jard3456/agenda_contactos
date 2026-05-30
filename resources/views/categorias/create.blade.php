<x-app-layout>

<div class="container mt-4">

    <div class="card shadow
        {{ auth()->user()->modo_oscuro
            ? 'bg-secondary text-white'
            : '' }}">

        <div class="card-header">
            Crear categoría
        </div>

        <div class="card-body">

            <form
                action="{{ route('categorias.store') }}"
                method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Nombre
                    </label>

                    <input
                        type="text"
                        name="nombre"
                        class="form-control
                        {{ auth()->user()->modo_oscuro
                        ? 'bg-dark text-white border-light'
                        : '' }}"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Color
                    </label>

                    <br>

                    <input
                        type="color"
                        name="color"
                        value="#000000"
                        style="
                            width:70px;
                            height:50px;
                            border:none;
                            cursor:pointer;
                        ">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Ícono
                    </label>

                    <input
                        type="text"
                        name="icono"
                        class="form-control
                        {{ auth()->user()->modo_oscuro
                        ? 'bg-dark text-white border-light'
                        : '' }}"
                        placeholder="Ej: 📁">

                </div>

                <button
                    type="submit"
                    class="btn btn-success">

                    Guardar categoría

                </button>

            </form>

        </div>

    </div>

</div>
<style>

.bg-dark::placeholder,
input.bg-dark::placeholder {

    color: rgba(255,255,255,0.75) !important;

}

textarea.bg-dark::placeholder {

    color: rgba(255,255,255,0.75) !important;

}

</style>
</x-app-layout>