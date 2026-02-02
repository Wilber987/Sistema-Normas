<x-layouts::app :title="__('Dashboard')">

    <div class="flex h-full w-full flex-col gap-8">

        <!-- HEADER -->
        <div>
            <h1 class="text-2xl font-bold text-zinc-800 dark:text-white">
                Bienvenido, {{ auth()->user()->name }} 👋
            </h1>
            <p class="text-zinc-500 dark:text-zinc-400">
                Accede a tus documentos normativos y gestiona tus compras
            </p>
        </div>
<img src="{{ asset('images/qr-pago.png') }}" class="w-48 mx-auto mb-2">
        <!-- MÉTRICAS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Documentos -->
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-zinc-500">Documentos adquiridos</p>
                        <p class="text-3xl font-bold text-zinc-800 dark:text-white">3</p>
                    </div>
                    <div class="h-12 w-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                        📄
                    </div>
                </div>
            </div>

            <!-- Pagos -->
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-zinc-500">Pagos pendientes</p>
                        <p class="text-3xl font-bold text-yellow-500">1</p>
                    </div>
                    <div class="h-12 w-12 rounded-lg bg-yellow-100 text-yellow-600 flex items-center justify-center">
                        💳
                    </div>
                </div>
            </div>

            <!-- Accesos -->
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-zinc-500">Accesos activos</p>
                        <p class="text-3xl font-bold text-green-600">2</p>
                    </div>
                    <div class="h-12 w-12 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                        🔓
                    </div>
                </div>
            </div>

        </div>

        <!-- ACCIONES RÁPIDAS -->
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
            <h2 class="text-lg font-semibold text-zinc-800 dark:text-white mb-4">
                Acciones rápidas
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="#"
                   class="flex items-center justify-between p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/40">
                    <span class="font-medium text-blue-700 dark:text-blue-400">
                        📚 Ver catálogo de documentos
                    </span>
                    →
                </a>

                <a href="#"
                   class="flex items-center justify-between p-4 rounded-lg bg-green-50 dark:bg-green-900/20 hover:bg-green-100 dark:hover:bg-green-900/40">
                    <span class="font-medium text-green-700 dark:text-green-400">
                        ✅ Mis documentos adquiridos
                    </span>
                    →
                </a>
            </div>
        </div>

    </div>

</x-layouts::app>
