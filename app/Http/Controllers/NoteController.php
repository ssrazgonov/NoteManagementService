<?php

namespace App\Http\Controllers;

use App\Actions\CreateNote;
use App\Actions\DeleteNote;
use App\Actions\GetNotes;
use App\Dto\CreateNoteDto;
use App\Dto\DeleteNoteDto;
use App\Dto\GetNotesDto;
use App\Http\Requests\StoreNoteRequest;
use App\Models\Note;
use Illuminate\Http\Response;

class NoteController extends Controller
{
    public function index(GetNotes $getNotesAction) {
        return $getNotesAction(new GetNotesDto(userId: 1))
            ->toResourceCollection();
    }

    public function store(StoreNoteRequest $request, CreateNote $createNoteAction)
    {
        return $createNoteAction(new CreateNoteDto(
            title: $request->validated('title'),
            body: $request->validated('body'),
            userId: 1,
        ))->toResource();
    }

    public function destroy(int $id, DeleteNote $deleteNoteAction) {
        $deleteNoteAction(new DeleteNoteDto(id: $id));

        return response(status: Response::HTTP_CREATED);
    }
}
