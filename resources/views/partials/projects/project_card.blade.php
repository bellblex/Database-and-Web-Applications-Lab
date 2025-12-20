@props(['project', 'archivedView' => false])

@php
    $isFavorite = $project['is_favorite'] ?? false;
    $isCoordinator = $project['is_coordinator'] ?? false;
    $isArchived = $project['is_archived'] ?? false;
@endphp

<div class="relative rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

    {{-- CLICKABLE CARD --}}
    <a href="{{ route('projects.show', $project['id']) }}"
       class="block p-6 rounded-3xl">

        <div class="flex items-start justify-between gap-3 mb-2">
            <div class="flex flex-wrap gap-2">
                @if ($isArchived)
                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 text-[10px] font-semibold text-slate-700 border border-slate-300">
                        <i class="bi bi-archive"></i> Arquivado
                    </span>
                @endif
            </div>

            @if ($isCoordinator)
                <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-1 text-[10px] font-semibold text-amber-700 border border-amber-300">
                    <i class="bi bi-award-fill text-amber-600"></i> Cord.
                </span>
            @endif
        </div>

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

        <button
            type="button"
            class="favorite-btn inline-flex items-center justify-center rounded-full p-2 hover:bg-slate-100"
            data-project-id="{{ $project['id'] }}"
        >
            @if($isFavorite)
                <i class="bi bi-heart-fill text-pink-500 text-xl"></i>
            @else
                <i class="bi bi-heart text-slate-400 text-xl"></i>
            @endif
        </button>
    </div>

</div>
