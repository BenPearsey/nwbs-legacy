<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GhlConversationController extends Controller
{
    protected $apiKey;
    protected $locationId;

    public function __construct()
    {
        // Load GHL API Key & Location ID from config or env
        $this->apiKey     = config('services.ghl.api_key');
        $this->locationId = config('services.ghl.location_id');
    }

    /**
     * Retrieve conversation details by conversation ID.
     * Example: GET /ghl/conversation?conversation_id=CONVERSATION_ID_HERE
     */
    public function getConversation(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|string',
        ]);

        $conversationId = $request->input('conversation_id');

        // GHL endpoint to get a conversation
        $url = "https://rest.gohighlevel.com/v1/conversations/{$conversationId}";

        $response = Http::withToken($this->apiKey)->get($url, [
            'locationId' => $this->locationId,
        ]);

        $data = $response->json();

        return response()->json([
            'location_id'         => $this->locationId,
            'conversation_id'     => $conversationId,
            'conversation_details'=> $data,
        ]);
    }

    /**
     * Send an (OUTBOUND) message to a specific conversation in GHL.
     * Example: POST /ghl/conversation/send
     * Payload:
     * {
     *   "conversation_id": "CONVERSATION_ID_HERE",
     *   "message": "Your message text",
     *   "agent_id": "AGENT_ID (optional)"
     * }
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|string',
            'message'         => 'required|string',
        ]);

        $conversationId = $request->input('conversation_id');
        $message        = $request->input('message');
        $agentId        = $request->input('agent_id'); // optional

        // GHL endpoint for sending a message
        $url = "https://rest.gohighlevel.com/v1/conversations/messages";

        // Prepare the payload
        $payload = [
            'conversationId' => $conversationId,
            'locationId'     => $this->locationId, 
            'body'           => $message,
            'direction'      => 'OUTBOUND',     // from agent -> admin
            'source'         => 'CUSTOM_PORTAL', // label identifying your portal
        ];

        // Optionally include the agentId if you want GHL to see which agent is sending
        if ($agentId) {
            $payload['agentId'] = $agentId;
        }

        $response = Http::withToken($this->apiKey)->post($url, $payload);
        $data = $response->json();

        return response()->json([
            'location_id'      => $this->locationId,
            'conversation_id'  => $conversationId,
            'message_response' => $data,
        ]);
    }

    /**
     * Handle inbound messages POSTed by GHL's custom conversation provider.
     * Example: POST /ghl/conversation/inbound
     * This is your Delivery URL for inbound messages from GHL.
     */
    public function handleInboundMessage(Request $request)
    {
        // Log the entire payload so you can see what GHL sends you
        Log::info('Inbound message from GHL:', $request->all());

        // Typically, GHL sends fields like conversationId, body, senderId, etc.
        // Adjust the code below to match actual payload keys.
        $conversationId = $request->input('conversationId');
        $body          = $request->input('body');
        $senderId      = $request->input('senderId');
        $senderName    = $request->input('senderName') ?? 'Admin';

        // You might store this inbound message in your database so agents can see it.
        // If you have a Message model & table, do something like:
        /*
        Message::create([
            'conversation_id' => $conversationId,
            'sender'          => 'admin',   // or 'inbound'
            'agent_id'        => null,      // no agent here
            'body'            => $body,
        ]);
        */

        // Return a JSON response so GHL knows you've received the message
        return response()->json(['status' => 'ok'], 200);
    }
}

