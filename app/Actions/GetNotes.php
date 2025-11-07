<?php

namespace App\Actions;

use App\Dto\GetNotesDto;
use App\Models\Note;
use Illuminate\Support\Collection;

class GetNotes
{
    public function __invoke(GetNotesDto $dto): Collection
    {
        return Note::where('user_id', $dto->userId)->latest()->get();
    }
}