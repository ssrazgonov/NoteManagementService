<?php

namespace App\Http\Controllers;

use App\Actions\CreateNote;
use App\Dto\CreateNoteDto;
use App\Http\Requests\StoreNoteRequest;
use App\Models\Note;

class NoteController extends Controller
{
    public function index()
    {
    }

    public function store(StoreNoteRequest $request, CreateNote $createNoteAction)
    {
        $note = $createNoteAction(new CreateNoteDto(
            title: $request->validated('title'),
            body: $request->validated('body'),
            userId: 1,
        ));

        return $note->toResource();
    }

    public function destroy(Note $note)
    {
    }
}
