<?php

namespace App\Services\Tasks\Interfaces;

use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use App\Services\Tasks\DTO\CreateTaskDTO;
use App\Services\Tasks\DTO\GetProjectTasksDTO;
use App\Services\Tasks\DTO\UpdateTaskDTO;
use Illuminate\Support\Collection;

interface TasksServiceInterface
{

    public function createTask(
        CreateTaskDTO $createTaskDTO,
    ): bool;

    public function getProjectTasks(
        GetProjectTasksDTO $getProjectTasksDTO,
    ): Collection;

    public function getTask(int $taskId): Task;

    public function updateTask(
        UpdateTaskDTO $updateTaskDTO,
    ): bool;

    public function deleteTask(int $taskId): bool;

}
