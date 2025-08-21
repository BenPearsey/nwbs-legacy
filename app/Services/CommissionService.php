<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\Commission;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class CommissionService
{
    /**
     * Handle the residual commissions and infinite overrides.
     */
   public function handleMonthlyResiduals()
{
    // Get all active sales due for residual payment today
    $activeSales = Sale::where('status', 'active')
        ->whereDay('created_at', now()->day) // Ensure sale day matches today's day
        ->get();

    foreach ($activeSales as $sale) {
        // Get the agent associated with this sale
        $agent = $sale->agent;
        
      if ($sale->is_residual_eligible) {

        // Pay the agent's residual commission
        $this->payResidualCommission($agent, $sale);

        // Apply infinite overrides up the sponsor chain
        $this->applyInfiniteOverride($agent->referrer_id, $sale);
    }
    }
     Log::info('Monthly residuals processing complete.');
}

    /**
     * Pay the residual commission to the agent.
     *
     * @param \App\Models\User $agent
     * @param \App\Models\Sale $sale
     */
    private function payResidualCommission(User $agent, Sale $sale)
    {
        // Example residual commission for agent, could be dynamic
        $residualCommission = 100.00; // Set residual commission in dollars

        Commission::create([
            'user_id'          => $agent->id,
            'sale_id'          => $sale->id,
            'commission_amount'=> $residualCommission,
            'commission_type'  => 'residual',
            'status' => 'pending',
        ]);

        Log::info("Residual commission of $residualCommission paid to Agent ID: {$agent->id}");
    }

    /**
     * Apply infinite overrides up the chain to sponsors.
     *
     * @param int $currentUserId
     * @param \App\Models\Sale $sale
     */
    private function applyInfiniteOverride($currentUserId, Sale $sale)
    {
        while ($currentUserId) {
            $sponsor = User::find($currentUserId);
            if (!$sponsor) {
                break; // No more sponsors in the chain
            }

            $overrideAmount = $sponsor->override_amount; // Get the override amount set by the sponsor

            // If the sponsor has an override amount, pay the override
            if ($overrideAmount > 0) {
                Commission::create([
                    'user_id'          => $sponsor->id,
                    'sale_id'          => $sale->id,
                    'commission_amount'=> $overrideAmount,
                    'commission_type'  => 'override',
                ]);

                Log::info("Override commission of $overrideAmount paid to Sponsor ID: {$sponsor->id}");
            }

            // Move up the chain to the next sponsor
            $currentUserId = $sponsor->referrer_id;
        }
    }
}
