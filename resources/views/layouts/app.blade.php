<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}">

    <title>
        Agenda de Contactos
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body
class="
@if(auth()->check()
&& auth()->user()->modo_oscuro)

bg-dark text-white

@endif
">

    @include('layouts.navigation')

    @isset($header)

        <header
            class="
            p-3 shadow

            @if(auth()->check()
            && auth()->user()->modo_oscuro)

            bg-secondary text-white

            @else

            bg-light

            @endif
            ">

            <div class="container">

                {{ $header }}

            </div>

        </header>

    @endisset

    <main class="container mt-4">

        {{ $slot }}

    </main>

</body>

</html>