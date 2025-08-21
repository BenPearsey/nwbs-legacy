<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'agent_id', 'title', 'description', 'file_path', 'uploaded_by', 'role_access', 'category_id'
    ];

    // Define the agent relationship
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
