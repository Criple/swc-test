<?php

namespace App\Repositories;

use App\Exceptions\ApiException;
use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use App\Services\Tasks\DTO\CreateTaskDTO;
use App\Services\Tasks\DTO\GetProjectTasksDTO;
use App\Services\Tasks\DTO\UpdateTaskDTO;
use Illuminate\Support\Collection;
use Symfony\Component\Translation\Exception\NotFoundResourceException;

class TaskRepository implements TaskRepositoryInterface
{

    /**
     * @param CreateTaskDTO $createTaskDTO
     * @return bool
     * @throws ApiException
     */
    public function create(
        CreateTaskDTO $createTaskDTO
    ): bool
    {
        if ($task = Task::create([
            'project_id' => $createTaskDTO->projectId,
            'status_id' => $createTaskDTO->statusId,
            'name' => $createTaskDTO->name,
            'description' => $createTaskDTO->description,
            'end_date' => $createTaskDTO->endDate,
            'user_id' => $createTaskDTO->userId,
        ])) {
            if ($createTaskDTO->attachment) {
                $task->addMedia($createTaskDTO->attachment)->toMediaCollection('media');
            }

            return true;
        }

        throw new ApiException('Failed to create task', 500);
    }

    /**
     * @param GetProjectTasksDTO $getProjectTasksDTO
     * @return Collection
     */
    public function getTasks(
        GetProjectTasksDTO $getProjectTasksDTO,
    ): Collection
    {
        $query = Task::where('project_id', $getProjectTasksDTO->projectId);
        if ($getProjectTasksDTO->statusId) {
            $query->where('status_id', $getProjectTasksDTO->statusId);
        }
        if ($getProjectTasksDTO->userId) {
            $query->where('user_id', $getProjectTasksDTO->userId);
        }
        if ($getProjectTasksDTO->endDate) {
            $query->where('end_date', $getProjectTasksDTO->endDate);
        }

        $result = $query->with('media')->get();
        if ($result->isEmpty())
        {
            throw new NotFoundResourceException('Tasks not found', 404);
        }

        return $result;
    }

    /**
     * @param int $taskId
     * @return Task
     */
    public function getTask(int $taskId): Task
    {
        return Task::where('id', $taskId)->with('media')->firstOrFail();
    }

    /**
     * @param UpdateTaskDTO $updateTaskDTO
     * @return bool
     */
    public function updateTask(UpdateTaskDTO $updateTaskDTO): bool
    {
        $task = Task::findOrFail($updateTaskDTO->taskId);

        $task->project_id = $updateTaskDTO->projectId;
        $task->status_id = $updateTaskDTO->statusId;
        $task->name = $updateTaskDTO->name;
        $task->description = $updateTaskDTO->description;
        $task->user_id = $updateTaskDTO->userId;
        $task->end_date = $updateTaskDTO->endDate ?? $task->end_date;

        if ($updateTaskDTO->attachment) {
            $task->addMedia($updateTaskDTO->attachment)->toMediaCollection('media');
        }

        return $task->save();
    }

    /**
     * @param int $taskId
     * @return bool
     */
    public function deleteTask(int $taskId): bool
    {
        return Task::destroy($taskId);
    }

}
