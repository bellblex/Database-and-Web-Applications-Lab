{{-- resources/views/partials/proj_card.blade.php --}}
@php
    $isCoordinator = $project->pivot?->user_role === 'coordinator';
@endphp

<a href="{{ route('projects.show', $project->project_id) }}" class="text-decoration-none text-reset">
    <div class="project-card card border-0 shadow-sm h-100">
        <div class="card-body d-flex flex-column">

            {{-- Header: Title + Badge --}}
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h5 class="fw-semibold mb-0 text-dark">
                    {{ $project->name }}
                </h5>

                @if ($isCoordinator)
                    <span class="role-badge">
                        <i class="bi bi-award-fill me-1"></i> Coord.
                    </span>
                @endif
            </div>

            {{-- Description --}}
            <p class="text-muted small mb-4 flex-grow-1 line-clamp-2">
                {{ $project->description }}
            </p>

            {{-- Footer: Creation date --}}
            <div class="d-flex align-items-center text-muted small mt-auto">
                <i class="bi bi-calendar-event me-1"></i>
                <span>{{ \Illuminate\Support\Carbon::parse($project->created_at)->format('d M Y') }}</span>
            </div>

        </div>
    </div>
</a>
<style>
    .project-card {
        background: #faf7ff;                    
        border-radius: 14px;
        transition: transform .15s ease, box-shadow .15s ease;
        border: 1px solid rgba(0, 0, 0, 0.04);
    }

    .project-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 22px rgba(0, 0, 0, 0.08);
    }

   .role-badge {
    background: #fff7d6;
    color: #8a6d00;
    padding: 6px 12px;          /* bigger */
    border-radius: 10px;        /* slightly rounder */
    font-size: 0.85rem;         /* bigger text */
    font-weight: 600;
    border: 1px solid #f3e5b1;
    display: inline-flex;
    align-items: center;
    gap: 6px;                  
}

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

</style>