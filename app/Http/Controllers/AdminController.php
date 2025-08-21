<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Contract;
use App\Models\Task;
use App\Models\Activity;
use App\Models\Client;
use App\Models\Commission;
use App\Models\Announcement;
use App\Models\Training;
use App\Models\Document;
use App\Models\TrainingCategory;
use App\Models\DocumentCategory;
use Illuminate\Http\Request;
use App\Helpers\RoleHelper;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;


class AdminController extends Controller
{
    public function dashboard()
    {
        if (!RoleHelper::isAdmin()) {
            return redirect('/home')->with('error', 'You do not have admin access.');
        }

        $activeUsers = User::where('role', 'agent')->count();
        $totalSales = Sale::sum('sale_amount');
        $pendingTasks = Task::where('status', 'pending')->count();
        $recentActivities = Activity::latest()->take(5)->get();
        $products = Product::all();
        $agents = User::where('role', 'agent')->get(); // Fetch all agents

        return view('admin.dashboard', compact(
            'activeUsers', 
            'totalSales', 
            'pendingTasks', 
            'recentActivities', 
            'products', 
            'agents'
        ));
    }

    public function showCreateAgentForm()
    {
        if (!RoleHelper::isAdmin()) {
            return redirect('/home')->with('error', 'You do not have admin access.');
        }

        $products = Product::all();
        return view('admin.createAgent', compact('products'));
    }

    public function createAgent(Request $request)
    {
        // Validate the request data
        
        $validatedData = $request->validate([
            'first_name'              => 'required|string|max:255',
            'last_name'               => 'required|string|max:255',
            'email'                   => 'required|email|unique:users,email',
            'product_id'              => 'required|exists:products,id',
            'first_month_commission'  => 'required|numeric',
            'residual_commission'     => 'required|numeric',
            'referrer_id'             => 'nullable|exists:users,id',
            'address'                 => 'nullable|string|max:255',
            'dob'                     => 'nullable|date',
            'ssn'                     => 'nullable|string|max:255',
        ]);

        // Generate a unique agent_id (string) if you still need it
        $agentId = 'AGENT-' . strtoupper(Str::random(8));

        // Create the new agent in the users table
        $agent = new User();
        $agent->first_name              = $request->first_name;
        $agent->last_name               = $request->last_name;
        $agent->name                    = $request->first_name . ' ' . $request->last_name; // Set name field
        $agent->email                   = $request->email;
        $agent->role                    = 'agent';
        $agent->password                = bcrypt(Str::random(10));
        $agent->agent_id                = $agentId; // If you store a custom string
        $agent->product_id              = $request->product_id;
        $agent->first_month_commission  = $request->first_month_commission;
        $agent->residual_commission     = $request->residual_commission;
        $agent->referrer_id             = $request->referrer_id; // The agent's referrer (can be null)
        $agent->address                 = $request->address;
        $agent->dob                     = $request->dob;
        $agent->ssn                     = $request->ssn;
        $agent->save(); // Save the agent to the database

        return redirect()->route('admin.manageAgents')
            ->with('success', 'Agent created successfully! Agent ID: ' . $agentId);
    }

    public function manageAgents()
    {
        if (!RoleHelper::isAdmin()) {
            return redirect('/home')->with('error', 'You do not have admin access.');
        }

        $agents = User::where('role', 'agent')->get();
        return view('admin.manageAgents', compact('agents'));
    }

    public function editAgent($id)
    {
        if (!RoleHelper::isAdmin()) {
            return redirect('/home')->with('error', 'Unauthorized access.');
        }

        $agent = User::where('role', 'agent')->findOrFail($id);
        return view('admin.editAgent', compact('agent'));
    }

    public function updateAgent(Request $request, $id)
    {
        // Validate incoming data
        $validatedData = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $id,
            'status' => 'required|in:active,inactive',
            'address'=> 'nullable|string|max:255',
            'dob'    => 'nullable|date',
            'ssn'    => 'nullable|string|max:255',
        ]);

        // Find the user by ID and ensure the role is "agent"
        $user = User::where('id', $id)->where('role', 'agent')->firstOrFail();

        // Update user data
        $user->name      = $validatedData['name'];
        $user->email     = $validatedData['email'];
        $user->status    = $validatedData['status'];
        $user->address   = $validatedData['address'];
        $user->dob       = $validatedData['dob'];
        $user->ssn       = $validatedData['ssn'];
        $user->save(); // Save changes to the database

        return redirect()->route('admin.manageAgents')
            ->with('success', 'Agent updated successfully!');
    }

    public function uploadDocuments($agentId)
    {
        if (!RoleHelper::isAdmin()) {
            return redirect('/home')->with('error', 'You do not have admin access.');
        }

        $agent = User::findOrFail($agentId);
        return view('admin.uploadDocuments', compact('agent'));
    }

    public function storeDocuments(Request $request, $agentId)
    {
        if (!RoleHelper::isAdmin()) {
            return redirect('/home')->with('error', 'You do not have admin access.');
        }

        $request->validate([
            'document' => 'required|mimes:pdf,jpeg,png,jpg,docx|max:10240',
        ]);

        $path = $request->file('document')
            ->storeAs('documents', $agentId . '_' . time() . '.' . $request->file('document')->extension(), 'public');

        Contract::create([
            'agent_id'      => $agentId,
            'document_type' => 'W9',
            'file_path'     => $path,
        ]);
    }

    
    // SALES
    // 1) Show all sales (in-progress vs completed) for admin
    public function showAllSales()
    {
        // If you need to ensure admin role, do so here:
        // if (!RoleHelper::isAdmin()) { ... }

        // In-progress
        $inProgressSales = Sale::where('status', 'in_progress')
            ->with(['client', 'agent'])
            ->get();

        // Completed
        $completedSales = Sale::where('status', 'completed')
            ->with(['client', 'agent'])
            ->get();

        // Return the Blade: resources/views/admin/sales/index.blade.php
        return view('admin.sales.index', compact('inProgressSales', 'completedSales'));
    }

    // 2) Show the "Add New Sale" form (if you need a separate route for that)
/**
 * Show the "Add New Sale" form.
 */
public function createSaleForm()
{
    $agents   = User::where('role', 'agent')->get();
    $products = Product::all(); // If you have a products table
    return view('admin.sales.create', compact('agents', 'products'));
}

/**
 * Store a newly created sale (client + sale) in the database.
 */
public function storeSale(Request $request)
{
    Log::info('Sales Data Received:', $request->all());

    // 1) Validate required fields
    $validated = $this->validate($request, [
        'client_name'   => 'required|string|max:255',
        'business_name' => 'required|string|max:255',
        'address'       => 'required|string',
        'phone'         => 'required|string|max:15',
        'email'         => 'required|email|max:255',
        'agent_id'      => 'required|exists:users,id',
        'base_price'    => 'required|numeric',
        'shipping_fee'  => 'nullable|numeric',
        'processing_fee'=> 'nullable|numeric',
        'product_id'    => 'nullable|exists:products,id',  // If a product is selected
    ]);

    try {
        // 2) Create the Client
        $client = Client::create([
            'name'     => $validated['client_name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'],
            'address'  => $validated['address'],
            'agent_id' => $validated['agent_id'], 
        ]);
        Log::info('Client created successfully:', $client->toArray());

        // 3) Calculate the sale amount
        $basePrice     = $validated['base_price'];
        $shippingFee   = $validated['shipping_fee']   ?? 0;
        $processingFee = $validated['processing_fee'] ?? 0;
        $saleAmount    = $basePrice + $shippingFee;

        // 4) Create the Sale record
        $saleData = [
            'agent_id'    => $validated['agent_id'],
            'client_id'   => $client->id,
            'sale_amount' => $saleAmount,
            'status'      => 'in_progress', // so it appears under in-progress sales
            'product_id'  => $validated['product_id'] ?? null, // if no product is chosen, stays null
        ];

        $sale = Sale::create($saleData);
        Log::info('Sale created successfully:', $sale->toArray());

        // 5) (Optional) Create Commission
        $commissionAmount = $basePrice - $processingFee;
        Commission::create([
            'user_id'          => $validated['agent_id'],
            'sale_id'          => $sale->id,
            'commission_amount'=> $commissionAmount,
            'commission_type'  => 'first_month',
        ]);
        Log::info('Commission created successfully.');

        // 6) Return success
        return redirect()->back()->with('success', 'Sale added successfully.');
    } 
    catch (\Exception $e) {
        Log::error('Error in storeSale: ' . $e->getMessage());
        return redirect()->back()->withErrors('Failed to add sale. Please try again.');
    }
}


    // 4) Show the "Update Sale" form (admin/sales-update.blade.php)
    public function updateSaleProgress($saleId)
    {
        $sale = Sale::findOrFail($saleId);
        return view('admin.sales-update', compact('sale'));
    }

    // 5) Save the updated progress (status, progress_details, progress_percentage)
    public function saveSaleProgress(Request $request, $saleId)
    {
        $request->validate([
            'status'             => 'required|in:in_progress,completed',
            'progress_details'   => 'nullable|string',
            'progress_percentage'=> 'nullable|numeric',
        ]);

        $sale = Sale::findOrFail($saleId);

        // Update the fields (make sure your 'sales' table has these columns)
        $sale->update([
            'status'             => $request->input('status'),
            'progress_details'   => $request->input('progress_details'),    // or ignore if no column
            'progress_percentage'=> $request->input('progress_percentage'), // or ignore if no column
        ]);

        return redirect()->route('admin.sales.index')
            ->with('success', 'Sale updated successfully!');
    }

    // 6) Mark a sale "complete" from the Sales list
    public function markSaleComplete($id)
    {
        $sale = Sale::findOrFail($id);
        $sale->update(['status' => 'completed']);

        return redirect()->route('admin.sales.index')
            ->with('success', 'Sale marked as completed.');
    }


    // PROFILE
    public function profile()
    {
        return view('admin.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validate input
        $validatedData = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'phone'    => 'nullable|string|max:20',
        ]);

        // Update user fields
        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        if ($request->phone) {
            $user->phone = $request->phone;
        }

        $user->save();

        return redirect()->route('admin.profile')
            ->with('success', 'Profile updated successfully!');
    }

    public function manageClients()
    {
        if (!RoleHelper::isAdmin()) {
            return redirect('/home')->with('error', 'You do not have admin access.');
        }

        $clients = Client::with('agent')->get();
        $totalClients        = $clients->count();
        $clientsWithAgents   = $clients->whereNotNull('agent_id')->count();
        $unassignedClients   = $clients->whereNull('agent_id')->count();

        return view('admin.manageClients', compact(
            'clients',
            'totalClients',
            'clientsWithAgents',
            'unassignedClients'
        ));
    }

    public function createClient()
    {
        $agents = User::where('role', 'agent')->get();
        return view('admin.createClient', compact('agents'));
    }

    public function storeClient(Request $request)
    {
        // Validate the input
        $validatedData = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:clients,email',
            'phone'    => 'required|string|max:255',
            'address'  => 'nullable|string|max:255',
            'agent_id' => 'nullable|exists:users,id',
        ]);

        // Create the client
        $client = Client::create([
            'name'     => $validatedData['name'],
            'email'    => $validatedData['email'],
            'phone'    => $validatedData['phone'],
            'address'  => $validatedData['address'],
            'agent_id' => $validatedData['agent_id'] ?? null,
        ]);

        return redirect()->route('admin.manageClients')
            ->with('success', 'Client added successfully!');
    }

    // REPORTS
    public function reports()
    {
        $salesData = Sale::join('users', 'sales.agent_id', '=', 'users.id')
            ->selectRaw('DATE(sales.created_at) as date, SUM(sales.sale_amount) as total_sales, CONCAT(users.first_name, " ", users.last_name) as agent_name')
            ->groupBy('date', 'users.id')
            ->orderBy('date', 'desc')
            ->get();

        $totalSales  = Sale::sum('sale_amount');
        $totalAgents = User::where('role', 'agent')->count();
        $totalClients= Client::count();

        return view('admin.reports', compact(
            'salesData',
            'totalSales',
            'totalAgents',
            'totalClients'
        ));
    }

    public function exportReports()
    {
        $salesData = Sale::join('users', 'sales.agent_id', '=', 'users.id')
            ->selectRaw('DATE(sales.created_at) as date, SUM(sales.sale_amount) as total_sales, CONCAT(users.first_name, " ", users.last_name) as agent_name')
            ->groupBy('date', 'users.id')
            ->orderBy('date', 'desc')
            ->get();

        $filename = "sales_report_" . now()->format('Y-m-d_H-i-s') . ".csv";
        $headers  = ['Content-Type' => 'text/csv'];
        $output   = fopen('php://output', 'w');

        header('Content-Disposition: attachment; filename="' . $filename . '"');
        fputcsv($output, ['Date', 'Total Sales', 'Agent']);
        foreach ($salesData as $sale) {
            fputcsv($output, [$sale->date, $sale->total_sales, $sale->agent_name]);
        }

        fclose($output);
        exit;
    }

    public function editClient($id)
    {
        $client = Client::findOrFail($id);
        $agents = User::where('role', 'agent')->get();

        return view('admin.editClient', compact('client', 'agents'));
    }

    public function updateClient(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $validatedData = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:clients,email,' . $client->id,
            'phone'    => 'required|string|max:255',
            'address'  => 'nullable|string|max:255',
            'agent_id' => 'nullable|exists:users,id',
        ]);

        $client->update($validatedData);

        return redirect()->route('admin.manageClients')
            ->with('success', 'Client updated successfully!');
    }

    public function settings()
    {
        $settings = [
            'enable_agent_registration' => true,
            'require_agent_approval'    => false,
            'enable_client_portal'      => true,
            'notify_on_agent_signup'    => true,
            'notify_on_client_assignment'=> true,
        ];

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'enable_agent_registration' => 'required|boolean',
            'require_agent_approval'    => 'required|boolean',
            'enable_client_portal'      => 'required|boolean',
        ]);

        return redirect()->route('admin.settings')
            ->with('success', 'Platform settings updated successfully!');
    }

    public function updateNotifications(Request $request)
    {
        $request->validate([
            'notify_on_agent_signup'    => 'required|boolean',
            'notify_on_client_assignment'=> 'required|boolean',
        ]);

        return redirect()->route('admin.settings')
            ->with('success', 'Notification preferences updated successfully!');
    }

    public function exportStats()
    {
        if (!RoleHelper::isAdmin()) {
            return redirect('/home')->with('error', 'You do not have admin access.');
        }
        // Export logic here
    }

public function announcements(Request $request)
{
    if (!RoleHelper::isAdmin()) {
        return redirect('/home')->with('error', 'You do not have admin access.');
    }

    $announcements = Announcement::latest()->get();
    return view('admin.announcements', compact('announcements'));
}

public function storeAnnouncement(Request $request)
{
    if (!RoleHelper::isAdmin()) {
        return redirect('/home')->with('error', 'You do not have admin access.');
    }

    $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'nullable|string',
        'file' => 'nullable|file|mimes:jpg,png,mp4,avi|max:10240', // Accept images or videos up to 10MB
        'link' => 'nullable|url',
    ]);

    // Handle file upload
    $filePath = null;
    if ($request->hasFile('file')) {
        $filePath = $request->file('file')->store('announcements', 'public');
    }

    // Create announcement
    Announcement::create([
        'title' => $request->title,
        'body' => $request->body,
        'file_path' => $filePath,
        'link' => $request->link,
    ]);

    return redirect()->route('admin.announcements')->with('success', 'Announcement created successfully.');
}
    
    public function editAnnouncement($id)
{
    if (!RoleHelper::isAdmin()) {
        return redirect('/home')->with('error', 'You do not have admin access.');
    }

    $announcement = Announcement::findOrFail($id);
    return view('admin.editAnnouncement', compact('announcement'));
}

public function updateAnnouncement(Request $request, $id)
{
    if (!RoleHelper::isAdmin()) {
        return redirect('/home')->with('error', 'You do not have admin access.');
    }

    $announcement = Announcement::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'nullable|string',
        'file' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf,docx',
        'link' => 'nullable|url',
    ]);

    $announcement->title = $request->title;
    $announcement->body = $request->body;

    if ($request->hasFile('file')) {
        $filePath = $request->file('file')->store('announcements', 'public');
        $announcement->file_path = $filePath;
    }

    $announcement->link = $request->link;
    $announcement->save();

    return redirect()->route('admin.announcements')->with('success', 'Announcement updated successfully.');
}

public function deleteAnnouncement($id)
{
    if (!RoleHelper::isAdmin()) {
        return redirect('/home')->with('error', 'You do not have admin access.');
    }

    $announcement = Announcement::findOrFail($id);

    // Delete file if it exists
    if ($announcement->file_path && \Storage::exists('public/' . $announcement->file_path)) {
        \Storage::delete('public/' . $announcement->file_path);
    }

    $announcement->delete();

    return redirect()->route('admin.announcements')->with('success', 'Announcement deleted successfully.');
}


    //Trainings
    public function trainings()
    {
        $categories = TrainingCategory::where('role_access', 'admin')
            ->with([
                'trainings' => function ($query) {
                    $query->where('role_access', 'admin');
                }
            ])
            ->get();

        return view('admin.trainings', compact('categories'));
    }

    //Documents
    public function documents()
    {
        $categories = DocumentCategory::where('role_access', 'admin')
            ->with([
                'documents' => function ($query) {
                    $query->where('role_access', 'admin');
                }
            ])
            ->get();

        return view('admin.documents', compact('categories'));
    }

    //Mark as Read
    public function markAsRead($id)
    {
        NotificationHelper::markAsRead($id);
        return response()->json(['success' => true]);
    }
    
    public function editOverride($id)
{
    $agent = User::findOrFail($id);
    return view('admin.editOverrideAmount', compact('agent'));
}

public function updateOverride(Request $request, $id)
{
    $agent = User::findOrFail($id);

    $validated = $request->validate([
        'override_amount' => 'required|numeric|min:0',
    ]);

    $agent->override_amount = $validated['override_amount'];
    $agent->save();

    return redirect()->route('admin.manageAgents')->with('success', 'Override amount updated!');
}

public function updateCommissionStatus($id)
{
    $commission = Commission::findOrFail($id);
    $commission->status = 'paid';
    $commission->save();

    return redirect()->back()->with('success', 'Commission status updated successfully!');
}

public function commissions()
{
    // Fetch all commissions from the database
    $commissions = Commission::with(['user', 'sale'])->get();

    // Calculate summary statistics
    $totalCommissions = $commissions->sum('commission_amount');
    $pendingCommissions = $commissions->where('status', 'pending')->sum('commission_amount');
    $paidCommissions = $commissions->where('status', 'paid')->sum('commission_amount');

    // Pass data to the view
    return view('admin.commissions', compact('commissions', 'totalCommissions', 'pendingCommissions', 'paidCommissions'));
}
public function approveCommission($id)
{
    try {
        // Find the commission by its ID
        $commission = Commission::findOrFail($id);

        // Check if the commission is pending
        if ($commission->status !== 'pending') {
            return redirect()->back()->withErrors('Only pending commissions can be approved.');
        }

        // Mark the commission as paid
        $commission->status = 'paid';
        $commission->save();

        return redirect()->back()->with('success', 'Commission approved successfully.');
    } catch (\Exception $e) {
        return redirect()->back()->withErrors('Failed to approve the commission: ' . $e->getMessage());
    }
}

}
