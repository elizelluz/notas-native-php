<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NotesController extends Controller
{
    //eliz
    public function index()
    {
        $notes = Note::orderBy('updated_at', 'desc')->get();
        return view('notes.index', compact('notes'));
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|max:255']);
        
        Note::create($request->only(['title', 'body', 'color']));
        
        return redirect()->route('notes.index');
    }

    public function update(Request $request, Note $note)
    {
        $request->validate(['title' => 'required|max:255']);
        
        $note->update($request->only(['title', 'body', 'color']));
        
        return response()->json(['success' => true, 'note' => $note->fresh()]);
    }

    public function destroy(Note $note)
    {
        $note->delete();
        
        return redirect()->route('notes.index');
    }

    public function show(Note $note)
    {
        return response()->json($note);
    }

    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }
}