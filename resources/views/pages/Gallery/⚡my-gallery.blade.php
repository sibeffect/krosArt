<?php

use App\Models\Gallery;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')] #[Title('Ma galerie')] class extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showEditModal = false;

    public bool $showDeleteModal = false;

    public ?int $editingGalleryId = null;

    public ?int $deletingGalleryId = null;

    public string $editingTitle = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Gallery::class);

        if (session()->pull('fan-art-uploaded')) {
            Flux::toast(
                text: __('Votre Fan Art a été ajouté à la galerie.'),
                variant: 'success',
            );
        }

        if (session()->pull('fan-art-updated')) {
            Flux::toast(
                text: __('Le Fan Art a été mis à jour.'),
                variant: 'success',
            );
        }

        if (session()->pull('fan-art-deleted')) {
            Flux::toast(
                text: __('Le Fan Art a été supprimé.'),
                variant: 'success',
            );
        }

        if ($editingId = old('editing_gallery_id')) {
            $gallery = Gallery::query()->find($editingId);

            if ($gallery && auth()->user()->can('update', $gallery)) {
                $this->editingGalleryId = $gallery->id;
                $this->editingTitle = old('title', $gallery->title ?? '');
                $this->showEditModal = true;
            }
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openEdit(int $galleryId): void
    {
        $gallery = Gallery::query()->findOrFail($galleryId);

        $this->authorize('update', $gallery);

        $this->editingGalleryId = $gallery->id;
        $this->editingTitle = $gallery->title ?? '';
        $this->showEditModal = true;
    }

    public function openDelete(int $galleryId): void
    {
        $gallery = Gallery::query()->findOrFail($galleryId);

        $this->authorize('delete', $gallery);

        $this->deletingGalleryId = $gallery->id;
        $this->showDeleteModal = true;
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
        $this->reset('editingGalleryId', 'editingTitle');
    }

    public function closeDeleteModal(): void
    {
        $this->showDeleteModal = false;
        $this->reset('deletingGalleryId');
    }

    #[Computed]
    public function fanArt(): LengthAwarePaginator
    {
        $search = trim($this->search);

        return Gallery::query()
            ->where('user_id', auth()->id())
            ->when(
                $search !== '',
                fn ($query) => $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('original_name', 'like', '%'.$search.'%');
                }),
            )
            ->latest()
            ->paginate(8);
    }
}; ?>

<div class="flex w-full flex-1 flex-col gap-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <flux:input
                wire:model.live.debounce.300ms="search"
                icon="magnifying-glass"
                :label="__('Rechercher')"
                :placeholder="__('Titre ou nom de fichier…')"
                class="w-full sm:max-w-md"
                clearable
            />

            <flux:modal.trigger name="add-fan-art">
                <flux:button
                    variant="primary"
                    icon="plus"
                    class="w-full shrink-0 sm:w-auto"
                >
                    {{ __('Ajouter un Fan Art') }}
                </flux:button>
            </flux:modal.trigger>
        </div>

        <x-gallery-grid
            :fan-art="$this->fanArt"
            :show-author="false"
            :manageable="true"
            :empty-message="$search !== '' ? __('Aucun résultat pour cette recherche.') : __('Vous n\'avez pas encore publié de Fan Art.')"
        />

        <flux:modal
            name="add-fan-art"
            :show="$errors->has('image') || ($errors->has('title') && blank(old('editing_gallery_id')))"
            focusable
            class="max-w-lg"
        >
            <form
                action="{{ route('gallery.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-6"
            >
                @csrf

                <div>
                    <flux:heading size="lg">{{ __('Ajouter un Fan Art') }}</flux:heading>
                    <flux:subheading>
                        {{ __('Donnez un nom à votre création et déposez une image.') }}
                    </flux:subheading>
                </div>

                <flux:field>
                    <flux:label>{{ __('Nom') }}</flux:label>
                    <flux:input
                        name="title"
                        type="text"
                        :value="old('title')"
                        required
                        :placeholder="__('Mon super dessin')"
                    />
                    <flux:error name="title" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Image') }}</flux:label>
                    <input
                        type="file"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                        required
                        class="block w-full text-sm text-zinc-600 file:me-4 file:rounded-lg file:border-0 file:bg-zinc-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-zinc-800 hover:file:bg-zinc-200 dark:text-zinc-300 dark:file:bg-zinc-700 dark:file:text-zinc-100 dark:hover:file:bg-zinc-600"
                    />
                    <flux:error name="image" />
                </flux:field>

                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost" type="button">{{ __('Annuler') }}</flux:button>
                    </flux:modal.close>

                    <flux:button variant="primary" type="submit" data-test="submit-fan-art">
                        {{ __('Publier') }}
                    </flux:button>
                </div>
            </form>
        </flux:modal>

        <flux:modal wire:model.self="showEditModal" focusable class="max-w-lg">
            @if ($editingGalleryId)
                <form
                    action="{{ route('gallery.update', $editingGalleryId) }}"
                    method="POST"
                    class="space-y-6"
                >
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="editing_gallery_id" value="{{ $editingGalleryId }}" />

                    <div>
                        <flux:heading size="lg">{{ __('Modifier le Fan Art') }}</flux:heading>
                        <flux:subheading>
                            {{ __('Changez le nom affiché pour cette image.') }}
                        </flux:subheading>
                    </div>

                    <flux:field>
                        <flux:label>{{ __('Nom') }}</flux:label>
                        <flux:input
                            name="title"
                            type="text"
                            value="{{ $editingTitle }}"
                            required
                            :placeholder="__('Mon super dessin')"
                        />
                        <flux:error name="title" />
                    </flux:field>

                    <div class="flex justify-end gap-2">
                        <flux:button
                            variant="ghost"
                            type="button"
                            wire:click="closeEditModal"
                        >
                            {{ __('Annuler') }}
                        </flux:button>

                        <flux:button variant="primary" type="submit" data-test="submit-fan-art-edit">
                            {{ __('Enregistrer') }}
                        </flux:button>
                    </div>
                </form>
            @endif
        </flux:modal>

        <flux:modal wire:model.self="showDeleteModal" focusable class="max-w-lg">
            @if ($deletingGalleryId)
                <form
                    action="{{ route('gallery.destroy', $deletingGalleryId) }}"
                    method="POST"
                    class="space-y-6"
                >
                    @csrf
                    @method('DELETE')

                    <div>
                        <flux:heading size="lg">{{ __('Supprimer ce Fan Art ?') }}</flux:heading>
                        <flux:subheading>
                            {{ __('Cette action est définitive. L\'image sera retirée de la galerie.') }}
                        </flux:subheading>
                    </div>

                    <div class="flex justify-end gap-2">
                        <flux:button
                            variant="ghost"
                            type="button"
                            wire:click="closeDeleteModal"
                        >
                            {{ __('Annuler') }}
                        </flux:button>

                        <flux:button variant="danger" type="submit" data-test="confirm-fan-art-delete">
                            {{ __('Supprimer') }}
                        </flux:button>
                    </div>
                </form>
            @endif
        </flux:modal>
</div>