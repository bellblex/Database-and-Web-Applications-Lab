{{-- resources/views/partials/projects/sidebar.blade.php --}}

<aside class="hidden w-64 flex-shrink-0 flex-col border-r border-slate-200 bg-white px-6 py-8 
            md:sticky md:top-0 md:flex md:h-screen md:overflow-y-auto">
    
    <div class="text-3xl font-semibold text-slate-900">
        <a href="{{ route('home') }}">Atlas</a>
    </div>

    <div class="mt-4 flex-1 flex flex-col">
        <nav class="flex flex-1 flex-col justify-center gap-1 text-sm font-medium text-slate-500">

            {{-- Admin dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100
                      {{ request()->routeIs('admin.dashboard') ? 'bg-atlas-50 text-slate-900' : '' }}">
                @if (request()->routeIs('admin.dashboard'))
                    <span class="h-2 w-2 rounded-full bg-atlas-500"></span>
                @endif
                Dashboard
            </a>

            {{-- Notificações --}}
            <a href="#"
               class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100
                      {{ request()->routeIs('notifications*') ? 'bg-atlas-50 text-slate-900' : '' }}">
                @if (request()->routeIs('notifications*'))
                    <span class="h-2 w-2 rounded-full bg-atlas-500"></span>
                @endif
                Notificações
            </a>
        </nav>
    </div>

    {{-- footer --}}
    <div class="mt-4 rounded-2xl bg-slate-100 p-4 text-sm text-slate-600 flex flex-col gap-2">
        <p class="font-semibold text-slate-900">{{ $user->username }}</p>

        <a class="mt-1 inline-flex items-center text-xs font-semibold text-atlas-500 hover:text-atlas-900">
            Perfil &amp; Definições
        </a>

        <a href="{{ route('logout') }}"
           class="mt-1 inline-flex items-center text-xs font-semibold text-atlas-500 hover:text-atlas-900">
            Terminar sessão
        </a>

        <div class="mt-4 border-t border-slate-300 pt-3 space-y-1.5 text-xs">
            <p class="font-semibold text-slate-700">Sobre o Atlas</p>
            <a href="{{ route('home') }}" class="block text-slate-500 hover:text-slate-900 transition">
                ➤ Homepage
            </a>
            <a href="{{ route('about') }}" class="block text-slate-500 hover:text-slate-900 transition">
                ➤ About us
            </a>
            <a href="{{ route('features') }}" class="block text-slate-500 hover:text-slate-900 transition">
                ➤ Main features
            </a>
            <a href="{{ route('contact') }}" class="block text-slate-500 hover:text-slate-900 transition">
                ➤ Contact
            </a>
        </div>
    </div>

</aside>
