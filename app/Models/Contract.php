<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id', 'document_type', 'file_path'
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
