<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\NoteRequest;

use Illuminate\View\View;

class NotesController extends Controller
{
    public function getAllNotes():View{
        $notes = Note::all();
        return view("notes.index", compact("notes"));
    }

    public function create(): View{
        return view("notes.formNotes");
    }

    public function createNote(NoteRequest $request):RedirectResponse{
        $data = new Note;

        $data->title = $request->title; 
        $data->description = $request->description; 
        $data->save();

        // FORMA MAS LIMPIA SI TENEMOS EL FILLABLE
        // Note::create([
        //     "title" => $request->title, 
        //     "description" => $request->description
        // ])

        return redirect()->route("notes")->with('success', "Note created correctly");
    }
    
    public function edit($id):View{
        $notes = Note::findOrFail($id);
        return view("notes.edit",compact("notes"));
    }

    public function update(NoteRequest $request, $id):RedirectResponse{
        $note = Note::findOrFail($id);

        $note->title = $request->title; 
        $note->description = $request->description;

        $note->save();

        return redirect()->route("note")->with('success', 'Note updated correcttly');
    }

    public function show($id):View{
        $note = Note::findOrFail($id);
        return view("notes.show", compact("note"));
    }

    public function destroy($id):RedirectResponse{
        $note = Note::findOrFail($id);
        $note->delete();

        return redirect()->route("notes")->with("danger", 'Note deleted correctly');
    }
 
}
