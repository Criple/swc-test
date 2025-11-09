<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProjectTaskRequest;
use App\Http\Requests\GetProjectTasksRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\ResponseResource;
use App\Models\Project;
use App\Models\Task;
use App\Services\DTO\ResponseDTO;
use App\Services\Enums\Response\ResponseCodesEnum;
use App\Services\Tasks\Interfaces\TasksServiceInterface;

class TasksController extends Controller
{

    /**
     * @param Project $project
     * @param CreateProjectTaskRequest $createProjectTaskRequest
     * @param TasksServiceInterface $tasksService
     * @return ResponseResource
     * @throws \Exception
     */
    public function createProjectTask(
        Project $project,
        CreateProjectTaskRequest $createProjectTaskRequest,
        TasksServiceInterface $tasksService
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                $tasksService->createTask($createProjectTaskRequest->getData()),
                ResponseCodesEnum::SUCCESS->value,
                [],
            )
        );
    }

    /**
     * @param Project $project
     * @param GetProjectTasksRequest $getProjectTasksRequest
     * @param TasksServiceInterface $tasksService
     * @return ResponseResource
     * @throws \Exception
     */
    public function getProjectTasks(
        Project $project,
        GetProjectTasksRequest $getProjectTasksRequest,
        TasksServiceInterface $tasksService
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseCodesEnum::SUCCESS->value,
                $tasksService->getProjectTasks($getProjectTasksRequest->getData())->toArray(),
            )
        );
    }

    /**
     * @param Task $task
     * @param TasksServiceInterface $tasksService
     * @return ResponseResource
     */
    public function show(
        Task $task,
        TasksServiceInterface $tasksService
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseCodesEnum::SUCCESS->value,
                [$tasksService->getTask($task->id)]
            )
        );
    }

    /**
     * @param Task $task
     * @param UpdateTaskRequest $updateTaskRequest
     * @param TasksServiceInterface $tasksService
     * @return ResponseResource
     * @throws \Exception
     */
    public function update(
        Task $task,
        UpdateTaskRequest $updateTaskRequest,
        TasksServiceInterface $tasksService
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                $tasksService->updateTask($updateTaskRequest->getData()),
                ResponseCodesEnum::SUCCESS->value,
                []
            )
        );
    }

    /**
     * @param Task $task
     * @param TasksServiceInterface $tasksService
     * @return ResponseResource
     */
    public function destroy(
        Task $task,
        TasksServiceInterface $tasksService
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                $tasksService->deleteTask($task->id),
                ResponseCodesEnum::SUCCESS->value,
                []
            )
        );
    }

}
