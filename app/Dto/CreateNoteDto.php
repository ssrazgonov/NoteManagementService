<?php

namespace App\Dto;

readonly class CreateNoteDto
{
    public function __construct(
        public string $title,
        public ?string $body,
        public int $userId,
    ) {  
    }

    public function toArray(): array
    {
        return [
            'title'   => $this->title,
            'body'    => $this->body,
            'user_id' => $this->userId
        ];
    }
}