<?php

use App\Models\Note;
use App\Models\Tag;

test('home page displays notes', function () {
    $note = Note::factory()->create(['title' => 'My Test Note']);

    $this->get('/')
        ->assertStatus(200)
        ->assertSeeText('My Test Note');
});

test('home page shows empty state when no notes exist', function () {
    $this->get('/')
        ->assertStatus(200)
        ->assertSeeText('No notes yet.');
});

test('show page displays a note with its tags', function () {
    $note = Note::factory()->create(['title' => 'Tagged Note']);
    $tag = Tag::factory()->create(['name' => 'Important']);
    $note->tags()->attach($tag);

    $this->get("/notes/{$note->id}")
        ->assertStatus(200)
        ->assertSeeText('Tagged Note')
        ->assertSeeText('Important');
});

test('show page returns 404 for non-existent note', function () {
    $this->get('/notes/999')
        ->assertStatus(404);
});

test('a note can be created', function () {
    $response = $this->postJson('/notes', [
        'title' => 'New Note',
        'body' => 'Some content',
    ]);

    $response->assertStatus(200)
        ->assertJsonFragment(['title' => 'New Note']);

    $this->assertDatabaseHas('notes', [
        'title' => 'New Note',
        'body' => 'Some content',
    ]);
});

test('a note can be created with a null title', function () {
    $response = $this->postJson('/notes', [
        'title' => null,
        'body' => 'Body only',
    ]);

    $response->assertStatus(200);
    $this->assertDatabaseHas('notes', ['body' => 'Body only']);
});

test('creating a note rejects a title over 255 characters', function () {
    $this->postJson('/notes', [
        'title' => str_repeat('a', 256),
        'body' => 'content',
    ])->assertStatus(422)
      ->assertJsonValidationErrors('title');
});

test('a note can be updated', function () {
    $note = Note::factory()->create(['title' => 'Old Title']);

    $this->patchJson("/notes/{$note->id}", [
        'title' => 'New Title',
    ])->assertStatus(200)
      ->assertJsonFragment(['message' => 'Note updated.']);

    expect($note->fresh()->title)->toBe('New Title');
});

test('a note can be deleted', function () {
    $note = Note::factory()->create();

    $this->delete("/notes/{$note->id}")
        ->assertRedirect('/');

    $this->assertDatabaseMissing('notes', ['id' => $note->id]);
});

test('tags can be synced to a note', function () {
    $note = Note::factory()->create();
    $tags = Tag::factory(3)->create();

    $this->patchJson("/notes/{$note->id}/tags", [
        'tag_ids' => $tags->pluck('id')->toArray(),
    ])->assertStatus(200);

    expect($note->fresh()->tags)->toHaveCount(3);
});

test('syncing tags validates tag ids exist', function () {
    $note = Note::factory()->create();

    $this->patchJson("/notes/{$note->id}/tags", [
        'tag_ids' => [999],
    ])->assertStatus(422)
      ->assertJsonValidationErrors('tag_ids.0');
});

test('syncing with an empty array removes all tags', function () {
    $note = Note::factory()->create();
    $note->tags()->attach(Tag::factory(2)->create());

    $this->patchJson("/notes/{$note->id}/tags", [
        'tag_ids' => [],
    ])->assertStatus(200);

    expect($note->fresh()->tags)->toHaveCount(0);
});
