@extends('layouts.dashboard')

@section('title', 'Atlas · Projetos')

@section('content')
    <div class="flex min-h-screen">
        @include('partials.sidebar', ['user' => $user])

        <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">
            @include('partials.projects.new_project_modal')

            <div class="flex flex-col gap-6">

                {{-- Header --}}
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Central de projetos</p>
                        <h1 class="text-3xl font-semibold text-slate-900">
                            Todos os projetos em andamento
                        </h1>
                    </div>

                    {{-- Create + Filters --}}
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <button
                            type="button"
                            data-open-modal="create-modal"
                            id="addMemberBtn"
                            class="inline-flex h-12 items-center justify-center rounded-2xl bg-atlas-500 px-6 text-sm font-semibold text-white transition hover:bg-atlas-900">
                            Adicionar projeto
                        </button>

                        <form id="project-filter-form" method="GET"
                              class="flex w-full flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">

                            <input type="hidden" name="status" value="{{ $filters['statusFilter'] }}" data-status-field>

                            <input
                                type="text"
                                name="search"
                                value="{{ $filters['search'] }}"
                                placeholder="Pesquisar projetos..."
                                data-project-search
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-atlas-500 sm:w-72"
                            >

                            <div class="flex gap-2 text-sm">
                                <select name="sort"
                                        class="h-12 rounded-2xl border border-slate-200 bg-white px-4 text-slate-700 focus:outline-none focus:ring-2 focus:ring-atlas-500">
                                    <option value="recent" @selected($filters['sort'] === 'recent')>Mais recente</option>
                                    <option value="oldest" @selected($filters['sort'] === 'oldest')>Mais antigos</option>
                                    <option value="progress" @selected($filters['sort'] === 'progress')>Maior progresso</option>
                                </select>

                                <button type="submit"
                                        class="h-12 rounded-2xl bg-slate-900 px-4 text-white">
                                    Filtrar
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif


                {{-- ------------------------------------
                    PROJECT GRID OR EMPTY STATE
                ------------------------------------- --}}
                <div id="projectsGrid" class="{{ $projects->isEmpty() ? 'hidden' : '' }}">
                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($projects as $project)
                            @include('partials.projects.projectCard', ['project' => $project])
                        @endforeach
                    </div>
                </div>

                <div id="emptyState" class="{{ $projects->isEmpty() ? '' : 'hidden' }}">
                    <div class="mt-12 flex flex-col items-center justify-center rounded-3xl border border-slate-200 bg-white py-16 text-center">
                        <h2 class="text-xl font-semibold text-slate-800">Ainda não há projetos</h2>

                        @if ($filters['search'])
                            <p class="mt-2 max-w-md text-sm text-slate-500">
                                Nenhum projeto corresponde à pesquisa "<strong>{{ $filters['search'] }}</strong>".
                                Tenta ajustar os filtros ou criar um novo projeto.
                            </p>
                        @else
                            <p class="mt-2 max-w-md text-sm text-slate-500">
                                Ainda não tens projetos associados. Clica em <strong>"Adicionar projeto"</strong> para criar o teu primeiro projeto!
                            </p>
                        @endif
                    </div>
                </div>

            </div>
        </main>
    </div>
@endsection

@push('scripts')
    <script>document.addEventListener("DOMContentLoaded", () => {

    const input = document.querySelector("[data-project-search]");
    const gridContainer = document.querySelector("#projectsGrid");
    const gridInner = document.querySelector("#projectsGrid .grid");
    const emptyState = document.querySelector("#emptyState");

    if (!input) return;

    let debounceId;

    input.addEventListener("input", () => {
        clearTimeout(debounceId);

        debounceId = setTimeout(() => {
            const query = input.value.trim();

            if (!query) {
                // Reset view
                emptyState.classList.add("hidden");
                gridContainer.classList.remove("hidden");
                return;
            }

            fetch(`/search/projects?search=${encodeURIComponent(query)}`, {
                headers: { "X-Requested-With": "XMLHttpRequest" }
            })
            .then(res => res.text())
            .then(html => {
                if (html.trim() === "") {
                    // No results
                    gridContainer.classList.add("hidden");
                    emptyState.classList.remove("hidden");
                } else {
                    emptyState.classList.add("hidden");
                    gridContainer.classList.remove("hidden");
                    gridInner.innerHTML = html;
                }
            });
        }, 300);
    });
});


    document.addEventListener('click', async function (e) {
        if (!e.target.closest('.favorite-btn')) return;

        const btn = e.target.closest('.favorite-btn');
        const projectId = btn.dataset.projectId;

        const res = await fetch(`/projects/${projectId}/favorite`, {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });

        const data = await res.json();

        if (data.success) {
            if (data.is_favorite) {
                btn.innerHTML = `<i class="bi bi-heart-fill text-pink-500 text-xl"></i>`;
            } else {
                btn.innerHTML = `<i class="bi bi-heart text-slate-400 text-xl"></i>`;
            }
        }
    });
</script>
@endpush
