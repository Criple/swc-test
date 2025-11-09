<?php

namespace App\Services\Enums\Tasks;

enum TasksStatusesEnum: string
{
    case PLANNED = 'planned';
    case IN_PROGRESS = 'in_progress';
    case DONE = 'done';
}
