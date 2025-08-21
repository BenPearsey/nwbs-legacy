<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'zip',
        'agent_id', // Ensure this field exists if using agent-client relationships
    ];

    // Define relationship with the User (Agent) model if applicable
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
