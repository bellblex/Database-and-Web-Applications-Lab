@extends('layouts.dashboard')

@section('title', 'Atlas · Calendar')

@section('content')
<div class="flex h-screen overflow-hidden">

    @include('partials.sidebar', ['user' => $user])

    <main class="flex-1 flex flex-col min-h-0 px-4 py-6 sm:px-8 lg:px-12">
        {{-- Header / filters take only their natural height --}}
        <div class="mb-4">
            <p class="text-sm text-slate-500">View your tasks by project</p>
            <h1 class="text-3xl font-semibold text-slate-900">Calendar</h1>
        </div>

        <section class="mb-4 rounded-2xl border border-slate-200 bg-white p-4">
            <h2 class="text-lg font-semibold text-slate-800 mb-3">Filter projects</h2>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @for ($i = 1; $i <= 6; $i++)
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-4 py-3 hover:bg-slate-50">
                        <input type="checkbox" class="h-4 w-4 rounded border-slate-300 text-atlas-500 focus:ring-atlas-500" data-project-id="{{ $i }}">
                        <span class="text-sm font-medium text-slate-700">Project {{ $i }}</span>
                    </label>
                @endfor
            </div>
        </section>

        {{-- Calendar fills the remaining space --}}
        <section class="flex-1 min-h-0 rounded-2xl border border-slate-200 bg-white p-3">
            <div id="calendar" class="h-full"></div>
        </section>
    </main>
</div>
@endsection
