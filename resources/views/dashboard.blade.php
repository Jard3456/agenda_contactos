<x-app-layout>

<div class="container mt-4">

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card shadow text-center
            {{ auth()->user()->modo_oscuro
            ? 'bg-secondary text-white'
            : '' }}">

                <div class="card-body">

                    <h5>
                         Contactos
                    </h5>

                    <h1>
                        {{ $totalContactos }}
                    </h1>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow text-center
            {{ auth()->user()->modo_oscuro
            ? 'bg-secondary text-white'
            : '' }}">

                <div class="card-body">

                    <h5>
                         Categorías
                    </h5>

                    <h1>
                        {{ $totalCategorias }}
                    </h1>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow text-center
            {{ auth()->user()->modo_oscuro
            ? 'bg-secondary text-white'
            : '' }}">

                <div class="card-body">

                    <h5>
                         Papelera
                    </h5>

                    <h1>
                        {{ $contactosEliminados }}
                    </h1>

                </div>

            </div>

        </div>

    </div>

    <div class="card shadow mt-4
    {{ auth()->user()->modo_oscuro
    ? 'bg-secondary text-white'
    : '' }}">

        <div class="card-body">

            <h3>
                Bienvenido a Agenda de Contactos
            </h3>

            <hr>

            <h5>
                Hola,
                <strong>
                    {{ Auth::user()->name }}
                </strong>
            </h5>

            <p>
                Sistema de gestión de contactos.
            </p>

        </div>

    </div>

</div>

</x-app-layout>