<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Helpers\RoleHelper;

class ContactController extends Controller
{
    /**
     * Show the contact form.
     */
    public function showContactForm()
    {
        if (!RoleHelper::isAgent(auth()->user()) && !RoleHelper::isAdmin(auth()->user())) {
            abort(403, 'Unauthorized action.');
        }

        return view('agent.submitSale');
    }

    /**
     * Handle new-client intake + webhook + redirect.
     */
    public function createContact(Request $request)
    {
        if (!RoleHelper::isAgent(auth()->user()) && !RoleHelper::isAdmin(auth()->user())) {
            abort(403, 'Unauthorized action.');
        }

        // ─── 1) VALIDATION ──────────────────────────────────────────────────────
        $validated = $request->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'business_name' => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'phone'         => 'required|string|max:15',
            'address'       => 'nullable|string|max:255',
            'city'          => 'required|string|max:255',
            'state'         => 'required|string|max:255',
            'postal_code'   => 'required|string|max:20',
            'agent_name'    => 'nullable|string|max:255',
            'agent_code'    => 'nullable|string|max:255',
            'sale_type'     => 'required|in:In-Person,Remote',
            'product_tier'  => 'required|in:Enhanced Reputation Management,Premium Reputation Management',
        ]);

        // ─── 2) PREP GHL PAYLOAD ───────────────────────────────────────────────
        $requestData = [
            'firstName'   => $validated['first_name'],
            'lastName'    => $validated['last_name'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'],
            'companyName' => $validated['business_name'],
            'address1'    => $validated['address'],
            'city'        => $validated['city'],
            'state'       => $validated['state'],
            'postalCode'  => $validated['postal_code'],
            'sale_type'   => $validated['sale_type'],
            'customField' => [
                'agent_name' => $validated['agent_name'],
                'agent_id'   => $validated['agent_code'],
                // NEW → maps to {{ contact.product }} in GHL
                'product'    => $validated['product_tier'],
            ],
        ];

        Log::info('GHL API Request', $requestData);

        // ─── 3) PUSH TO GHL + SECONDARY WEBHOOK ────────────────────────────────
        $apiUrl = 'https://rest.gohighlevel.com/v1/contacts/';
        $apiKey = env('GHL_API_KEY');

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$apiKey}",
            'Content-Type'  => 'application/json',
        ])->post($apiUrl, $requestData);

        Log::info('GHL API Response', $response->json());

        $webhookUrl = 'https://services.leadconnectorhq.com/hooks/Y5Dbb7AMlatAyI3Sa03F/webhook-trigger/NpVNo3So7xZ8y5qYwhyl';
        Http::post($webhookUrl, $requestData);

        // ─── 4) HANDLE SUCCESS / FAILURE ───────────────────────────────────────
        if ($response->failed()) {
            Log::error('GHL API Error', ['status' => $response->status(), 'body' => $response->body()]);
            return back()->withErrors('Failed to create contact: ' . $response->body());
        }

        // Map product tier → funnel URL (for In-Person only)
        $funnelUrls = [
            'Enhanced Reputation Management' => 'https://app.noworrymarketing.com/v2/preview/v8uWD6RAVhPq6bkIv59N',
            'Premium Reputation Management'  => 'https://app.noworrymarketing.com/v2/preview/XxAFAwVSSHGAR45Sa56F',
        ];

        if ($validated['sale_type'] === 'In-Person') {
            return redirect($funnelUrls[$validated['product_tier']]);
        }

        // Remote sale → show popup instructions
        return view('agent.remotePopup');
    }
}
