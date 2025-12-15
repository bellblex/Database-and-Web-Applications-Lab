<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="user-id" content="{{ auth()->id() }}">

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
        <div class="min-h-screen">   {{-- Global flash message --}}
        @if (session('success'))
            <div class="fixed inset-x-0 top-4 z-50 flex justify-center px-4 sm:px-8 pointer-events-none">
                <div class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm w-full max-w-4xl pointer-events-auto">
                    <div class="flex items-center gap-2">
                        <i class="bi bi-check-circle-fill text-emerald-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>

                    <button
                        type="button"
                        onclick="this.closest('div').remove()"
                        class="text-emerald-700 hover:text-emerald-900 text-xs"
                    >
                        Fechar
                    </button>
                </div>
            </div>
        @endif
            @yield('content')
        </div>
      
        @stack('scripts')
    </body>
</html>
