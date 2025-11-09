<?php

namespace App\Services\Tasks\DTO;

use DateTimeImmutable;

final readonly class GetProjectTasksDTO
{

    public function __construct(
        public int $projectId,
        public ?int $statusId = null,
        public ?int $userId = null,
        public ?DateTimeImmutable $endDate = null,
    )
    {
    }

}
