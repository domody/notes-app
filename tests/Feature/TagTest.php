<?php

use App\Models\Tag;

test('a tag can be created', function () {
    $this->postJson('/tags', [
        'name' => 'Urgent',
        'color' => 'red',
    ])->assertStatus(200)
      ->assertJsonFragment([
          'name' => 'Urgent',
          'color' => 'red',
      ]);

    $this->assertDatabaseHas('tags', [
        'name' => 'Urgent',
        'color' => 'red',
    ]);
});

test('creating a tag with a duplicate name fails', function () {
    Tag::factory()->create(['name' => 'Existing']);

    $this->postJson('/tags', [
        'name' => 'Existing',
        'color' => 'blue',
    ])->assertStatus(422)
      ->assertJsonValidationErrors('name');
});

test('creating a tag with an invalid color fails', function () {
    $this->postJson('/tags', [
        'name' => 'Bad Color',
        'color' => 'rainbow',
    ])->assertStatus(422)
      ->assertJsonValidationErrors('color');
});

test('creating a tag requires a name', function () {
    $this->postJson('/tags', [
        'name' => '',
        'color' => 'blue',
    ])->assertStatus(422)
      ->assertJsonValidationErrors('name');
});
