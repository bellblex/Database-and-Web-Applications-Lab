@extends('layouts.dashboard')

@section('title', 'Atlas · Admin Dashboard')

@section('content')
<div class="flex min-h-screen">
    @include('partials.projects.sidebar', ['user' => auth()->user()])

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-6">
            <div>
                <h1 class="mt-1 text-3xl font-semibold text-slate-900">Admin Dashboard</h1>
            </div>
        </div>

        {{-- Statistics Cards --}}
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 mb-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">Total Projects</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['total_projects'] }}</p>
                <p class="text-xs text-slate-400">Total de projetos registados</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">Total Users</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['total_users'] }}</p>
                <p class="text-xs text-slate-400">Total de utilizadores registados</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">Admins</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $users->where('is_admin', 1)->count() }}</p>
                <p class="text-xs text-slate-400">Número de administradores</p>
            </div>
        </section>

        {{-- Users Table --}}
        <section class="rounded-2xl border border-slate-200 bg-white">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="text-xl font-semibold text-slate-900">All Users</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wide">
                        <tr>
                            <th class="px-6 py-3 text-left">Username</th>
                            <th class="px-6 py-3 text-left">Email</th>
                            <th class="px-6 py-3 text-left">Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($users as $user)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">{{ $user->username }}</td>
                                <td class="px-6 py-4">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold
                                        {{ $user->is_admin ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                        {{ $user->is_admin ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                        @if($users->isEmpty())
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-slate-500">No users found.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>
@endsection
