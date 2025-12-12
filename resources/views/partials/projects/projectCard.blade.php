@props(['project'])

@php
    $isFavorite = $project['is_favorite'] ?? false;
    $isCoordinator = $project['is_coordinator'] ?? false;
@endphp

<div class="relative rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

    {{-- CLICKABLE CARD --}}
    <a href="{{ route('projects.show', $project['id']) }}"
       class="block p-6 rounded-3xl">

        @if ($isCoordinator)
            <span class="absolute right-4 top-4 inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-1 text-[10px] font-semibold text-amber-700 border border-amber-300">
                <i class="bi bi-award-fill text-amber-600"></i> Coord.
            </span>
        @endif

        <div class="space-y-4">

            <p class="text-lg font-semibold text-slate-900">
                {{ $project['name'] }}
            </p>

            <p class="text-sm text-slate-500">
                {{ $project['description'] }}
            </p>

            <div>
                <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <span>Progresso</span>
                    <span>{{ $project['progress'] }}%</span>
                </div>

                <div class="mt-2 h-2 rounded-full bg-slate-100">
                    <div class="h-2 rounded-full bg-atlas-500" style="width: {{ $project['progress'] }}%"></div>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-slate-500">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-calendar3"></i>
                        {{ $project['date'] }}
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <i class="bi bi-people-fill"></i>
                        {{ $project['members'] }} membros
                    </span>
                </div>
            </div>

        </div>
    </a>

    <button
        type="button"
        class="favorite-btn absolute bottom-4 right-6"
        data-project-id="{{ $project['id'] }}"
    >
        @if($isFavorite)
            <i class="bi bi-heart-fill text-pink-500 text-xl"></i>
        @else
            <i class="bi bi-heart text-slate-400 text-xl"></i>
        @endif
    </button>

</div>
