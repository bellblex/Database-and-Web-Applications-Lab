@extends('layouts.dashboard')

@section('title', 'Atlas · Notifications')

@section('content')
<div class="flex min-h-screen">

    {{-- Sidebar --}}
    @include('partials.sidebar', ['user' => $user])

    {{-- Main --}}
    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">

        <h1 class="text-2xl font-semibold text-slate-900 mb-6">
            Notifications
        </h1>

        @if ($notifications->isEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">
                You have no notifications.
            </div>
        @else
           <ul class="space-y-3">
                @foreach ($notifications as $notification)
                    @include('partials.notification_card', [
                        'notification' => $notification,
                        'user' => $user
                    ])                
                @endforeach
            </ul>
        @endif

    </main>
</div>
@endsection
