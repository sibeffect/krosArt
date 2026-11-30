<?php

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('guests cannot store fan art', function () {
    $response = $this->post(route('gallery.store'), [
        'title' => 'Test',
    ]);

    $response->assertRedirect(route('login'));
});

test('unverified users cannot store fan art', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->post(route('gallery.store'), [
        'title' => 'Test',
    ]);

    $response->assertRedirect(route('verification.notice'));
});

test('authenticated users can store fan art with title and image', function () {
    Storage::fake('public');

    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('gallery.store'), [
        'title' => 'Dragon fan art',
        'image' => UploadedFile::fake()->image('dragon.jpg'),
    ]);

    $response->assertRedirect(route('gallery.mine'))
        ->assertSessionHas('fan-art-uploaded', true);

    $gallery = Gallery::query()->where('user_id', $user->id)->sole();

    expect($gallery->title)->toBe('Dragon fan art')
        ->and($gallery->disk)->toBe('public')
        ->and($gallery->path)->toStartWith('galleries/');

    Storage::disk('public')->assertExists($gallery->path);
});

test('store fan art requires title and image', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->from(route('gallery.mine'))->post(route('gallery.store'), []);

    $response->assertRedirect(route('gallery.mine'))
        ->assertSessionHasErrors(['title', 'image']);
});
