<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        return view('home', [
            'notes' => Note::get()
        ]);
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'nullable|string',
        ]);

        $note = Note::create($validated);

        return redirect()->route('notes.show', $note)->with('success', 'Note created.');
    }

    public function show(Note $note)
    {
        return view('notes.show', [
            'note' => $note->load('tags'),
        ]);
    }

    public function edit(Note $note)
    {
        return view('notes.edit', [
            'note' => $note,
        ]);
    }

    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'body' => 'sometimes|nullable|string',
        ]);

        $note->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Note updated.']);
        }

        return redirect()->route('notes.show', $note)->with('success', 'Note updated.');
    }

    public function destroy(Note $note)
    {
        $note->delete();

        return redirect()->route('home')->with('success', 'Note deleted.');
    }
}
