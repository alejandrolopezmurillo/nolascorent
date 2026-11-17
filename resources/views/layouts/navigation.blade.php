<!-- Mobile Slide-over Sidebar Drawer & Backdrop Overlay -->
<div x-show="sidebarOpen"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-xs lg:hidden"
     @click="sidebarOpen = false"
     style="display: none;"></div>

<div x-show="sidebarOpen"
     x-transition:enter="transition ease-in-out duration-300 transform"
     x-transition:enter-start="-translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in-out duration-300 transform"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="-translate-x-full"
     class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-white flex flex-col lg:hidden shadow-2xl"
     style="display: none;">
    <!-- Mobile Drawer Header -->
    <div class="p-4 flex items-center justify-between border-b border-slate-800">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-decoration-none" @click="sidebarOpen = false">
            <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-600 text-white shadow-xs">
                <i class="fa-solid fa-city text-sm"></i>
            </div>
            <div>
                <span class="heading-font font-bold text-lg text-white tracking-tight">
                    Nolasco<span class="text-indigo-400">rent</span>
                </span>
                <div class="text-slate-400 uppercase tracking-wider font-semibold whitespace-nowrap" style="font-size: 0.62rem;">
                    <x-tr es="Gestión de Rentas" en="Rent management" />
                </div>
            </div>
        </a>
        <button type="button" @click="sidebarOpen = false" class="text-slate-400 hover:text-white p-2 rounded-lg hover:bg-slate-800 transition">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>
    </div>

    <!-- Mobile Drawer Nav Links -->
    <nav class="flex-1 overflow-y-auto p-4 space-y-1">
        <a href="{{ route('dashboard') }}" @click="sidebarOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-gauge-high w-5 text-center {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
            <span><x-tr es="Dashboard" en="Dashboard" /></span>
        </a>

        <a href="{{ route('properties.index') }}" @click="sidebarOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('properties.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-building w-5 text-center {{ request()->routeIs('properties.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Propiedades' : 'Properties'">Propiedades</span>
        </a>

        <a href="{{ route('tenants.index') }}" @click="sidebarOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('tenants.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-users w-5 text-center {{ request()->routeIs('tenants.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Inquilinos' : 'Tenants'">Inquilinos</span>
        </a>

        <a href="{{ route('leases.index') }}" @click="sidebarOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('leases.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-file-signature w-5 text-center {{ request()->routeIs('leases.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Contratos' : 'Leases'">Contratos</span>
        </a>

        <a href="{{ route('payments.index') }}" @click="sidebarOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('payments.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-money-bill-wave w-5 text-center {{ request()->routeIs('payments.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Pagos' : 'Payments'">Pagos</span>
        </a>

        <a href="{{ route('expenses.index') }}" @click="sidebarOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('expenses.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-receipt w-5 text-center {{ request()->routeIs('expenses.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Gastos' : 'Expenses'">Gastos</span>
        </a>

        <a href="{{ route('documents.index') }}" @click="sidebarOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('documents.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-file-pdf w-5 text-center {{ request()->routeIs('documents.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Documentos' : 'Documents'">Documentos</span>
        </a>

        <a href="{{ route('maintenance.index') }}" @click="sidebarOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('maintenance.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-screwdriver-wrench w-5 text-center {{ request()->routeIs('maintenance.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Mantenimiento' : 'Maintenance'">Mantenimiento</span>
        </a>

        <a href="{{ route('reports.index') }}" @click="sidebarOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('reports.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-chart-pie w-5 text-center {{ request()->routeIs('reports.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Reportes' : 'Reports'">Reportes</span>
        </a>

        @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.owners.index') }}" @click="sidebarOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('admin.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-user-shield w-5 text-center {{ request()->routeIs('admin.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Propietarios' : 'Owners'">Propietarios</span>
        </a>
        @endif
    </nav>

    <!-- Mobile Drawer Footer -->
    <div class="p-4 border-t border-slate-800 bg-slate-950/40">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center font-bold text-xs text-white">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
                <div class="text-xs text-slate-300 truncate" style="max-width: 140px;">
                    {{ Auth::user()->name }}
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-slate-400 hover:text-rose-400 p-2 text-sm transition" title="Log Out">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Desktop Permanent Sidebar -->
<aside class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 lg:w-64 lg:flex lg:flex-col bg-slate-900 text-white shadow-lg border-r border-slate-800">
    <!-- Desktop Brand Header -->
    <div class="p-5 flex items-center gap-3 border-b border-slate-800/80">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-decoration-none">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-600 text-white shadow-sm">
                <i class="fa-solid fa-city text-base"></i>
            </div>
            <div>
                <span class="heading-font font-bold text-xl text-white tracking-tight">
                    Nolasco<span class="text-indigo-400">rent</span>
                </span>
                <div class="text-slate-400 uppercase tracking-wider font-semibold whitespace-nowrap" style="font-size: 0.65rem;">
                    <x-tr es="Gestión de Rentas" en="Rent management" />
                </div>
            </div>
        </a>
    </div>

    <!-- Desktop Navigation Menu -->
    <nav class="flex-1 overflow-y-auto px-4 py-3 space-y-1.5">
        <div class="text-slate-400 uppercase tracking-wider font-bold px-3 py-1 text-xs" style="font-size: 0.68rem;" x-text="currentLang === 'es' ? 'Módulos Principales' : 'Main Modules'">
            Módulos Principales
        </div>

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-gauge-high w-5 text-center {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
            <span><x-tr es="Dashboard" en="Dashboard" /></span>
        </a>

        <a href="{{ route('properties.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('properties.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-building w-5 text-center {{ request()->routeIs('properties.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Propiedades' : 'Properties'">Propiedades</span>
        </a>

        <a href="{{ route('tenants.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('tenants.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-users w-5 text-center {{ request()->routeIs('tenants.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Inquilinos' : 'Tenants'">Inquilinos</span>
        </a>

        <a href="{{ route('leases.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('leases.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-file-signature w-5 text-center {{ request()->routeIs('leases.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Contratos' : 'Leases'">Contratos</span>
        </a>

        <a href="{{ route('payments.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('payments.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-money-bill-wave w-5 text-center {{ request()->routeIs('payments.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Pagos' : 'Payments'">Pagos</span>
        </a>

        <a href="{{ route('expenses.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('expenses.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-receipt w-5 text-center {{ request()->routeIs('expenses.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Gastos' : 'Expenses'">Gastos</span>
        </a>

        <a href="{{ route('documents.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('documents.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-file-pdf w-5 text-center {{ request()->routeIs('documents.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Documentos' : 'Documents'">Documentos</span>
        </a>

        <a href="{{ route('maintenance.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('maintenance.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-screwdriver-wrench w-5 text-center {{ request()->routeIs('maintenance.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Mantenimiento' : 'Maintenance'">Mantenimiento</span>
        </a>

        <a href="{{ route('reports.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('reports.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-chart-pie w-5 text-center {{ request()->routeIs('reports.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Reportes' : 'Reports'">Reportes</span>
        </a>

        @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.owners.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition text-decoration-none {{ request()->routeIs('admin.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fa-solid fa-user-shield w-5 text-center {{ request()->routeIs('admin.*') ? 'text-white' : 'text-slate-400' }}"></i>
            <span x-text="currentLang === 'es' ? 'Propietarios' : 'Owners'">Propietarios</span>
        </a>
        @endif
    </nav>

    <!-- Desktop Sidebar Footer / User Profile Card -->
    <div class="p-4 border-t border-slate-800 bg-slate-950/40">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-xs text-white shadow-xs">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
                <div class="text-xs truncate" style="max-width: 120px;">
                    <div class="font-semibold text-slate-200 truncate">{{ Auth::user()->name }}</div>
                    <div class="text-slate-400 text-xs truncate" style="font-size: 0.7rem;">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-slate-400 hover:text-rose-400 p-2 text-sm transition rounded-lg hover:bg-slate-800" :title="currentLang === 'es' ? 'Cerrar Sesión' : 'Log Out'">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

