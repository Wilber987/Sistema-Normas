<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ISOHub | Normas ISO Digitales</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-b from-sky-50 to-slate-50 text-slate-700">

<!-- HEADER -->
<header class="bg-white/80 backdrop-blur shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-sky-500 to-blue-600 text-white rounded-xl flex items-center justify-center font-bold text-lg">
                ISO
            </div>
            <span class="font-bold text-xl tracking-tight">ISOHub</span>
        </div>

        <nav class="flex items-center gap-6 text-sm font-medium">
            <a href="#beneficios" class="hover:text-blue-600 transition">Beneficios</a>
            <a href="#catalogo" class="hover:text-blue-600 transition">Catálogo</a>
            <a href="{{ route('login') }}"
               class="px-4 py-2 rounded-lg border border-blue-500 text-blue-600 hover:bg-blue-50 transition">
                Iniciar sesión
            </a>
            <a href="{{ route('register') }}"
               class="px-4 py-2 rounded-lg bg-gradient-to-r from-sky-500 to-blue-600 text-white shadow hover:opacity-90 transition">
                Registrarse
            </a>
        </nav>
    </div>
</header>

<!-- HERO -->
<section class="py-28">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <span class="inline-flex items-center gap-2 bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-sm font-medium mb-6">
            🔐 Acceso profesional certificado
        </span>

        <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">
            ISO Digital Hub<br class="hidden md:block">
            Donde Nacen las Reglas del Mundo
        </h1>

        <p class="text-lg text-slate-600 max-w-3xl mx-auto mb-10">
            ISOHub es la plataforma profesional para consultar, adquirir y gestionar
            normas internacionales con seguridad, versiones oficiales y control total.
        </p>

        <div class="flex justify-center gap-4">
            <a href="{{ route('register') }}"
               class="px-8 py-4 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white text-lg font-semibold shadow-lg hover:scale-105 transition">
                Crear cuenta gratis
            </a>
            <a href="#catalogo"
               class="px-8 py-4 rounded-xl bg-white shadow hover:bg-slate-100 transition">
                Explorar catálogo
            </a>
        </div>
    </div>
</section>

<!-- BENEFICIOS -->
<section id="beneficios" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">
            ¿Por qué elegir ISOHub?
        </h2>
        <p class="text-center text-slate-600 mb-16">
            Todo lo que un profesional necesita para trabajar con normas internacionales.
        </p>

        <div class="grid md:grid-cols-3 gap-10">
            <!-- Card -->
            <div class="p-8 rounded-2xl bg-slate-50 shadow hover:shadow-lg transition">
                <svg class="w-10 h-10 text-blue-600 mb-4" fill="none" stroke="currentColor" stroke-width="1.8"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 11c0-3.866-3.582-7-8-7m8 7c0-3.866 3.582-7 8-7m-8 7v4m0 4h.01"/>
                </svg>
                <h3 class="font-semibold text-xl mb-2">Acceso seguro</h3>
                <p class="text-sm text-slate-600">
                    Autenticación avanzada, sesiones protegidas y control total por usuario.
                </p>
            </div>

            <div class="p-8 rounded-2xl bg-slate-50 shadow hover:shadow-lg transition">
                <svg class="w-10 h-10 text-blue-600 mb-4" fill="none" stroke="currentColor" stroke-width="1.8"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12h6m-6 4h6m2 6H7a2 2 0 01-2-2V4a2 2 0 012-2h5l5 5v13a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="font-semibold text-xl mb-2">Documentos oficiales</h3>
                <p class="text-sm text-slate-600">
                    Normas actualizadas, versiones vigentes y respaldo institucional.
                </p>
            </div>

            <div class="p-8 rounded-2xl bg-slate-50 shadow hover:shadow-lg transition">
                <svg class="w-10 h-10 text-blue-600 mb-4" fill="none" stroke="currentColor" stroke-width="1.8"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 3h18v6H3V3zm0 12h18v6H3v-6z"/>
                </svg>
                <h3 class="font-semibold text-xl mb-2">Compra flexible</h3>
                <p class="text-sm text-slate-600">
                    Adquiere documentos individuales o paquetes según tu área profesional.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CATÁLOGO -->
<section id="catalogo" class="py-24 bg-gradient-to-b from-slate-100 to-white">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">
            Catálogo de normas ISO
        </h2>
        <p class="text-center text-slate-600 mb-14">
            Vista previa del catálogo. El acceso completo requiere registro.
        </p>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach ([
                ['ISO 9001:2015', 'Gestión de Calidad', '$89.99'],
                ['ISO 27001:2022', 'Seguridad de la Información', '$129.99'],
                ['ISO 14001:2015', 'Gestión Ambiental', '$94.99'],
            ] as [$nombre, $categoria, $precio])
                <div class="bg-white p-7 rounded-2xl shadow hover:shadow-xl transition">
                    <h3 class="font-semibold text-lg mb-1">{{ $nombre }}</h3>
                    <p class="text-sm text-slate-500 mb-4">{{ $categoria }}</p>

                    <div class="flex justify-between items-center">
                        <span class="text-xl font-bold text-blue-600">{{ $precio }}</span>
                        <span class="text-sm text-slate-400 flex items-center gap-1">
                            🔒 Restringido
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-14">
            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-2 px-10 py-4 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-semibold text-lg shadow hover:scale-105 transition">
                Acceder a todo el catálogo
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-slate-900 text-slate-300 py-12">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10 text-sm">
        <div>
            <h4 class="font-bold text-white mb-3">ISOHub</h4>
            <p>
                Plataforma profesional para la gestión y acceso a normas ISO internacionales.
            </p>
        </div>

        <div>
            <h4 class="font-bold text-white mb-3">Legal</h4>
            <ul class="space-y-2">
                <li><a href="#" class="hover:text-white">Términos</a></li>
                <li><a href="#" class="hover:text-white">Privacidad</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-bold text-white mb-3">Contacto</h4>
            <p>soporte@isohub.com</p>
        </div>
    </div>

    <div class="text-center text-xs text-slate-500 mt-10">
        © {{ date('Y') }} ISOHub. Todos los derechos reservados.
    </div>
</footer>

</body>
</html>
