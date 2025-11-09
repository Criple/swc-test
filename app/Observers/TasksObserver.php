<?php

namespace App\Observers;

use App\Mail\TaskCreated;
use App\Models\Task;
use Illuminate\Support\Facades\Mail;

class TasksObserver
{
    /**
     * Handle the Task "created" event.
     *
     * @param  Task  $task
     * @return void
     */
    public function created(Task $task)
    {
        Mail::to('test@test.test')->send(new TaskCreated($task));
    }
}
