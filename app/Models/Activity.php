<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    // Defining fillable properties
    protected $fillable = [
        'user_id', // The user (agent or admin) performing the activity
        'message',  // Activity message, such as "Agent created" or "Sale completed"
        'activity_type', // e.g., 'sale', 'login', 'document upload'
    ];

    // Relationship to User (Admin or Agent)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
