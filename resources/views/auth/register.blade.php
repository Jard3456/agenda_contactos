<x-guest-layout>

    <form method="POST" action="{{ route('register') }}">

        @csrf

        <!-- Nombre -->

        <div>

            <x-input-label
                for="name"
                value="Nombre" />

            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name" />

            <x-input-error
                :messages="$errors->get('name')"
                class="mt-2" />

        </div>

        <!-- Apellido -->

        <div class="mt-4">

            <x-input-label
                for="apellido"
                value="Apellido" />

            <x-text-input
                id="apellido"
                class="block mt-1 w-full"
                type="text"
                name="apellido"
                :value="old('apellido')"
                required />

            <x-input-error
                :messages="$errors->get('apellido')"
                class="mt-2" />

        </div>

        <!-- Correo -->

        <div class="mt-4">

            <x-input-label
                for="email"
                value="Correo electrónico" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username" />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2" />

        </div>

        <!-- Contraseña -->

        <div class="mt-4">

            <x-input-label
                for="password"
                value="Contraseña" />

            <div class="input-group">

                <x-text-input
                    id="password"
                    class="form-control"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password" />

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="togglePassword()">

                    👁

                </button>

            </div>

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2" />

        </div>

        <!-- Pregunta secreta -->

        <div class="mt-4">

            <x-input-label
                for="pregunta_secreta"
                value="Pregunta secreta" />

            <select
                name="pregunta_secreta"
                id="pregunta_secreta"
                class="block mt-1 w-full border-gray-300 rounded-md"
                required>

                <option value="">
                    Seleccione una pregunta
                </option>

                <option value="Nombre de tu mascota">
                    Nombre de tu mascota
                </option>

                <option value="Ciudad de nacimiento">
                    Ciudad de nacimiento
                </option>

                <option value="Comida favorita">
                    Comida favorita
                </option>

            </select>

        </div>

        <!-- Respuesta secreta -->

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

            <x-input-error
                :messages="$errors->get('respuesta_secreta')"
                class="mt-2" />

        </div>

        <!-- Confirmar contraseña -->

        <div class="mt-4">

            <x-input-label
                for="password_confirmation"
                value="Confirmar contraseña" />

            <div class="input-group">

                <x-text-input
                    id="password_confirmation"
                    class="form-control"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password" />

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="togglePasswordConfirm()">

                    👁

                </button>

            </div>

            <x-input-error
                :messages="$errors->get(
                    'password_confirmation'
                )"
                class="mt-2" />

        </div>

        <!-- Botones -->

        <div
            class="
            flex
            items-center
            justify-end
            mt-4">

            <a
                class="
                underline
                text-sm
                text-gray-600
                hover:text-gray-900
                rounded-md
                focus:outline-none
                focus:ring-2
                focus:ring-offset-2
                focus:ring-indigo-500"
                href="{{ route('login') }}">

                ¿Ya tienes cuenta?

            </a>

            <x-primary-button
                class="ms-4">

                Registrarse

            </x-primary-button>

        </div>

    </form>

    <script>

        function togglePassword()
        {
            const password =
                document.getElementById(
                    'password'
                );

            password.type =
                password.type ===
                'password'
                ? 'text'
                : 'password';
        }

        function
        togglePasswordConfirm()
        {
            const password =
                document.getElementById(
                    'password_confirmation'
                );

            password.type =
                password.type ===
                'password'
                ? 'text'
                : 'password';
        }

    </script>

</x-guest-layout>

