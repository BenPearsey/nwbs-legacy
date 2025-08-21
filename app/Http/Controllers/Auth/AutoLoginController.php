<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\User;
use App\Helpers\RoleHelper;

class AutoLoginController extends Controller
{
    public function autoLogin(Request $request)
    {
        // 1) Get the email from the query params (passed from GHL)
        $ghlEmail = $request->query('ghl_email');
        
        // 2) If no email param, we can't identify the user
        if (!$ghlEmail) {
            Log::error('No ghl_email query parameter provided by GHL.');
            return response('Unauthorized: No user info provided.', 401);
        }

        // 3) Find matching user in your local DB
        $user = User::where('email', $ghlEmail)->first();
        if (!$user) {
            Log::error('No matching user found in DB.', [
                'ghl_email' => $ghlEmail
            ]);
            return response('Unauthorized: No user with that email.', 401);
        }

        // 4) Log in
        Auth::login($user);

        // 5) Check if admin
        if (!RoleHelper::isAdmin()) {
            Log::error('User is not admin.', [
                'email' => $ghlEmail
            ]);
            return response('Unauthorized: Not an admin.', 401);
        }

        // 6) If all good, log success
        Log::info('User logged in successfully.', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);

        // 7) Return a Blade that iframes the real admin dashboard
        $dashboardUrl = 'https://portal.noworrybizsolutions.com/admin/dashboard';
        return view('dashboard-iframe', compact('dashboardUrl'));
    }
    
    public function autoLoginAgent(Request $request)
{
    $ghlEmail = $request->query('ghl_email');

    if (!$ghlEmail) {
        Log::error('No ghl_email query parameter provided by GHL.');
        return response('Unauthorized: No user info provided.', 401);
    }

    $user = User::where('email', $ghlEmail)->first();

    if (!$user) {
        Log::error('No matching user found in DB.', ['ghl_email' => $ghlEmail]);
        return response('Unauthorized: No user with that email.', 401);
    }

    Auth::login($user);

    if (!RoleHelper::isAgent()) {
        Log::error('User is not agent.', ['email' => $ghlEmail]);
        return response('Unauthorized: Not an agent.', 401);
    }

    Log::info('Agent logged in successfully.', [
        'user_id' => $user->id,
        'email' => $user->email
    ]);

$dashboardUrl = 'https://portal.noworrybizsolutions.com/agent/dashboard?embedded=1';
    return view('dashboard-iframe', compact('dashboardUrl'));

}

}

