<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex">

    <!-- SIDEBAR -->
    @include('layouts.app.sidebar')

    <!-- CONTENIDO -->
    <main class="flex-1 p-8">
        @yield('content')
    </main>

</body>
</html>
