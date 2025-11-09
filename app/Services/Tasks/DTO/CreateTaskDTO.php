<?php

namespace App\Services\Tasks\DTO;

use DateTimeImmutable;
use Illuminate\Http\UploadedFile;

final readonly class CreateTaskDTO
{
    public function __construct(
        public int $projectId,
        public int $statusId,
        public string $name,
        public string $description,
        public int $userId,
        public ?DateTimeImmutable $endDate = null,
        public ?UploadedFile $attachment = null
    )
    {
    }
}
