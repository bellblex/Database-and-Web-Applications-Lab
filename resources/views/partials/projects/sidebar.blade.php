{{-- resources/views/partials/projects/sidebar.blade.php --}}

<aside class="hidden w-64 flex-shrink-0 flex-col border-r border-slate-200 bg-white px-6 py-8 
            md:sticky md:top-0 md:flex md:h-screen md:overflow-y-auto">
    
    <div class="text-2xl font-semibold text-slate-900"> <a href="{{ route('home') }}">Atlas</a></div>

    <nav class="mt-10 flex flex-col gap-1 text-sm font-medium text-slate-500">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100
                  {{ request()->routeIs('dashboard') ? 'bg-atlas-50 text-slate-900' : '' }}">
            @if (request()->routeIs('dashboard'))
                <span class="h-2 w-2 rounded-full bg-atlas-500"></span>
            @endif
            Dashboard
        </a>

        {{-- Projetos --}}
        <a href="{{ route('projects') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100
                  {{ request()->routeIs('projects*') ? 'bg-atlas-50 text-slate-900' : '' }}">
            @if (request()->routeIs('projects*'))
                <span class="h-2 w-2 rounded-full bg-atlas-500"></span>
            @endif
            Projetos
        </a>

        {{-- Calendário --}}
        <a href="#"
           class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100
                  {{ request()->routeIs('calendar*') ? 'bg-atlas-50 text-slate-900' : '' }}">
            @if (request()->routeIs('calendar*'))
                <span class="h-2 w-2 rounded-full bg-atlas-500"></span>
            @endif
            Calendário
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
<div class="mt-auto rounded-2xl bg-slate-100 p-4 text-sm text-slate-600">
    <p class="font-semibold text-slate-900">{{ $user->username }}</p>
    <p>Product Manager</p>

    <a href="{{ route('logout') }}"
       class="mt-3 inline-flex items-center text-xs font-semibold text-atlas-500 hover:text-atlas-900">
        Terminar sessão
    </a>

    {{-- About links --}}
    <div class="mt-6 border-t border-slate-300 pt-4 space-y-2 text-xs">

        <p class="font-semibold text-slate-700">Sobre o Atlas</p>
        <a href="{{ route('home') }}#produto">➤ Página Inicial</a>
        <a href="{{ route('home') }}#funcionalidades">➤ Funcionalidades</a>
        <a href="{{ route('home') }}#fluxo">➤ Fluxo de Trabalho</a>


    </div>
</div>

</aside>
