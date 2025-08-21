<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',            // <== store the agent's integer ID here
        'sale_id',
        'commission_amount',
        'commission_type',
        // if you want a 'status' column (pending, paid, etc.), you could add it here too
    ];

    // Belongs to the "user" model (agent)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Or if you prefer naming it "agent"
    // public function agent()
    // {
    //     return $this->belongsTo(User::class, 'user_id');
    // }

    // Relationship to a sale
    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }
}
