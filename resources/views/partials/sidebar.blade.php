{{-- partials/sidebar.blade.php --}}
@props(['user'])

<aside class="hidden w-64 flex-shrink-0 flex-col border-r border-slate-200 bg-white px-6 py-8 
            md:sticky md:top-0 md:flex md:h-screen md:overflow-y-auto">

    <div class="text-2xl font-semibold text-slate-900">Atlas</div>

    <nav class="mt-10 flex flex-col gap-1 text-sm font-medium text-slate-500">

        <a href="{{ route('home') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100
                  @if(request()->routeIs('home')) bg-atlas-50 text-slate-900 @endif">
            Dashboard
        </a>

        <a href="{{ route('projects') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100
                  @if(request()->routeIs('projects')) bg-atlas-50 text-slate-900 @endif">
            <span class="h-2 w-2 rounded-full bg-atlas-500"></span> Projetos
        </a>

        <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Tarefas</a>
        <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Equipa</a>
        <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Calendário</a>
        <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Analytics</a>
        <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Configurações</a>
    </nav>

    <div class="mt-auto rounded-2xl bg-slate-100 p-4 text-sm text-slate-600">
        <p class="font-semibold text-slate-900">{{ $user->username }}</p>
        <p>Product Manager</p>

        <a href="{{ route('logout') }}"
           class="mt-3 inline-flex items-center text-xs font-semibold text-atlas-500 hover:text-atlas-900">
            Terminar sessão
        </a>
    </div>
</aside>
