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
                <i class="bi bi-award-fill text-amber-600"></i> Cord.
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

    <div class="flex items-center justify-end gap-2 px-6 pb-4">
        <a href="{{ route('projects.forum', $project['id']) }}"
           class="inline-flex items-center gap-2 rounded-xl border border-atlas-200 px-3 py-2 text-xs font-semibold text-atlas-600 hover:bg-atlas-50">
            <i class="bi bi-chat-left-text"></i>
            Fórum
        </a>

        <button
            type="button"
            class="favorite-btn inline-flex items-center gap-1 rounded-xl border border-pink-200 px-3 py-2 text-xs font-semibold text-pink-600 hover:bg-pink-50"
            data-project-id="{{ $project['id'] }}"
        >
            @if($isFavorite)
                <i class="bi bi-heart-fill text-pink-500 text-lg"></i>
                <span>Favorito</span>
            @else
                <i class="bi bi-heart text-slate-400 text-lg"></i>
                <span>Favoritar</span>
            @endif
        </button>

        @if (!$isArchived && $isCoordinator)
            <form method="POST"
                  action="{{ route('projects.archive', $project['id']) }}">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="bi bi-archive"></i>
                    Arquivar
                </button>
            </form>
        @elseif ($isArchived && $isCoordinator && $archivedView)
            <form method="POST"
                  action="{{ route('projects.unarchive', $project['id']) }}">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Desarquivar
                </button>
            </form>
        @endif
    </div>

</div>
