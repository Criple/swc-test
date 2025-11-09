<?php

namespace App\Services\Tasks;

use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use App\Services\Tasks\DTO\CreateTaskDTO;
use App\Services\Tasks\DTO\GetProjectTasksDTO;
use App\Services\Tasks\DTO\UpdateTaskDTO;
use App\Services\Tasks\Interfaces\TasksServiceInterface;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\Collection;

class TasksService implements TasksServiceInterface
{

    /**
     * @throws BindingResolutionException
     */
    public function __construct(
        private TaskRepositoryInterface $taskRepository,
    )
    {
        $this->taskRepository = app()->make(TaskRepositoryInterface::class);
    }

    /**
     * @param CreateTaskDTO $createTaskDTO
     * @return bool
     */
    public function createTask(
        CreateTaskDTO $createTaskDTO,
    ): bool
    {
        return $this->taskRepository->create($createTaskDTO);
    }

    /**
     * @param GetProjectTasksDTO $getProjectTasksDTO
     * @return Collection
     */
    public function getProjectTasks(
        GetProjectTasksDTO $getProjectTasksDTO,
    ): Collection
    {
        return $this->taskRepository->getTasks($getProjectTasksDTO);
    }

    /**
     * @param int $taskId
     * @return Task
     */
    public function getTask(int $taskId): Task
    {
        return $this->taskRepository->getTask($taskId);
    }

    /**
     * @param UpdateTaskDTO $updateTaskDTO
     * @return bool
     */
    public function updateTask(
        UpdateTaskDTO $updateTaskDTO,
    ): bool
    {
        return $this->taskRepository->updateTask($updateTaskDTO);
    }

    /**
     * @param int $taskId
     * @return bool
     */
    public function deleteTask(int $taskId): bool
    {
        return $this->taskRepository->deleteTask($taskId);
    }

}
