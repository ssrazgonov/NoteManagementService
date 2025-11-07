<?php

namespace App\Dto;

class GetNotesDto
{
    public function __construct(
        public int $userId,
    ) {  
    }
}