<?php

namespace App\Observers;

use App\Jobs\ProcessCreatedNote;
use App\Models\Note;

class NoteObserver
{
    public function created(Note $note): void
    {
        ProcessCreatedNote::dispatch($note);
    }
}
