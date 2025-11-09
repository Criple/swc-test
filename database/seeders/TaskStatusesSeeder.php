<?php

namespace Database\Seeders;

use App\Models\TaskStatusModel;
use App\Services\Enums\Tasks\TasksStatusesEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskStatusesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (TasksStatusesEnum::cases() as $statusCase) {
            TaskStatusModel::create([
                'name' => $statusCase->value,
            ]);
        }
    }
}
