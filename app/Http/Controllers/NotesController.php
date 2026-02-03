<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notes;

class NotesController extends Controller
{
    public function viewNoteList() {
        $notes = Notes::all();
        return view('notelist', compact('notes'));
    }
    public function storeNote(Request $request) {
        $note = $request->input('note');
        Notes::create(['note_name' => $note]);
        return redirect()->back()->with('success', 'Note added successfully');
    }
    public function editNote($id) {
        $note = Notes::find($id);
        return view('editnotes', compact('note'));
    }
    public function updateNote(Request $request, $id) {
        $note = Notes::find($id);
        $note->note_name = $request->input('note');
        $note->save();
        return redirect("/note-list")->with('success', 'Note updated successfully');
    }
    public function deleteNote($id) {
        $note = Notes::find($id);
        $note->delete();
        return redirect("/note-list")->with('success', 'Note deleted successfully');
    }
}
