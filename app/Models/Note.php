<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'body'
    ];

    protected function body(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => trim($value ?? ''),
        );
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}