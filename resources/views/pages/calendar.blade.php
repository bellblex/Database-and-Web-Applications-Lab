@extends('layouts.dashboard')

@section('title', 'Atlas · Notifications')

@section('content')
<div class="flex min-h-screen">

    @include('partials.sidebar', ['user' => $user])

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">

        <div id="calendar"></div>

    </main>
</div>
@endsection
