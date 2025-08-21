<?php

namespace App\Http\Controllers;

use App\Models\Task;  // Import the Task model
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Method to fetch all tasks or pending tasks
    public function index()
    {
        $tasks = Task::all();  // You can modify this query as needed
        return view('admin.tasks.index', compact('tasks'));
    }

    // Additional methods can be added to create/update tasks as needed
}
