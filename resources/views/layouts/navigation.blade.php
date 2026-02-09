<link rel="stylesheet" href="{{ asset('css/navigation.css') }}">

<nav x-data="{ open: false }" class="bg-red-700 border-b border-red-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <x-application-logo class="block h-8 w-auto fill-current text-white" />
                    <span class="brand font-semibold text-white text-sm">
                        HOSPITAL
                    </span>
                </a>

                <div class="hidden sm:flex ml-12 gap-6 text-sm tracking-widest uppercase text-white">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white">
                        Inicio
                    </x-nav-link>

                    <x-nav-link :href="route('health.create')" :active="request()->routeIs('health.*')"
                        class="text-white">
                        Salud
                    </x-nav-link>

                    <x-nav-link :href="route('appointments.calendar')" :active="request()->routeIs('appointments.*')"
                        class="text-white">
                        Citas
                    </x-nav-link>

                    <x-nav-link :href="route('medications.index')" :active="request()->routeIs('medications.*')"
                        class="text-white">
                        Medicación
                    </x-nav-link>

                    <x-nav-link :href="route('health.history')" :active="request()->routeIs('health.history')"
                        class="text-white">
                        Historial
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center gap-2 text-sm tracking-widest uppercase text-white hover:text-gray-200 transition">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Salir
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="p-2 text-white hover:text-gray-200 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open }" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open }" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <div x-show="open" class="sm:hidden border-t border-red-800 bg-red-700">
        <div class="px-4 py-3 space-y-1 text-sm tracking-widest uppercase text-white">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Inicio
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('appointments.calendar')"
                :active="request()->routeIs('appointments.*')">
                Citas
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('health.history')">
                Historial
            </x-responsive-nav-link>
        </div>

        <div class="border-t border-red-800 px-4 py-3">
            <div class="text-sm font-semibold tracking-widest text-white">
                {{ Auth::user()->name }}
            </div>
            <div class="text-xs text-gray-200">
                {{ Auth::user()->email }}
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Perfil
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Salir
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>