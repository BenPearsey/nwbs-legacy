<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OAuthController extends Controller
{
    public function handleGhlCallback(Request $request)
    {
        // Retrieve the authorization code from the query string
        $code = $request->query('code');
        if (!$code) {
            return response()->json(['error' => 'Authorization code is missing.'], 400);
        }

        // Exchange the authorization code for an access token.
        // (Use the standard token endpoint. Verify with your documentation if this is correct.)
        $tokenUrl = "https://services.leadconnectorhq.com/oauth/token";

        $response = Http::asForm()->post($tokenUrl, [
            'grant_type'    => 'authorization_code',
            'client_id'     => '67a7ac259ec2bb7f8ed9d4db-m6wqmooo',
            'client_secret' => '699778a8-5730-426d-ba5e-1fd0c5731594',
            'redirect_uri'  => 'https://portal.noworrybizsolutions.com/oauth/callback/gohighlevel',
            'code'          => $code,
        ]);

        $data = $response->json();

        if ($response->failed()) {
            Log::error('Token exchange failed', $data);
            return response()->json(['error' => 'Token exchange failed', 'details' => $data], $response->status());
        }

        // At this point, the access token (and refresh token) have been received.
        // In a real application, you would store these tokens securely.
        return response()->json($data);
    }
}
