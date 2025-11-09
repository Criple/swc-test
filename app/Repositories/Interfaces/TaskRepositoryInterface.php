<?php

namespace App\Repositories\Interfaces;

use App\Models\Task;
use App\Services\Tasks\DTO\CreateTaskDTO;
use App\Services\Tasks\DTO\GetProjectTasksDTO;
use App\Services\Tasks\DTO\UpdateTaskDTO;
use Illuminate\Support\Collection;

interface TaskRepositoryInterface
{
    public function create(CreateTaskDTO $createTaskDTO): bool;

    public function getTasks(
        GetProjectTasksDTO $getProjectTasksDTO,
    ): Collection;

    public function getTask(int $taskId): Task;

    public function updateTask(UpdateTaskDTO $updateTaskDTO): bool;

    public function deleteTask(int $taskId): bool;
}
