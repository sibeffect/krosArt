<?php

use App\Models\Gallery;
use App\Models\User;

test('guests are redirected from my gallery', function () {
    $response = $this->get(route('gallery.mine'));

    $response->assertRedirect(route('login'));
});

test('unverified users cannot access my gallery', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get(route('gallery.mine'));

    $response->assertRedirect(route('verification.notice'));
});

test('users only see their own fan art on my gallery', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $mine = Gallery::factory()->for($user)->create(['title' => 'Mon dessin']);
    Gallery::factory()->for($other)->create(['title' => 'Autre dessin']);

    $response = $this->actingAs($user)->get(route('gallery.mine'));

    $response->assertOk()
        ->assertSee('Mon dessin', false)
        ->assertDontSee('Autre dessin', false)
        ->assertSee($mine->imageUrl(), false);
});

test('my gallery search filters by title', function () {
    $user = User::factory()->create();

    Gallery::factory()->for($user)->create(['title' => 'Dragon fan art']);
    Gallery::factory()->for($user)->create(['title' => 'Paysage']);

    Livewire\Livewire::actingAs($user)
        ->test('pages::gallery.my-gallery')
        ->set('search', 'Dragon')
        ->assertSee('Dragon fan art', false)
        ->assertDontSee('Paysage', false);
});
