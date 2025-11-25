 {{-- Search --}}
                    <form method="GET"
                          class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center sm:justify-end">
                        <input type="hidden" name="view" value="mine">

                        <input
                            type="text"
                            name="search_mine"
                            value="{{ request('search_mine') }}"
                            placeholder="Pesquisar..."
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700
                                   placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-atlas-500 sm:w-80"
                        >

                        <button type="submit"
                                class="h-12 rounded-2xl bg-slate-900 px-4 text-sm font-semibold text-white">
                            Pesquisar
                        </button>
                    </form>