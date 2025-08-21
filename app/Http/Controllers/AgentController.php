<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Activity;
use App\Models\Announcement;
use App\Helpers\RoleHelper;
use App\Models\Commission;
use App\Models\Client;
use App\Models\User;
use App\Models\Notification;
use App\Models\Training;
use App\Models\Document;
use App\Models\TrainingCategory;
use App\Models\DocumentCategory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Mail\AgentLoginInstructions;

class AgentController extends Controller
{
    public function dashboard()
    {
        if (!RoleHelper::isAgent()) {
            return redirect('/home')->with('error', 'You do not have agent access.');
        }

        $user = RoleHelper::currentUser();

        $totalSales       = Sale::where('agent_id', $user->id)->sum('sale_amount');
        $totalCommissions = Commission::where('user_id', $user->id)->sum('commission_amount');
        $downlineAgentsCount = User::where('referrer_id', $user->id)->count();
        $announcements       = Announcement::where('created_at', '>=', now()->subDays(30))
            ->latest()
            ->get();
        $recentUpdates       = Activity::where('user_id', $user->id)->latest()->take(5)->get();
        $notifications       = Notification::where('user_id', $user->id)->latest()->get();

        return view('agent.dashboard', compact(
            'totalSales',
            'totalCommissions',
            'downlineAgentsCount',
            'announcements',
            'recentUpdates',
            'notifications'
        ));
    }

    private function calculateProgress($agentId)
    {
        $totalSales = Sale::where('agent_id', $agentId)->count();
        $goal       = 100;
        return min(100, ($totalSales / $goal) * 100);
    }

    public function commissions()
    {
        $user               = auth()->user();
        $commissions        = $user->commissions;
        $totalCommissions   = $commissions->sum('commission_amount');
        $pendingCommissions = $commissions->where('status', 'pending')->sum('commission_amount');
        $paidCommissions    = $commissions->where('status', 'paid')->sum('commission_amount');
        $has1099            = false;

        return view('agent.commissions', compact(
            'totalCommissions',
            'pendingCommissions',
            'paidCommissions',
            'commissions',
            'has1099'
        ));
    }

    public function exportCommissions()
    {
        $user        = RoleHelper::currentUser();
        $commissions = Commission::where('user_id', $user->id)->get();

        $csvFileName = "commissions_" . now()->format('Y-m-d') . ".csv";
        $headers     = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=$csvFileName"
        ];

        $columns = ['Date', 'Amount', 'Type', 'Status'];

        $callback = function () use ($commissions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($commissions as $commission) {
                fputcsv($file, [
                    $commission->created_at->format('Y-m-d'),
                    $commission->commission_amount,
                    $commission->commission_type,
                    $commission->status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function download1099()
    {
        $user     = RoleHelper::currentUser();
        $filePath = storage_path("app/public/1099/{$user->agent_id}_1099.pdf");

        if (!file_exists($filePath)) {
            return redirect()->route('agent.commissions')
                ->with('error', '1099 form not available.');
        }

        return response()->download($filePath);
    }

    public function viewCommission($id)
    {
        $user       = RoleHelper::currentUser();
        $commission = Commission::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('agent.viewCommission', compact('commission'));
    }

    public function trainings()
    {
        $categories = TrainingCategory::where('role_access', 'agent')
            ->with(['trainings' => function ($query) {
                $query->where('role_access', 'agent');
            }])
            ->get();

        return view('agent.trainings', compact('categories'));
    }

    public function documents()
    {
        $categories = DocumentCategory::where('role_access', 'agent')
            ->with(['documents' => function ($query) {
                $query->where('role_access', 'agent');
            }])
            ->get();

        return view('agent.documents', compact('categories'));
    }

    public function support()
    {
        if (!RoleHelper::isAgent()) {
            return redirect('/home')->with('error', 'You do not have agent access.');
        }

        return view('agent.support');
    }

    public function downline()
    {
        $user                   = RoleHelper::currentUser();
        $downlineAgents         = User::where('referrer_id', $user->id)
            ->with(['sales', 'commissions'])
            ->get();
        $totalDownlineSales     = $downlineAgents->flatMap->sales->sum('sale_amount');
        $totalDownlineCommissions = $downlineAgents->flatMap->commissions->sum('commission_amount');

        return view('agent.downline', compact(
            'downlineAgents',
            'totalDownlineSales',
            'totalDownlineCommissions'
        ));
    }

    public function exportDownline()
    {
        $user            = RoleHelper::currentUser();
        $downlineAgents  = User::where('referrer_id', $user->agent_id)->get();

        $csvData = $downlineAgents->map(function ($agent) {
            $totalSales       = Sale::where('agent_id', $agent->id)->sum('sale_amount');
            $totalCommissions = Commission::where('user_id', $agent->id)->sum('commission_amount');

            return [
                'Name'             => $agent->name,
                'Email'            => $agent->email,
                'Total Sales'      => $totalSales,
                'Total Commissions'=> $totalCommissions,
                'Date Joined'      => $agent->created_at->format('Y-m-d'),
            ];
        });

        $filename = 'downline_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($csvData) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Email', 'Total Sales', 'Total Commissions', 'Date Joined']);
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function manageClients()
    {
        if (!RoleHelper::isAgent()) {
            return redirect('/home')->with('error', 'You do not have agent access.');
        }

        $user    = RoleHelper::currentUser();
        $clients = Client::where('agent_id', $user->id)->get();

        return view('agent.manageClients', compact('clients'));
    }

    public function profile()
    {
        if (!RoleHelper::isAgent()) {
            return redirect('/home')->with('error', 'You do not have agent access.');
        }

        return view('agent.profile');
    }

    public function updateProfile(Request $request)
    {
        if (!RoleHelper::isAgent()) {
            return redirect('/home')->with('error', 'You do not have agent access.');
        }

        $user = RoleHelper::currentUser();

        $validatedData = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:20',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name  = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->phone = $validatedData['phone'] ?? $user->phone;

        if (!empty($validatedData['password'])) {
            $user->password = bcrypt($validatedData['password']);
        }

        $user->save();

        return redirect()->route('agent.profile')
                         ->with('success', 'Profile updated successfully!');
    }

    public function submitSale()
    {
        return view('agent.submitSale');
    }

    public function addAgent()
    {
        return view('agent.addAgent');
    }

    public function sales()
    {
        $sales = Sale::where('agent_id', auth()->id())
            ->where('status', 'in_progress')
            ->get();

        return view('agent.sales.index', compact('sales'));
    }

    public function viewSale($id)
    {
        $sale = Sale::where('agent_id', auth()->id())
            ->where('id', $id)
            ->with(['client', 'product'])
            ->firstOrFail();

        return view('agent.sales.view', compact('sale'));
    }

    public function salesTracker()
    {
        $sales = Sale::where('agent_id', auth()->id())
            ->where('status', 'in_progress')
            ->with(['client', 'product'])
            ->get();

        return view('agent.sales-tracker', compact('sales'));
    }

    public function markAsRead($id)
    {
        NotificationHelper::markAsRead($id);
        return response()->json(['success' => true]);
    }

    public function addRecruit(Request $request)
    {
        try {
            // 1) Validate input, including new commission tiers
            $validated = $request->validate([
                'first_name'             => 'required|string|max:255',
                'last_name'              => 'required|string|max:255',
                'email'                  => 'required|email|unique:users,email',
                'phone'                  => 'required|string|max:15',
                'enhanced_commission'    => 'required|numeric|min:75',
                'premium_commission'     => 'required|numeric|min:125',
                'address'                => 'nullable|string|max:255',
                'city'                   => 'nullable|string|max:255',
                'state'                  => 'nullable|string|max:255',
                'zip_code'               => 'nullable|string|max:10',
            ]);

            // 2) Generate IDs & password
            $agentId           = strtoupper(Str::random(8));
            $temporaryPassword = Str::random(10);

            Log::info('New agent setup', ['agent_id' => $agentId, 'password' => $temporaryPassword]);

            // 3) Create user locally
            $recruit = User::create([
                'first_name'         => $validated['first_name'],
                'last_name'          => $validated['last_name'],
                'email'              => $validated['email'],
                'phone'              => $validated['phone'],
                'password'           => bcrypt($temporaryPassword),
                'address'            => $validated['address'] ?? null,
                'city'               => $validated['city'] ?? null,
                'state'              => $validated['state'] ?? null,
                'zip_code'           => $validated['zip_code'] ?? null,
                'referrer_id'        => auth()->user()->id,
                'agent_id'           => $agentId,
                'role'               => 'agent',
            ]);

            Log::info('Recruit created locally', ['recruit' => $recruit->toArray()]);

            // 4) Build GHL payload
            $ref = auth()->user();
            $ghlPayload = [
                'firstName'   => $validated['first_name'],
                'lastName'    => $validated['last_name'],
                'email'       => $validated['email'],
                'phone'       => $validated['phone'],
                'address1'    => $validated['address'] ?? '',
                'city'        => $validated['city'] ?? '',
                'state'       => $validated['state'] ?? '',
                'postalCode'  => $validated['zip_code'] ?? '',
                'customField' => [
                    'agent_id_portal'          => $agentId,
                    'upline_agent_id'          => $ref->agent_id,
                    'upline_full_name'         => $ref->name,
                    'upline_email'             => $ref->email,
                    'enhanced_commission'      => '$' . $validated['enhanced_commission'],
                    'premium_commission'       => '$' . $validated['premium_commission'],
                ],
            ];

            Log::info('Sending to GHL', ['payload' => $ghlPayload]);

            // 5) Send to GHL
            $apiUrl   = 'https://rest.gohighlevel.com/v1/contacts/';
            $apiKey   = env('GHL_API_KEY');
            $response = Http::withHeaders([
                'Authorization' => "Bearer $apiKey",
                'Content-Type'  => 'application/json',
            ])->post($apiUrl, $ghlPayload);

            Log::info('GHL response', ['response' => $response->json()]);

            if ($response->failed()) {
                throw new \Exception('GHL API call failed');
            }

            // 6) Fire optional webhook
            $webhookUrl      = 'https://services.leadconnectorhq.com/hooks/Y5Dbb7AMlatAyI3Sa03F/webhook-trigger/dd78669c-3058-4c38-a020-1b172fd97a10';
            $webhookResponse = Http::post($webhookUrl, $ghlPayload);
            Log::info('Webhook response', ['response' => $webhookResponse->json()]);

            // 7) Email login instructions
            Mail::to($validated['email'])->send(new AgentLoginInstructions([
                'name'      => $validated['first_name'] . ' ' . $validated['last_name'],
                'agent_id'  => $agentId,
                'email'     => $validated['email'],
                'password'  => $temporaryPassword,
                'login_url' => route('login'),
            ]));

            return redirect()->route('agent.success')
                             ->with('success', 'Recruit added successfully!');
        } catch (\Exception $e) {
            Log::error('Error adding recruit', ['error' => $e->getMessage()]);
            return redirect()->back()
                             ->withErrors('Failed to add recruit. Please try again.');
        }
    }
}
