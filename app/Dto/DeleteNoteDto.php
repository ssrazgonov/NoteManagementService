<?php

namespace App\Dto;

class DeleteNoteDto
{
    public function __construct(
        public int $id,
    ) {  
    }
}