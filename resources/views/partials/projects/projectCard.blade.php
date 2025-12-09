@props(['project'])

@php
    $isFavorite = $project['is_favorite'] ?? false;
@endphp
<div class="relative rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg p-6">

    <a href="{{ route('projects.show', $project['id']) }}" 
       class="absolute inset-0 z-0"></a>

    <div class="relative z-10 space-y-4">

        <div class="flex items-center justify-between">
            <p class="text-lg font-semibold text-slate-900">
                {{ $project['name'] }}
            </p>

            {{-- HEART BUTTON --}}
            <button 
                type="button"
                class="favorite-btn z-20"
                data-project-id="{{ $project['id'] }}"
            >
                @if($isFavorite)
                    <i class="bi bi-heart-fill text-pink-500 text-xl"></i>
                @else
                    <i class="bi bi-heart text-slate-400 text-xl"></i>
                @endif
            </button>
        </div>

        <p class="text-sm text-slate-500">{{ $project['description'] }}</p>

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
            <div class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                {{ $project['status'] }}
            </div>

            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1">
                    <i class="bi bi-calendar3 h-4"></i>
                    {{ $project['date'] }}
                </span>
                <span class="inline-flex items-center gap-1">
                    <i class="bi bi-people-fill h-4"></i>
                    {{ $project['members'] }} membros
                </span>
            </div>
        </div>

    </div>
</div>
