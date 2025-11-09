<?php

namespace App\Services\Tasks\DTO;

final readonly class CreatedTaskDTO
{

    public function __construct(
        public int $id,
        public string $name,
    )
    {
    }
}
