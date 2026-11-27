<?php

namespace App\Http\Controllers;

use App\Models\Task;

class TaskController extends Controller
{
    public function today()
    {
        $tasks = Task::today()->get();

        return view('welcome', ['tasks' => $tasks]);
    }

    public function index()
    {
        $tasks = Task::orderBy('task_date')->get();

        return view('tasks', ['tasks' => $tasks]);
    }
}