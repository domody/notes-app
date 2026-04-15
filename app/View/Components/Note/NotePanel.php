<?php

namespace App\View\Components\Note;

use App\Models\Note;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class NotePanel extends Component
{
    public Collection $notes;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->notes = Note::with('tags')->latest('updated_at')->get();
    }

    /** 
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.note.note-panel');
    }
}
