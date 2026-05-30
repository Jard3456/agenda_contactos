<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Agenda de Contactos
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body
    class="bg-light">

    <div
        class="
        min-vh-100
        d-flex
        align-items-center
        justify-content-center
        bg-dark
        text-white">

        <div class="container">

            <div class="row align-items-center">

                <!-- TEXTO -->

                <div class="col-lg-6 mb-5">

                    <h1
                        class="
                        display-3
                        fw-bold">

                        Agenda de
                        Contactos

                    </h1>

                    <p
                        class="
                        fs-4
                        text-light">

                        Sistema de gestión
                        de contactos con:

                    </p>

                    <ul
                        class="
                        list-unstyled
                        fs-5">

                        <li>
                            ✅ Gestión de contactos
                        </li>

                        <li>
                            ✅ Categorías personalizadas
                        </li>

                        <li>
                            ✅ Papelera de reciclaje
                        </li>

                        <li>
                            ✅ Recuperación de contraseña
                        </li>

                        <li>
                            ✅ Modo oscuro
                        </li>

                    </ul>

                    <div
                        class="
                        d-flex
                        gap-3
                        mt-4">

                        <a
                            href="{{ route('login') }}"
                            class="
                            btn btn-primary
                            btn-lg">

                            Iniciar sesión

                        </a>

                        <a
                            href="{{ route('register') }}"
                            class="
                            btn btn-outline-light
                            btn-lg">

                            Registrarse

                        </a>

                    </div>

                </div>

                <!-- TARJETAS -->

                <div class="col-lg-6">

                    <div class="row g-4">

                        <div class="col-md-6">

                            <div
                                class="
                                card
                                shadow
                                border-0
                                h-100">

                                <div
                                    class="
                                    card-body
                                    text-center">

                                    <h1>

                                        👥

                                    </h1>

                                    <h5>

                                        Contactos

                                    </h5>

                                    <p>

                                        Guarda y organiza
                                        tus contactos.

                                    </p>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div
                                class="
                                card
                                shadow
                                border-0
                                h-100">

                                <div
                                    class="
                                    card-body
                                    text-center">

                                    <h1>

                                        🗂️

                                    </h1>

                                    <h5>

                                        Categorías

                                    </h5>

                                    <p>

                                        Organiza por
                                        familia, trabajo
                                        o amigos.

                                    </p>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div
                                class="
                                card
                                shadow
                                border-0
                                h-100">

                                <div
                                    class="
                                    card-body
                                    text-center">

                                    <h1>

                                        ♻️

                                    </h1>

                                    <h5>

                                        Papelera

                                    </h5>

                                    <p>

                                        Recupera contactos
                                        eliminados.

                                    </p>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div
                                class="
                                card
                                shadow
                                border-0
                                h-100">

                                <div
                                    class="
                                    card-body
                                    text-center">

                                    <h1>

                                        🌙

                                    </h1>

                                    <h5>

                                        Modo oscuro

                                    </h5>

                                    <p>

                                        Experiencia visual
                                        más cómoda.

                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
