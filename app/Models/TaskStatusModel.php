<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaskStatusModel extends Model
{

    protected $table = 'task_statuses';

    protected $fillable = [
        'name'
    ];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

}
