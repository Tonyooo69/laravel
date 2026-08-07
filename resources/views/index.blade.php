<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50 dark:bg-gray-950">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css'])
        @endif
    </head>
    <body class="flex min-h-full items-center justify-center px-4 py-12 font-sans text-gray-900 dark:text-gray-100">
        <main class="w-full max-w-md text-center">
            <h1 class="text-3xl font-semibold tracking-tight">Welcome to My App</h1>
            <p class="mt-3 text-gray-600 dark:text-gray-400">You are signed in as <strong>{{ Auth::user()->name }}</strong>.</p>

            <form method="POST" action="{{ route('logout') }}" class="mt-8">
                @csrf
                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50"
                >
                    Sign out
                </button>
            </form>
        </main>
    </body>
</html>
