<?php

namespace App\Jobs;

use App\Models\Note;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Redis;

class ProcessCreatedNote implements ShouldQueue
{
    use Queueable;

    public function __construct(
        readonly public Note $note
    ) {
    }

    public function handle(): void
    {
        Redis::set("note:{$this->note->id}:processed", true);
    }
}
