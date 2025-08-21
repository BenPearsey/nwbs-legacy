<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class GhlService
{
    protected $apiKey;
    protected $locationId;

    public function __construct()
    {
        // Possibly load from config .env
        $this->apiKey = config('services.ghl.api_key'); 
        $this->locationId = config('services.ghl.location_id');
    }

    public function sendMessageToGhl($contactId, $message)
    {
        // GHL's endpoint for conversation messages (check the docs for the exact URL)
        $url = "https://rest.gohighlevel.com/v1/conversations/messages";

        $payload = [
            "contactId"   => $contactId,        // GHL Contact ID
            "locationId"  => $this->locationId, // GHL location (sub-account)
            "body"        => $message,          // The actual message text
            "direction"   => "INBOUND",         // Mark as 'INBOUND' so GHL sees it as from the contact
            "source"      => "CUSTOM_PORTAL",   // Label for clarity
        ];

        $response = Http::withToken($this->apiKey)
            ->post($url, $payload);

        return $response->json();
    }
}
