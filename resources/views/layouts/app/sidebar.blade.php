<flux:sidebar sticky collapsible="mobile"
    class="border-e border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">

    <!-- LOGO -->
    <flux:sidebar.header>
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-2">
            <div class="h-10 w-10 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold">
                IH
            </div>
            <span class="text-lg font-bold text-zinc-800 dark:text-white">
                ISOHub
            </span>
        </a>

        <flux:sidebar.collapse class="lg:hidden" />
    </flux:sidebar.header>

    <flux:sidebar.nav>
        <flux:sidebar.group heading="Plataforma">

            <flux:sidebar.item
            icon="home"
            :href="route('dashboard.inicio')"
            :current="request()->routeIs('dashboard.inicio')"
            wire:navigate>
            Inicio
            </flux:sidebar.item>

            <flux:sidebar.item
            icon="book-open"
            :href="route('catalogo')"
            :current="request()->routeIs('catalogo')"
            wire:navigate>
            Catálogo de documentos
            </flux:sidebar.item>

            <flux:sidebar.item
            icon="check-circle"
            :href="route('dashboard.mis-documentos')"
            :current="request()->routeIs('dashboard.mis-documentos')"
            wire:navigate>
            Mis documentos
            </flux:sidebar.item>

            <flux:sidebar.item
            icon="credit-card"
            :href="route('dashboard.historial-pagos')"
            :current="request()->routeIs('dashboard.historial-pagos')"
            wire:navigate>
            Historial de pagos
            </flux:sidebar.item>

            <flux:sidebar.item
            icon="user"
            :href="route('dashboard.perfil')"
            :current="request()->routeIs('dashboard.perfil')"
            wire:navigate>
            Perfil
            </flux:sidebar.item>

        </flux:sidebar.group>
    </flux:sidebar.nav>

    <flux:spacer />

    <!-- LOGOUT -->
    <flux:sidebar.nav>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <flux:sidebar.item
                as="button"
                type="submit"
                icon="arrow-right-start-on-rectangle"
                class="text-red-600">
                Cerrar sesión
            </flux:sidebar.item>
        </form>
    </flux:sidebar.nav>

</flux:sidebar>
