<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class RoleHelper
{
    // Check if the user is an admin
    public static function isAdmin()
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    // Check if the user is an agent
    public static function isAgent()
    {
        return Auth::check() && Auth::user()->role === 'agent';
    }

     // Get the current authenticated user
    public static function currentUser()
    {
        return Auth::user();
    }
}
    


