<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();
        $tomorrow = now()->addDay()->toDateString();
        $twoDaysAgo = now()->subDays(2)->toDateString();

        $tasks = [
            ['title' => 'Submit IT0049 activity',      'status' => 'pending',   'task_date' => $today],
            ['title' => 'Review Laravel routing notes', 'status' => 'pending',   'task_date' => $today],
            ['title' => 'Group meeting for capstone',   'status' => 'done',      'task_date' => $today],
            ['title' => 'Finish Blade views',           'status' => 'done',      'task_date' => $yesterday],
            ['title' => 'Push project to GitHub',       'status' => 'done',      'task_date' => $yesterday],
            ['title' => 'Write README',                 'status' => 'pending',   'task_date' => $yesterday],
            ['title' => 'Deploy the application',       'status' => 'pending',   'task_date' => $tomorrow],
            ['title' => 'Prepare for quiz',             'status' => 'pending',   'task_date' => $tomorrow],
            ['title' => 'Install Laravel and Composer', 'status' => 'done',      'task_date' => $twoDaysAgo],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}