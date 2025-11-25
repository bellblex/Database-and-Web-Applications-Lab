<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        @stack('styles')

        <!-- Scripts -->
        @stack('scripts')
    </head>
    <body>
        <main>
            <header>
                <h1><a href="{{ route('home') }}">Thingy!</a></h1>

                @auth
                    <nav class="user-nav">
                        <a href="{{ route('profile') }}">{{ Auth::user()->username }}</a>
                        <a class="button" href="{{ url('/logout') }}">Logout</a>
                    </nav>
                @endauth
            </header>

            <section id="content">
                @yield('content')
            </section>
        </main>
    </body>
</html>
