<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    public function run(): void
    {
        $tags = Tag::all();

        Note::factory(10)->create()->each(function (Note $note) use ($tags) {
            $note->tags()->attach($tags->random(rand(1, 3)));
        });
    }
}
