{{-- resources/views/partials/projectCard.blade.php --}}
@props(['project'])

<a href="{{ route('projects.show', $project['id']) }}"
   class="rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

    <div class="space-y-4 p-6">

        {{-- Title & Description --}}
        <div>
            <p class="text-lg font-semibold text-slate-900">{{ $project['name'] }}</p>
            <p class="text-sm text-slate-500">{{ $project['description'] }}</p>
        </div>

        {{-- Progress --}}
        <div>
            <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wide text-slate-500">
                <span>Progresso</span>
                <span>{{ $project['progress'] }}%</span>
            </div>

            <div class="mt-2 h-2 rounded-full bg-slate-100">
                <div class="h-2 rounded-full bg-atlas-500" style="width: {{ $project['progress'] }}%"></div>
            </div>
        </div>

        {{-- Status, Date, Members --}}
        <div class="flex items-center justify-between text-xs text-slate-500">

            <div class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1">
                <span class="h-2 w-2 rounded-full {{ $project['status'] === 'Completed' ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                {{ $project['status'] }}
            </div>

            <div class="flex items-center gap-3">

                {{-- Date --}}
                <span class="inline-flex items-center gap-1">
                    <i class="bi bi-calendar3 h-4 w-4"></i>
                    {{ $project['date'] }}
                </span>

                {{-- Members --}}
                <span class="inline-flex items-center gap-1">
                    <i class="bi bi-people-fill h-4 w-4"></i>
                    {{ $project['members'] }} membros
                </span>

            </div>
        </div>
    </div>
</a>
