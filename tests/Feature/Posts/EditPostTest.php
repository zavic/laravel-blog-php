<?php

use App\Models\User;

test('guests are redirected when visiting edit post page', function () {
    $this->get(route('posts.edit'))
        ->assertRedirect(route('login'));
});

test('authenticated users can view the edit post page and its editor components', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('posts.edit'))
        ->assertOk()
        ->assertSee('Untitled post')
        ->assertSee('Title')
        ->assertSee('Content')
        ->assertSee('Post Settings')
        ->assertSee('Cover Image');
});
