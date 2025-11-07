<?php

namespace App\Actions;

use App\Dto\DeleteNoteDto;
use App\Models\Note;

class DeleteNote
{
    public function __invoke(DeleteNoteDto $dto)
    {
        Note::destroy($dto->id);
    }
}