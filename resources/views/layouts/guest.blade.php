@props([
    'title' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title ?? null])
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
        <x-site-header />

        <main class="mx-auto max-w-7xl px-4 py-8">
            {{ $slot }}
        </main>

        @fluxScripts
    </body>
</html>