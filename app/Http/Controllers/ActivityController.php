<?php

namespace App\Http\Controllers;

use App\Models\Activity;  // Import the Activity model
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    // Method to fetch all recent activities
    public function index()
    {
        $activities = Activity::all();  // You can modify this query as needed
        return view('admin.activities.index', compact('activities'));
    }

    // Additional methods can be added for activities
}
