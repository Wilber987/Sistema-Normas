<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-gradient-to-br from-sky-100 via-blue-100 to-blue-200">

<div class="min-h-screen flex items-center justify-center px-4">

    {{-- CONTENEDOR --}}
    <div class="w-full max-w-lg">

        {{-- TARJETA LOGIN / REGISTER --}}
        <div class="bg-white rounded-xl shadow-2xl border border-sky-100 overflow-hidden">

            {{ $slot }}

        </div>

        {{-- FOOTER --}}
        <p class="text-center text-xs text-gray-500 mt-4">
            © {{ date('Y') }} ISOHub. Todos los derechos reservados.
        </p>

    </div>

</div>

@fluxScripts
</body>
</html>
