<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Defining fillable properties
    protected $fillable = [
        'user_id',  // The user assigned the task (agent/admin)
        'task_name', 
        'status',    // e.g., 'pending', 'completed'
        'due_date',  // Task's due date
    ];

    // Relationship to User (Admin or Agent)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
