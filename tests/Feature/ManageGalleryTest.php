<?php

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

test('guests cannot update or delete fan art', function () {
    $gallery = Gallery::factory()->create();

    $this->patch(route('gallery.update', $gallery), ['title' => 'New'])->assertRedirect(route('login'));
    $this->delete(route('gallery.destroy', $gallery))->assertRedirect(route('login'));
});

test('users cannot update or delete another users fan art', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $gallery = Gallery::factory()->for($owner)->create(['title' => 'Original']);

    $this->actingAs($other)
        ->patch(route('gallery.update', $gallery), ['title' => 'Hack'])
        ->assertForbidden();

    $this->actingAs($other)
        ->delete(route('gallery.destroy', $gallery))
        ->assertForbidden();

    expect($gallery->fresh()->title)->toBe('Original');
});

test('users can update the title of their fan art', function () {
    $user = User::factory()->create();
    $gallery = Gallery::factory()->for($user)->create(['title' => 'Ancien titre']);

    $response = $this->actingAs($user)->patch(route('gallery.update', $gallery), [
        'title' => 'Nouveau titre',
        'editing_gallery_id' => $gallery->id,
    ]);

    $response->assertRedirect(route('gallery.mine'))
        ->assertSessionHas('fan-art-updated', true);

    expect($gallery->fresh()->title)->toBe('Nouveau titre');
});

test('users can delete their fan art and file is removed from storage', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $gallery = Gallery::factory()->for($user)->create([
        'disk' => 'public',
        'path' => 'galleries/test.jpg',
    ]);

    Storage::disk('public')->put($gallery->path, 'fake-image');

    $response = $this->actingAs($user)->delete(route('gallery.destroy', $gallery));

    $response->assertRedirect(route('gallery.mine'))
        ->assertSessionHas('fan-art-deleted', true);

    $this->assertModelMissing($gallery);
    Storage::disk('public')->assertMissing('galleries/test.jpg');
});

test('update requires a title', function () {
    $user = User::factory()->create();
    $gallery = Gallery::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->from(route('gallery.mine'))
        ->patch(route('gallery.update', $gallery), [
            'title' => '',
            'editing_gallery_id' => $gallery->id,
        ]);

    $response->assertRedirect(route('gallery.mine'))
        ->assertSessionHasErrors(['title']);
});
