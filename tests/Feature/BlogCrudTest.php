<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create([
        'email' => 'blogger@example.com',
    ]);
    $this->actingAs($this->user);
});

test('guests cannot access category or post CRUD routes', function () {
    auth()->logout();

    $category = Category::factory()->create();
    $post = Post::factory()->create();

    $this->get(route('categories.index'))->assertRedirect(route('login'));
    $this->get(route('categories.create'))->assertRedirect(route('login'));
    $this->post(route('categories.store'), [])->assertRedirect(route('login'));
    $this->get(route('categories.edit', $category))->assertRedirect(route('login'));
    $this->put(route('categories.update', $category), [])->assertRedirect(route('login'));
    $this->delete(route('categories.destroy', $category))->assertRedirect(route('login'));

    $this->get(route('posts.index'))->assertRedirect(route('login'));
    $this->get(route('posts.create'))->assertRedirect(route('login'));
    $this->post(route('posts.store'), [])->assertRedirect(route('login'));
    $this->get(route('posts.edit', $post))->assertRedirect(route('login'));
    $this->put(route('posts.update', $post), [])->assertRedirect(route('login'));
    $this->delete(route('posts.destroy', $post))->assertRedirect(route('login'));
});

test('authenticated users can create list edit and delete categories', function () {
    $this->get(route('categories.index'))->assertSuccessful();

    $this->get(route('categories.create'))->assertSuccessful();

    $this->post(route('categories.store'), [
        'name' => 'Engineering',
        'slug' => '',
    ])->assertRedirect(route('categories.index'));

    $this->assertDatabaseHas('categories', [
        'name' => 'Engineering',
        'slug' => 'engineering',
    ]);

    $category = Category::query()->where('slug', 'engineering')->firstOrFail();

    $this->get(route('categories.edit', $category))->assertSuccessful();

    $this->put(route('categories.update', $category), [
        'name' => 'Engineering Team',
        'slug' => 'engineering-team',
    ])->assertRedirect(route('categories.index'));

    $category->refresh();
    expect($category->name)->toBe('Engineering Team')
        ->and($category->slug)->toBe('engineering-team');

    $this->delete(route('categories.destroy', $category))->assertRedirect(route('categories.index'));

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

test('authenticated users can create list edit and delete posts', function () {
    $category = Category::factory()->create([
        'name' => 'News',
        'slug' => 'news',
    ]);

    $this->get(route('posts.index'))->assertSuccessful();
    $this->get(route('posts.create'))->assertSuccessful();

    $this->post(route('posts.store'), [
        'category_id' => $category->id,
        'title' => 'Hello world',
        'post_text' => 'First paragraph.',
    ])->assertRedirect(route('posts.index'));

    $this->assertDatabaseHas('posts', [
        'category_id' => $category->id,
        'title' => 'Hello world',
        'post_text' => 'First paragraph.',
    ]);

    $post = Post::query()->where('title', 'Hello world')->firstOrFail();

    $this->get(route('posts.edit', $post))->assertSuccessful();

    $this->put(route('posts.update', $post), [
        'category_id' => $category->id,
        'title' => 'Hello again',
        'post_text' => 'Updated body.',
    ])->assertRedirect(route('posts.index'));

    $post->refresh();
    expect($post->title)->toBe('Hello again')
        ->and($post->post_text)->toBe('Updated body.');

    $this->delete(route('posts.destroy', $post))->assertRedirect(route('posts.index'));

    $this->assertDatabaseMissing('posts', ['id' => $post->id]);
});

test('deleting a category cascades to its posts', function () {
    $category = Category::factory()->create();
    $post = Post::factory()->create(['category_id' => $category->id]);

    $this->delete(route('categories.destroy', $category))->assertRedirect(route('categories.index'));

    $this->assertDatabaseMissing('posts', ['id' => $post->id]);
});
