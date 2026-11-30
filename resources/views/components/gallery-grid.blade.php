@props([
    'fanArt',
    'showAuthor' => true,
    'emptyMessage' => null,
    'manageable' => false,
])

@if ($fanArt->isEmpty())
    <p class="text-center text-sm text-zinc-500 dark:text-zinc-400">
        {{ $emptyMessage ?? __('Aucune image dans la galerie pour le moment.') }}
    </p>
@else
    <div
        x-data="{
            open: false,
            src: '',
            alt: '',
            caption: '',
            openLightbox(src, alt, caption) {
                this.src = src;
                this.alt = alt;
                this.caption = caption;
                this.open = true;
            },
            closeLightbox() {
                this.open = false;
            },
        }"
        x-effect="document.body.classList.toggle('overflow-hidden', open)"
        @keydown.escape.window="closeLightbox()"
    >
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($fanArt as $item)
                @php
                    $alt = $item->title ?? $item->original_name ?? __('Image');
                    $caption = $showAuthor
                        ? trim(collect([$item->title, $item->user?->name])->filter()->implode(' · '))
                        : (string) ($item->title ?? '');
                @endphp
                <figure class="overflow-hidden rounded-lg border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800" wire:key="gallery-{{ $item->id }}">
                    <button
                        type="button"
                        class="group block w-full cursor-zoom-in text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-zinc-400 focus-visible:ring-offset-2 dark:focus-visible:ring-zinc-500 dark:focus-visible:ring-offset-zinc-900"
                        @click="openLightbox(@js($item->imageUrl()), @js($alt), @js($caption))"
                    >
                        <img
                            src="{{ $item->imageUrl() }}"
                            alt="{{ $alt }}"
                            class="aspect-square w-full object-cover transition duration-200 group-hover:opacity-90"
                            loading="lazy"
                        />
                    </button>
                    @if (filled($item->title) || ($showAuthor && filled($item->user?->name)) || $manageable)
                        <figcaption class="px-3 py-2 text-xs text-zinc-600 dark:text-zinc-400">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    @if (filled($item->title))
                                        <span class="block truncate">{{ $item->title }}</span>
                                    @endif
                                    @if ($showAuthor && filled($item->user?->name))
                                        <span @class(['block truncate' => filled($item->title)])>{{ $item->user->name }}</span>
                                    @endif
                                </div>

                                @if ($manageable)
                                    <div class="flex shrink-0 gap-0.5">
                                        <flux:button
                                            size="sm"
                                            variant="ghost"
                                            icon="pencil-square"
                                            type="button"
                                            class="!px-1.5"
                                            wire:click.stop="openEdit({{ $item->id }})"
                                            :aria-label="__('Modifier')"
                                        />
                                        <flux:button
                                            size="sm"
                                            variant="ghost"
                                            icon="trash"
                                            type="button"
                                            class="!px-1.5"
                                            wire:click.stop="openDelete({{ $item->id }})"
                                            :aria-label="__('Supprimer')"
                                        />
                                    </div>
                                @endif
                            </div>
                        </figcaption>
                    @endif
                </figure>
            @endforeach
        </div>

        <div
            x-show="open"
            x-transition.opacity
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4"
            role="dialog"
            aria-modal="true"
            :aria-label="alt"
            @click.self="closeLightbox()"
        >
            <button
                type="button"
                class="absolute end-4 top-4 rounded-full bg-white/10 p-2 text-white hover:bg-white/20"
                @click="closeLightbox()"
                aria-label="{{ __('Fermer') }}"
            >
                <flux:icon icon="x-mark" variant="outline" class="size-6" />
            </button>

            <div class="pointer-events-none relative z-10 flex max-h-full w-full max-w-5xl flex-col items-center gap-3">
                <img
                    x-bind:src="src"
                    x-bind:alt="alt"
                    class="pointer-events-auto max-h-[85vh] w-auto max-w-full rounded-lg object-contain shadow-2xl"
                />
                <p x-show="caption" x-text="caption" class="text-center text-sm text-zinc-300"></p>
            </div>
        </div>

        <div class="mt-8">
            {{ $fanArt->links() }}
        </div>
    </div>
@endif