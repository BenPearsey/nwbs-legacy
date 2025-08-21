<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    // This function sends a message using the GHL API.
    public function sendMessage(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|string',
            'message'         => 'required|string',
        ]);

        $conversationId = $request->input('conversation_id');
        $message = $request->input('message');

        // Use the access token that was stored during the OAuth flow.
        // For demonstration, we'll use an environment variable or config value.
        $accessToken = config('services.ghl.api_key');  // Replace with stored token in a real implementation.
        $locationId = config('services.ghl.location_id'); // Ensure this is set in your .env

        // Construct the API URL for sending a message.
        $url = "https://rest.gohighlevel.com/v1/conversations/messages";

        // Prepare the payload (adjust keys as per GHL API documentation).
        $payload = [
            'conversationId' => $conversationId,
            'locationId'     => $locationId,
            'body'           => $message,
            'direction'      => 'OUTBOUND',    // Message sent from the agent portal
            'source'         => 'CUSTOM_PORTAL',
        ];

        // Call the GHL API.
        $response = Http::withToken($accessToken)->post($url, $payload);

        if ($response->failed()) {
            Log::error('Error sending message', $response->json());
            return response()->json(['error' => 'Failed to send message'], $response->status());
        }

        // Optionally, store the message in your local database for chat history.
        // For now, just return the API response.
        return response()->json($response->json());
    }

    // This function retrieves messages for a conversation.
    // You can either fetch from GHL API directly or from your local database if you store messages.
    public function getMessages(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|string',
        ]);

        $conversationId = $request->input('conversation_id');
        $accessToken = config('services.ghl.api_key');  // Replace with your stored access token.
        $locationId = config('services.ghl.location_id');

        // Here we assume an endpoint exists to get conversation messages.
        // Example endpoint (verify with GHL documentation):
        $url = "https://rest.gohighlevel.com/v1/conversations/{$conversationId}/messages";

        $response = Http::withToken($accessToken)
            ->get($url, ['locationId' => $locationId]);

        if ($response->failed()) {
            Log::error('Error fetching messages', $response->json());
            return response()->json(['error' => 'Failed to retrieve messages'], $response->status());
        }

        $data = $response->json();
        // Assuming the API returns an array of messages in a 'data' field, or adjust accordingly.
        return response()->json(['messages' => $data['data'] ?? $data]);
    }
}
