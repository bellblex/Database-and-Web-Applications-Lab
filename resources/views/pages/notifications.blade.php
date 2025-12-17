@extends('layouts.dashboard')

@section('title', 'Atlas · Notifications')

@section('content')
<div class="flex min-h-screen">

    @include('partials.sidebar', ['user' => $user])

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">

        <div class="mb-10">
            <p class="text-sm text-slate-500">Todas as notificações </p>
                <h1 class="text-3xl font-semibold text-slate-900">
                    Notificações
                </h1>
        </div>

        @if ($notifications->isEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500">
                You have no notifications.
            </div>
        @else
           <ul id="notifications-list" class="space-y-3">
                @foreach ($notifications as $notification)
                    @include('partials.notification_card', ['notification' => $notification])
                @endforeach
            </ul>
        @endif

    </main>
</div>
@endsection
