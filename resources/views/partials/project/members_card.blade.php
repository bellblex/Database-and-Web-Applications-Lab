<div class="rounded-2xl border border-slate-200 bg-white p-5">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-slate-900">Membros</h3>
            <p class="text-sm text-slate-500">{{ $members->count() }} pessoas na equipa</p>
        </div>
    </div>
    <ul class="mt-4 space-y-3 text-sm text-slate-600">
        @forelse ($members as $member)
            <li class="flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2">
                <span>{{ $member->username }}</span>
                <span class="text-xs uppercase text-slate-400">{{ $member->user_role }}</span>
            </li>
        @empty
            <li class="text-xs text-slate-400">Sem membros registados.</li>
        @endforelse
    </ul>
    <a href="{{ route('projects') }}" class="mt-4 inline-flex items-center rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-atlas-500 hover:text-atlas-500">Ver membros todos</a>
    <a href="{{ route('projects') }}" class="mt-4 inline-flex items-center rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-atlas-500 hover:text-atlas-500">Gerir membros</a>
</div>