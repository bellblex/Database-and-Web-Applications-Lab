@extends('layouts.dashboard')

@section('title', 'Atlas · Perfil')

@section('content')

<div class="flex min-h-screen">
    @include('partials.sidebar', ['user' => $user])

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">

        @include('partials.profile.profile_header', [
            'user' => $user,
            'stats' => $stats,
            'joinedAt' => $joinedAt
        ])

        @include('partials.profile.profile_info', [
            'user' => $user,
            'joinedAt' => $joinedAt
        ])

        @include('partials.profile.recent_projects', [
            'recentProjects' => $recentProjects
        ])

        {{-- PROFILE MODAL --}}
        @include('partials.modals.profile_modal', [
            'user' => $user,
            'profilePicUrl' => $profilePicUrl,
            'defaultProfilePicUrl' => $defaultProfilePicUrl,
            'canRemoveProfilePic' => $canRemoveProfilePic,
            'showPasswordFields' => $showPasswordFields
        ])
        @include('partials.profile.profile_delete_confirmation')

    </main>
</div>

@endsection
