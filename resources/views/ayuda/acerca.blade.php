<x-app-layout>

<div class="container mt-4">

    <div class="card shadow
    {{ auth()->user()->modo_oscuro
    ? 'bg-secondary text-white'
    : '' }}">

        <div class="card-header">
            Acerca de Agenda de Contactos
        </div>

        <div class="card-body text-center">

            <h1>
                📇 Agenda de Contactos
            </h1>

            <hr>

            <h5>
                Sistema de gestión de contactos
            </h5>

            <p>
                Proyecto desarrollado para la clase
                de Sistemas Operativos.
            </p>

            <hr>

            <p>

                <strong>Versión:</strong>

                1.0

            </p>

            <p>

                <strong>Desarrollador:</strong>

                José Rodriguez

            </p>

            <p>

                <strong>Tecnologías:</strong>

                Laravel, PHP, MySQL, Bootstrap

            </p>

        </div>

    </div>

</div>

</x-app-layout>