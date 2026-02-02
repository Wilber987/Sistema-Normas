<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - ISOHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-100 min-h-screen">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    @include('layouts.app.sidebar')

    {{-- CONTENIDO --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

</div>

</body>
</html>
