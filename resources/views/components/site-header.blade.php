<header class="border-b border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4">
        <a
            href="{{ route('home') }}"
            class="text-sm font-semibold text-zinc-900 dark:text-zinc-100"
            wire:navigate
        >
            {{ config('app.name') }}
        </a>
        <div class="flex items-center gap-3">
            <a
                href="{{ route('home') }}"
                class="text-sm font-semibold text-zinc-900 dark:text-zinc-100"
                wire:navigate
            >
                {{ __('Home') }}
            </a>
            <a
                href="{{ route('gallery.index') }}"
                class="text-sm font-semibold text-zinc-900 dark:text-zinc-100"
                wire:navigate
            >
                {{ __('Gallery') }}
            </a>
        </div>
        <nav class="flex items-center gap-3 text-sm">
            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="rounded-md px-3 py-1.5 text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-700"
                    wire:navigate
                >
                    {{ __('Dashboard') }}
                </a>
            @else
                @if (Route::has('login'))
                    <a
                        href="{{ route('login') }}"
                        class="rounded-md px-3 py-1.5 text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-700"
                        wire:navigate
                    >
                        {{ __('Log in') }}
                    </a>
                @endif

                @if (Route::has('register'))
                    <a
                        href="{{ route('register') }}"
                        class="rounded-md border border-zinc-300 px-3 py-1.5 text-zinc-900 hover:bg-zinc-50 dark:border-zinc-600 dark:text-zinc-100 dark:hover:bg-zinc-700"
                        wire:navigate
                    >
                        {{ __('Register') }}
                    </a>
                @endif
            @endauth
        </nav>
    </div>
</header>