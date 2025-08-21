<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use  HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
    'first_name',
    'last_name',
    'email',
    'phone',
    'password',
    'referrer_id',
    'residual_commission',
    'agent_id',
    'role',
    'address',
    'city',
    'state',
];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Accessor for the full name.
     *
     * @return string
     */
    public function getNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Mutator for setting the full name.
     *
     * @param string $value
     * @return void
     */
    public function setNameAttribute($value)
    {
        $parts = explode(' ', $value, 2);
        $this->attributes['first_name'] = $parts[0];
        $this->attributes['last_name'] = $parts[1] ?? '';
    }

    /**
     * Check if the user is an admin.
     *
     * @return bool
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if the user is an agent.
     *
     * @return bool
     */
    public function isAgent()
    {
        return $this->role === 'agent';
    }

    public function referrer()
{
    return $this->belongsTo(User::class, 'referrer_id');
}

public function recruits()
{
    return $this->hasMany(User::class, 'referrer_id');
}

public function commissions()
{
    return $this->hasMany(Commission::class, 'user_id');
}

public function sales()
{
    return $this->hasMany(Sale::class, 'agent_id');
}
    
public function messagesSent()
{
    return $this->hasMany(Message::class, 'sender_id');
}

public function messagesReceived()
{
    return $this->hasMany(Message::class, 'receiver_id');
}

public function downlineAgents()
{
    return $this->hasMany(User::class, 'referrer_id'); // recruiter -> agents
}

public function recruiter()
{
    return $this->belongsTo(User::class, 'referrer_id'); // agent -> recruiter
}

    
}

