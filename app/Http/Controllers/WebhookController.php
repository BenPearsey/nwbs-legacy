<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\Message;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    /**
     * Handle incoming webhook from GHL.
     */
    public function handleWebhook(Request $request)
    {
        // Log the incoming webhook payload for debugging
        Log::info('Received GHL Webhook:', $request->all());

        // Check if the payload is for updating ticket status
        if (isset($request->ticket_number) && isset($request->status)) {
            $this->updateTicketStatus($request);
        }

        // Check if the payload is for a new message
        if (isset($request->type) && $request->type === 'new_message') {
            $this->storeMessage($request);
        }

        return response()->json(['message' => 'Webhook processed successfully'], 200);
    }

    /**
     * Update the support ticket status based on GHL webhook data.
     */
    protected function updateTicketStatus(Request $request)
    {
        $data = $request->all();

        // Log the payload for debugging
        Log::info('Processing Ticket Status Update:', $data);

        if (!isset($data['ticket_number']) || !isset($data['status'])) {
            Log::error('Invalid Ticket Status Payload');
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        // Find the support ticket using the ticket_number
        $ticket = SupportTicket::where('ticket_number', $data['ticket_number'])->first();

        if (!$ticket) {
            Log::error('Ticket not found: ' . $data['ticket_number']);
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        // Update the ticket status
        $ticket->status = $data['status'];
        $ticket->save();

        Log::info('Ticket status updated successfully');
    }

    /**
     * Store a new message based on GHL webhook data.
     */
    protected function storeMessage(Request $request)
    {
        $data = $request->all();

        // Validate the payload
        if (!isset($data['sender_id']) || !isset($data['receiver_id']) || !isset($data['message'])) {
            Log::error('Invalid Message Payload');
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        // Create a new message
        Message::create([
            'sender_id' => $data['sender_id'],
            'receiver_id' => $data['receiver_id'],
            'content' => $data['message'],
        ]);

        Log::info('Message stored successfully');
    }
}
