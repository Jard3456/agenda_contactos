<x-guest-layout>

<form
    method="POST"
    action="{{ route(
        'password.verificar'
    ) }}">

    @csrf

    <h2 class="text-xl mb-4">

        Recuperar contraseña

    </h2>

    <div>

        <x-input-label
            for="email"
            value="Correo" />

        <x-text-input
            id="email"
            class="block mt-1 w-full"
            type="email"
            name="email"
            required />

    </div>

    <div class="mt-4">

        <x-input-label
            for="respuesta_secreta"
            value="Respuesta secreta" />

        <x-text-input
            id="respuesta_secreta"
            class="block mt-1 w-full"
            type="text"
            name="respuesta_secreta"
            required />

    </div>

    <div class="mt-4">

        <x-input-label
            for="password"
            value="Nueva contraseña" />

        <x-text-input
            id="password"
            class="block mt-1 w-full"
            type="password"
            name="password"
            required />

    </div>

    <div class="mt-4">

        <x-input-label
            for="password_confirmation"
            value="Confirmar contraseña" />

        <x-text-input
            id="password_confirmation"
            class="block mt-1 w-full"
            type="password"
            name="password_confirmation"
            required />

    </div>

    <div class="mt-4">

        <button
            class="btn btn-primary">

            Recuperar contraseña

        </button>

    </div>

</form>

</x-guest-layout>