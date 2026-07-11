<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="{{ $metaDescription ?? config('app.name') }}">

        <title>{{ $title ?? config('app.name') }} — {{ config('app.name') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-surface">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="border-b border-border bg-white/80 backdrop-blur-md sticky top-16 z-40 dark:bg-surface-dark-secondary/80">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                        <h1 class="text-xl font-semibold text-text">{{ $header }}</h1>
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="page-enter">
                {{ $slot }}
            </main>
        </div>

        <!-- Toast Container -->
        <div
            x-data="toast()"
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed bottom-4 right-4 z-50"
            style="display: none;"
        >
            <div class="card px-4 py-3 shadow-lg flex items-center gap-3">
                <span x-text="message" class="text-sm font-medium"></span>
                <button @click="show = false" class="text-text-light hover:text-text">&times;</button>
            </div>
        </div>

        <script>
            function toast() {
                return {
                    show: false,
                    message: '',
                    init() {
                        window.addEventListener('toast', (e) => {
                            this.message = e.detail.message;
                            this.show = true;
                            setTimeout(() => { this.show = false; }, 4000);
                        });
                    }
                };
            }

            window.dispatchToast = (message) => {
                window.dispatchEvent(new CustomEvent('toast', { detail: { message } }));
            };
        </script>
    </body>
</html>
