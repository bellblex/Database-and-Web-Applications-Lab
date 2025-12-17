<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="user-id" content="{{ auth()->user()->user_id }}">

        <title>@yield('title', 'Atlas Dashboard')</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            atlas: {
                                50: '#f6f7fb',
                                500: '#724e90ff',
                                900: '#0c1120',
                            },
                        },
                        fontFamily: {
                            sans: ['"Instrument Sans"', 'ui-sans-serif', 'system-ui'],
                        },
                    },
                },
            };
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    
    <body class="bg-atlas-50 text-slate-900 antialiased">
        @include('partials.flash_toast')
        @include('partials.notification_toast')
        <div class="min-h-screen">   
            @php
                $currentRouteName = request()->route()?->getName();
                $helpTopics = config('help.topics');
                $helpTopic = $currentRouteName && isset($helpTopics[$currentRouteName])
                    ? $helpTopics[$currentRouteName]
                    : null;
            @endphp

            @include('partials.alerts.form_errors')
            @yield('content')
            @includeWhen($helpTopic, 'partials.help.contextual_help', ['topic' => $helpTopic])
        </div>
      
        @stack('scripts')
    </body>
</html>
