<x-app-layout>

    <div class="container mt-4">

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        <div class="card shadow
        {{ auth()->user()->modo_oscuro
            ? 'bg-secondary text-white'
            : '' }}">

            <div class="card-header">
                Lista de categorías
            </div>

            <div class="card-body">

                <table class="table table-bordered
                    @if(auth()->user()->modo_oscuro)
                        table-dark
                    @endif">

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Color</th>
                            <th>Ícono</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($categorias as $categoria)

                            <tr>

                                <td>
                                    {{ $categoria->id }}
                                </td>

                                <td>
                                    {{ $categoria->nombre }}
                                </td>

                                <td>

                                    <span
                                        style="
                                            background:
                                            {{ $categoria->color }};
                                            padding:10px;
                                            border-radius:5px;
                                            display:inline-block;
                                            width:50px;
                                        ">
                                    </span>

                                </td>

                                <td>
                                    {{ $categoria->icono }}
                                </td>
                                <td>

    <a
        href="{{ route(
            'categorias.edit',
            $categoria->id
        ) }}"
        class="btn btn-warning btn-sm">

        Editar

    </a>

    <form
        action="{{ route(
            'categorias.destroy',
            $categoria->id
        ) }}"
        method="POST"
        style="display:inline;">

        @csrf
        @method('DELETE')

        <button
            class="btn btn-danger btn-sm"
            onclick="return confirm(
                '¿Eliminar categoría?'
            )">

            Eliminar

        </button>

    </form>

</td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5">
                                    No hay categorías
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>