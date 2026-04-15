<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    public const COLORS = [
        'red'     => 'bg-red-500 text-red-800 dark:bg-red-700 dark:text-red-200',
        'orange'  => 'bg-orange-500 text-orange-800 dark:bg-orange-700 dark:text-orange-200',
        'amber'   => 'bg-amber-500 text-amber-800 dark:bg-amber-700 dark:text-amber-200',
        'yellow'  => 'bg-yellow-500 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-200',
        'lime'    => 'bg-lime-500 text-lime-800 dark:bg-lime-700 dark:text-lime-200',
        'green'   => 'bg-green-500 text-green-800 dark:bg-green-700 dark:text-green-200',
        'emerald' => 'bg-emerald-500 text-emerald-800 dark:bg-emerald-700 dark:text-emerald-200',
        'teal'    => 'bg-teal-500 text-teal-800 dark:bg-teal-700 dark:text-teal-200',
        'cyan'    => 'bg-cyan-500 text-cyan-800 dark:bg-cyan-700 dark:text-cyan-200',
        'sky'     => 'bg-sky-500 text-sky-800 dark:bg-sky-700 dark:text-sky-200',
        'blue'    => 'bg-blue-500 text-blue-800 dark:bg-blue-700 dark:text-blue-200',
        'indigo'  => 'bg-indigo-500 text-indigo-800 dark:bg-indigo-700 dark:text-indigo-200',
        'violet'  => 'bg-violet-500 text-violet-800 dark:bg-violet-700 dark:text-violet-200',
        'purple'  => 'bg-purple-500 text-purple-800 dark:bg-purple-700 dark:text-purple-200',
        'fuchsia' => 'bg-fuchsia-500 text-fuchsia-800 dark:bg-fuchsia-700 dark:text-fuchsia-200',
        'pink'    => 'bg-pink-500 text-pink-800 dark:bg-pink-700 dark:text-pink-200',
        'rose'    => 'bg-rose-500 text-rose-800 dark:bg-rose-700 dark:text-rose-200',
        'neutral' => 'bg-neutral-500 text-neutral-800 dark:bg-neutral-700 dark:text-neutral-200',
    ];

    protected $fillable = [
        'name',
        'slug',
        'color',
    ];

    public function notes()
    {
        return $this->belongsToMany(Note::class);
    }
}
