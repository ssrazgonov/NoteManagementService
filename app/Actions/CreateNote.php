<?php

namespace App\Actions;

use App\Dto\CreateNoteDto;
use App\Models\Note;

class CreateNote
{
    public function __invoke(CreateNoteDto $noteData): Note
    {
        return Note::create($noteData->toArray());
    }
}