@extends('layouts.dashboard')

@section('title', 'Atlas · Admin Projects')

@section('content')
<div class="flex min-h-screen">

    @include('partials.admin.admin_sidebar', ['user' => $user])

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">

        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-3xl font-semibold text-slate-900">
                Gestão de Projetos
            </h1>
        </div>

        {{-- Table --}}
        <section class="rounded-3xl border border-slate-200 bg-white">

            <div class="flex justify-between px-6 py-4 border-b border-slate-100">
                <h2 class="text-xl font-semibold text-slate-900">
                    Todos os projetos
                </h2>

                <input type="text"
                       placeholder="Pesquisar projetos..."
                       class="w-64 rounded-xl border px-4 py-2 text-sm text-slate-700">
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3 text-left">Nome</th>
                            <th class="px-6 py-3 text-left">Descrição</th>
                            <th class="px-6 py-3 text-left">Membros</th>
                            <th class="px-6 py-3 text-left">Criado em</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                            <tr class="cursor-pointer hover:bg-slate-50"
                                onclick="window.location='{{ route('admin.projects.show', $project['id']) }}'">
                                <td class="px-6 py-4 font-medium">
                                    {{ $project['name'] }}
                                </td>
                                <td class="px-6 py-4 text-slate-500 truncate max-w-sm">
                                    {{ $project['description'] }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $project['members'] }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $project['created_at'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    class="px-6 py-8 text-center text-slate-500">
                                    Nenhum projeto encontrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>
@endsection
