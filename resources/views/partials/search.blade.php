 {{-- Search --}}
 @php
                $sortLabels = [
                    'name' => 'Nome',
                    'status' => 'Estado',
                    'priority' => 'Prioridade',
                    'due_at' => 'Data limite',
                    'created_at' => 'Data de criação',
                    'responsible' => 'Responsável',
                    'assignee' => 'Executante',
                ];
            @endphp
            <form method="GET" data-task-sort-form class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <input
                        type="text"
                        name="search_all"
                        value="{{ request('search_all') }}"
                        placeholder="Pesquisar..."
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700
                               placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-atlas-500 sm:w-64"
                    >
                    <select
                        name="sort_all"
                        class="h-12 rounded-2xl border border-slate-200 bg-white px-4 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-atlas-500"
                    >
                        @foreach ($taskSortOptions as $option)
                            <option value="{{ $option }}" @selected(($taskSortField ?? 'due_at') === $option)>
                                {{ $sortLabels[$option] ?? ucfirst($option) }}
                            </option>
                        @endforeach
                    </select>
                    <select
                        name="sort_dir"
                        class="h-12 rounded-2xl border border-slate-200 bg-white px-3 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-atlas-500"
                    >
                        <option value="asc" @selected(($taskSortDirection ?? 'asc') === 'asc')>Asc</option>
                        <option value="desc" @selected(($taskSortDirection ?? 'asc') === 'desc')>Desc</option>
                    </select>
                </div>
            </form>