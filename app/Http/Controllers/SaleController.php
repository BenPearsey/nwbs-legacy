<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Commission;
use App\Models\Client;
use App\Models\User;
use App\Services\CommissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SaleController extends Controller
{
    protected $commissionService;

    public function __construct(CommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }

    public function payMonthlyCommissions()
    {
        $this->commissionService->handleMonthlyResiduals();
        return response()->json(['message' => 'Commissions processed successfully!']);
    }

    public function create(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'agent_id' => 'required|exists:users,id',
            'sale_amount' => 'required|numeric',
            'client_id' => 'required|exists:clients,id',
            'is_first_month' => 'required|boolean',
            'product_id' => 'required|exists:products,id',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'zip' => 'nullable|string',
        ]);

        // Update the client's address information
        $client = Client::find($request->client_id);
        $client->update([
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'zip' => $request->zip,
        ]);

        // Create the sale record
        $sale = Sale::create([
            'agent_id' => $request->agent_id,
            'client_id' => $request->client_id,
            'sale_amount' => $request->sale_amount,
            'is_first_month' => $request->is_first_month,
            'product_id' => $request->product_id,
        ]);

        // Log sale creation
        Log::info('Sale created successfully', ['sale' => $sale]);

        // Send sale data to GHL
        $this->updateGHL($sale);

        // Get the agent by ID
        $agent = User::find($sale->agent_id);

        // Calculate the commission based on first month or residual
        $commissionAmount = $sale->is_first_month
            ? $agent->first_month_commission
            : $agent->residual_commission;

        // Create commission record
        $commission = new Commission();
        $commission->user_id = $agent->id;
        $commission->sale_id = $sale->id;
        $commission->commission_amount = $commissionAmount;
        $commission->commission_type = $sale->is_first_month ? 'first_month' : 'residual';
        $commission->save();

        Log::info('Commission created successfully', ['commission' => $commission]);

        // Check if agent has a referrer and calculate their override commission
        if ($agent->referrer_id) {
            $referrer = User::where('id', $agent->referrer_id)->first();
            if ($referrer) {
                $referrerCommissionAmount = $commissionAmount * 0.10; // 10% override
                $referrerCommission = new Commission();
                $referrerCommission->user_id = $referrer->id;
                $referrerCommission->sale_id = $sale->id;
                $referrerCommission->commission_amount = $referrerCommissionAmount;
                $referrerCommission->commission_type = 'override';
                $referrerCommission->save();

                Log::info('Referrer commission created successfully', [
                    'referrer_commission' => $referrerCommission,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Sale, commission, and GHL data processed successfully.',
        ]);
    }

    /**
     * Update GHL with sale data.
     *
     * @param \App\Models\Sale $sale
     * @return void
     */
    private function updateGHL($sale)
    {
        Log::info('updateGHL called', ['sale_id' => $sale->id]);

        $saleData = [
            'client_id' => $sale->client->id,
            'sale_id' => $sale->id,
            'sale_amount' => $sale->sale_amount,
            'product_id' => $sale->product_id,
            'agent_id' => $sale->agent_id,
            'address' => $sale->client->address,
            'city' => $sale->client->city,
            'state' => $sale->client->state,
            'zip' => $sale->client->zip,
            'is_first_month' => $sale->is_first_month,
        ];

        Log::info('GHL Payload', $saleData);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('GHL_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post('https://api.gohighlevel.com/v1/custom-object/sales', $saleData);

            // Log the response
            Log::info('GHL Response:', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            if (!$response->successful()) {
                Log::error('GHL Sale Creation Failed:', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('GHL Sale Creation Exception:', ['message' => $e->getMessage()]);
        }
    }
}
