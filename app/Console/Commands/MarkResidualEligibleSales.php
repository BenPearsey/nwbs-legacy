<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Sale;
use App\Models\Commission;
use Carbon\Carbon;

class MarkResidualEligibleSales extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sales:handle-monthly-residuals';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Handle residual commissions for sales on their due day each month';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Processing residual commissions for eligible sales...');

        // Get today's date and day of the month
        $today = Carbon::now();
        $dayOfMonth = $today->day;

        // Find all active sales that match today's day for residual payments
        $sales = Sale::where('status', 'active')
            ->where('is_residual_eligible', true)
            ->get();

        foreach ($sales as $sale) {
            // Get the sale date
            $saleDate = Carbon::parse($sale->created_at);

            // Check if today's day matches the day the sale was created
            if ($saleDate->day == $dayOfMonth) {
                $this->info("Processing residual commission for Sale ID {$sale->id}");

                // Pay residual to the agent
                $this->payResidual($sale);

                // Pay overrides up the chain
                $this->applyInfiniteOverrides($sale);
            }
        }

        $this->info('Residual commissions processing completed.');
    }

    /**
     * Pay the residual commission to the agent.
     *
     * @param Sale $sale
     */
    private function payResidual(Sale $sale)
    {
        $agent = $sale->agent;

        // Example residual commission for agent
        $residualCommission = $agent->residual_amount;

        Commission::create([
            'user_id'          => $agent->id,
            'sale_id'          => $sale->id,
            'commission_amount'=> $residualCommission,
            'commission_type'  => 'residual',
            'status'           => 'pending',
        ]);

        $this->info("Residual commission of {$residualCommission} paid to Agent ID: {$agent->id}");
    }

    /**
     * Apply infinite overrides up the chain to sponsors.
     *
     * @param Sale $sale
     */
    private function applyInfiniteOverrides(Sale $sale)
    {
        $currentUserId = $sale->agent->referrer_id;

        while ($currentUserId) {
            $sponsor = User::find($currentUserId);

            if (!$sponsor) {
                break; // No more sponsors in the chain
            }

            $overrideAmount = $sponsor->override_amount;

            if ($overrideAmount > 0) {
                Commission::create([
                    'user_id'          => $sponsor->id,
                    'sale_id'          => $sale->id,
                    'commission_amount'=> $overrideAmount,
                    'commission_type'  => 'override',
                    'status'           => 'pending',
                ]);

                $this->info("Override commission of {$overrideAmount} paid to Sponsor ID: {$sponsor->id}");
            }

            $currentUserId = $sponsor->referrer_id; // Move to the next sponsor
        }
    }
}

