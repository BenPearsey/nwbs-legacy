<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Helpers\RoleHelper;
use App\Helpers\NotificationHelper;

class SupportController extends Controller
{
public function agentIndex()
{
    $tickets = SupportTicket::where('user_id', auth()->id())->get();
    return view('agent.support', compact('tickets'));
}



    public function adminIndex()
    {
        $tickets = SupportTicket::with('user')->get();
        return view('admin.tickets', compact('tickets'));
    }

public function submitTicket(Request $request)
{
    $request->validate([
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    // Generate a unique random ticket number (ensuring it starts above 1000)
    do {
        $ticketNumber = random_int(1001, 9999); // Adjust the range as needed
    } while (SupportTicket::where('ticket_number', $ticketNumber)->exists());

    $ticket = SupportTicket::create([
        'user_id'       => auth()->id(),
        'subject'       => $request->subject,
        'message'       => $request->message,
        'status'        => 'open',
        'ticket_number' => $ticketNumber,
    ]);
    
    // Retrieve the authenticated agent's details
    $agent = auth()->user();
    
    // ... continue with the rest of your code (webhook, notifications, etc.)



// Prepare webhook data with agent details included
$webhookData = [
    'ticket_id'     => $ticket->id,
    'ticket_number' => $ticket->ticket_number,
    'user_id'       => $ticket->user_id,
    'subject'       => $ticket->subject,
    'message'       => $ticket->message,
    'status'        => $ticket->status,
    'agent_name'    => $agent->name,
    'agent_id'      => $agent->agent_id,  // Ensure your user model has this property
    'agent_email'   => $agent->email,
];

// Send the webhook request to GHL
$webhookUrl = 'https://services.leadconnectorhq.com/hooks/Y5Dbb7AMlatAyI3Sa03F/webhook-trigger/e735c7d0-25dd-414a-a5bd-9edb0170ca48';
$webhookResponse = \Illuminate\Support\Facades\Http::post($webhookUrl, $webhookData);
\Log::info('Support Ticket Webhook Response:', ['response' => $webhookResponse->json()]);


    NotificationHelper::createGlobalNotification(
        'New support ticket from ' . auth()->user()->name,
        'A new support ticket has been submitted by ' . auth()->user()->name,
        route('admin.tickets.view', $ticket->id),
        'support'
    );

    return redirect()->route('agent.support')->with('success', 'Ticket submitted successfully.');
}

public function viewTicket($id)
{
    $ticket = SupportTicket::with(['user', 'comments.user'])->findOrFail($id);
    return view('admin.ticket-view', compact('ticket'));
}


public function agentViewTicket($id)
{
    // Ensure the ticket belongs to the logged-in agent
    $ticket = SupportTicket::where('id', $id)
        ->where('user_id', auth()->id())
        ->with('comments') // Ensure related comments are included
        ->firstOrFail();

    return view('agent.ticket-view', compact('ticket'));
}



public function addComment(Request $request, $id)
{
    $ticket = SupportTicket::findOrFail($id);
    $ticket->comments()->create([
        'user_id' => auth()->id(),
        'message' => $request->message,
    ]);

    return redirect()->route('admin.tickets.view', $id)->with('success', 'Comment added successfully.');
}

public function resolveTicket(Request $request, $id)
{
    $ticket = SupportTicket::findOrFail($id);
    $ticket->update([
        'status' => 'resolved',
        'admin_response' => $request->admin_response,
    ]);

    // Notify the agent of the ticket resolution
   NotificationHelper::createUserNotification(
    $ticket->user_id,
    'Support Ticket Resolved',
    'Your ticket "' . $ticket->subject . '" has been resolved. Click here to view the details.',
    route('agent.support.ticket', $ticket->id), // Correct link for agent ticket
    'support' // Type set as 'support'
);

    // Redirect back to the admin ticket list or specific ticket view
    return redirect()->route('admin.tickets')->with('success', 'Ticket resolved successfully.');
}
}

