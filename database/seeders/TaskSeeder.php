<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Enum\TaskStatusEnum;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'title' => 'Buy groceries',
            'description' => 'Milk, Eggs, Bread',
        ]);

        Task::create([
            'title' => 'Read a book',
            'description' => 'Finish reading Laravel documentation',
        ]);

        Task::create([
            'title' => 'Exercise',
            'description' => 'Go for a 30-minute run',
            'status' => TaskStatusEnum::COMPLETED->value,
        ]);
    }
}
