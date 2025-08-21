<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Auth\AutoLoginController;
use App\Http\Controllers\TrainingController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Helpers\RoleHelper;
use App\Services\GhlService;
use App\Http\Controllers\GhlConversationController;
use App\Http\Controllers\OAuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\MessageController;









// Authentication routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Password Reset Routes
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// Home Route
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Admin Profile Route
Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');

// Agent Profile Route
    //Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::put('/admin/profile', [AdminController::class, 'updateProfile'])->name('admin.updateProfile');

// Admin Dashboard Route
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');


// Redirect based on user role
Route::middleware('auth')->get('/redirect', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('agent.dashboard');
});

// W9 or contract uploads
Route::post('/agent/contract/upload', [ContractController::class, 'store'])->name('contract.store');

// Routes for managing agents
//Route::get('/admin/manage-agents', [AdminController::class, 'manageAgents'])->name('admin.manageAgents');
Route::get('/admin/edit-agent/{id}', [AdminController::class, 'editAgent'])->name('admin.editAgent');
Route::post('/admin/createAgent', [AdminController::class, 'createAgent'])->name('admin.createAgent'); // Create new agent (POST)
Route::get('/admin/createAgent', [AdminController::class, 'showCreateAgentForm'])->name('admin.show-createAgent'); // Show form to create new agent (GET)
Route::post('/admin/update-agent/{id}', [AdminController::class, 'updateAgent'])->name('admin.updateAgent'); // Update agent details (POST)
Route::delete('/admin/delete-agent/{id}', [AdminController::class, 'deleteAgent'])->name('admin.deleteAgent'); // Delete agent (DELETE)

// Sale creation
Route::post('/create-sale', [SaleController::class, 'create'])->name('sale.create');



// Show a list of all sales — grouped by in-progress vs. completed
Route::get('/admin/sales', [AdminController::class, 'showAllSales'])->name('admin.sales.index');
Route::get('/admin/sales/create', [AdminController::class, 'createSaleForm'])->name('admin.sales.create');
Route::post('/admin/sales/store', [AdminController::class, 'storeSale'])->name('admin.sales.store');
Route::get('/admin/sales/{sale}/update', [AdminController::class, 'updateSaleProgress'])
    ->name('admin.sales.update');

Route::post('/admin/sales/{sale}/update', [AdminController::class, 'saveSaleProgress'])
    ->name('admin.sales.saveProgress');

// Mark sale complete
Route::patch('/admin/sales/{sale}/complete', [AdminController::class, 'markSaleComplete'])
    ->name('admin.sales.complete');


// For agent commissions page
Route::get('/agent/commissions', [AgentController::class, 'commissions'])->name('agent.commissions');
Route::put('admin/commissions/{id}', [AdminController::class, 'updateCommissionStatus'])->name('admin.updateCommissionStatus');
Route::get('admin/commissions', [AdminController::class, 'commissions'])->name('admin.commissions');
Route::put('admin/commissions/{id}/approve', [AdminController::class, 'approveCommission'])->name('admin.approveCommission');


// For file uploads page (admin)
Route::get('/admin/documents', [DocumentController::class, 'indexForAdmin'])->name('admin.documents');
Route::post('/admin/documents/upload', [DocumentController::class, 'upload'])->name('admin.uploadDocuments');
Route::delete('/admin/documents/{id}', [DocumentController::class, 'delete'])->name('admin.deleteDocument');



// For admin agent management page
Route::get('/admin/agents', [AdminController::class, 'manageAgents'])->name('admin.manageAgents');
Route::get('/admin/edit-agent/{id}', [AdminController::class, 'editAgent'])->name('admin.editAgent');
Route::post('/admin/update-agent/{id}', [AdminController::class, 'updateAgent'])->name('admin.updateAgent');


// *** New routes for profile and client management ***
Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
Route::patch('/admin/profile', [AdminController::class, 'updateProfile'])->name('admin.updateProfile');

// Client Management Routes
Route::get('/admin/manageClients', [AdminController::class, 'manageClients'])->name('admin.manageClients');
Route::get('/admin/createClient', [AdminController::class, 'createClient'])->name('admin.createClient');
Route::post('/admin/storeClient', [AdminController::class, 'storeClient'])->name('admin.storeClient');
Route::get('/admin/editClient/{id}', [AdminController::class, 'editClient'])->name('admin.editClient');
Route::delete('/admin/deleteClient/{id}', [AdminController::class, 'deleteClient'])->name('admin.deleteClient');
Route::put('/admin/updateClient/{id}', [AdminController::class, 'updateClient'])->name('admin.updateClient');

// Email Verification Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', [\App\Http\Controllers\Auth\VerifyEmailController::class, '__invoke'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    })->middleware(['throttle:6,1'])->name('verification.send');
});

// Reports and Settings
Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
Route::get('/admin/exportReports', [AdminController::class, 'exportReports'])->name('admin.exportReports');

Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
Route::put('/admin/settings', [AdminController::class, 'updateSettings'])->name('admin.updateSettings');
Route::put('/admin/notifications', [AdminController::class, 'updateNotifications'])->name('admin.updateNotifications');

//Export stats
Route::post('/admin/export-stats', [AdminController::class, 'exportStats'])->name('admin.exportStats');

//Announcements
Route::get('/admin/announcements', [AdminController::class, 'announcements'])->name('admin.announcements');
Route::post('/admin/announcements', [AdminController::class, 'storeAnnouncement'])->name('admin.storeAnnouncement');
Route::get('/admin/announcement/{id}/edit', [AdminController::class, 'editAnnouncement'])->name('admin.editAnnouncement');
Route::put('/admin/announcement/{id}', [AdminController::class, 'updateAnnouncement'])->name('admin.updateAnnouncement');
Route::delete('/admin/announcement/{id}', [AdminController::class, 'deleteAnnouncement'])->name('admin.deleteAnnouncement');

//Training
Route::get('/admin/trainings/manage', [TrainingController::class, 'indexForAdmins'])->name('admin.trainings.manage');
Route::post('/admin/trainings/upload', [TrainingController::class, 'upload'])->name('admin.training.upload');
Route::delete('/admin/trainings/{id}', [TrainingController::class, 'delete'])->name('admin.training.delete');


//Support Tickets
Route::get('/admin/tickets', [SupportController::class, 'adminIndex'])->name('admin.tickets');
Route::patch('/admin/tickets/{id}/resolve', [SupportController::class, 'resolveTicket'])->name('admin.tickets.resolve');
Route::get('/admin/tickets/{id}', [SupportController::class, 'viewTicket'])->name('admin.tickets.view');
Route::post('/admin/tickets/{id}/comment', [SupportController::class, 'addComment'])->name('admin.tickets.comment');

//Override
Route::get('/admin/agents/{id}/editOverride', [AdminController::class, 'editOverride'])->name('admin.editOverride');
Route::post('/admin/agents/{id}/updateOverride', [AdminController::class, 'updateOverride'])->name('admin.updateOverride');


//Agents

    Route::get('agent/dashboard', [AgentController::class, 'dashboard'])->name('agent.dashboard');
    Route::get('/agent/commissions', [AgentController::class, 'commissions'])->name('agent.commissions');
    Route::get('/agent/commissions/export', [AgentController::class, 'exportCommissions'])->name('agent.exportCommissions');
    Route::get('/agent/commissions/1099', [AgentController::class, 'download1099'])->name('agent.download1099');
    Route::get('/agent/commissions/{id}', [AgentController::class, 'viewCommission'])->name('agent.viewCommission');
    Route::get('agent/clients', [AgentController::class, 'manageClients'])->name('agent.manageClients');
    Route::get('agent/clients/create', [AgentController::class, 'createClient'])->name('agent.createClient');
    Route::post('agent/clients', [AgentController::class, 'storeClient'])->name('agent.storeClient');
    Route::get('agent/clients/{id}/edit', [AgentController::class, 'editClient'])->name('agent.editClient');
    Route::put('agent/clients/{id}', [AgentController::class, 'updateClient'])->name('agent.updateClient');
    Route::get('/agent/client/{id}', [AgentController::class, 'viewClient'])->name('agent.viewClient');
    Route::get('agent/announcements', [AgentController::class, 'announcements'])->name('agent.announcements');
    Route::get('agent/profile', [AgentController::class, 'profile'])->name('agent.profile');
    Route::put('agent/profile', [AgentController::class, 'updateProfile'])->name('agent.updateProfile');
    Route::get('agent/downline', [AgentController::class, 'downline'])->name('agent.downline');
    Route::get('/agent/export-downline', [AgentController::class, 'exportDownline'])->name('agent.exportDownline');
    Route::get('agent/documents', [AgentController::class, 'documents'])->name('agent.documents');
Route::get('/agent/trainings', [TrainingController::class, 'indexForAgents'])->name('agent.trainings');
Route::get('agent/trainings/video/{id}', [TrainingController::class, 'showVideo'])->name('agent.trainings.video');
    Route::get('agent/support', [AgentController::class, 'support'])->name('agent.support');
    Route::get('/agent/submitSale', [AgentController::class, 'submitSale'])->name('agent.submitSale');
    Route::get('/agent/sales', [AgentController::class, 'sales'])->name('agent.sales.index');
    Route::get('/agent/sales-tracker', [AgentController::class, 'salesTracker'])->name('agent.sales.tracker');
    Route::get('/agent/addAgent', [AgentController::class, 'addAgent'])->name('agent.addAgent');
    Route::post('/agent/add-recruit', [AgentController::class, 'addRecruit'])->name('agent.addRecruit');
Route::get('/agent/success', function () {
    return view('agent.success');
})->name('agent.success');
    Route::get('/agent/support', [SupportController::class, 'agentIndex'])->name('agent.support');
    Route::post('/agent/support', [SupportController::class, 'submitTicket'])->name('agent.support.submit');
    Route::get('/agent/tickets/{id}', [SupportController::class, 'agentViewTicket'])->name('agent.support.ticket');
    Route::get('/agent/tickets/{id}', [SupportController::class, 'agentViewTicket'])->name('agent.tickets.view');
    Route::get('agent/support/tickets/{id}', [SupportController::class, 'viewTicket'])->name('agent.support.ticket');
    Route::get('/agent/sales/{id}', [AgentController::class, 'viewSale'])->name('agent.sales.view');
    Route::get('/agent/documents', [DocumentController::class, 'indexForAgent'])->name('agent.documents');

    
    //monthly commisions
   
Route::get('/process-monthly-commissions', [SalesController::class, 'payMonthlyCommissions']);


// Marketing Material
    // Agent View

    Route::get('agent/marketing', [MarketingMaterialController::class, 'indexForAgents'])->name('agent.marketing.index');


// Admin View

    Route::get('admin/marketing', [MarketingMaterialController::class, 'indexForAdmins'])->name('admin.marketing.index');
    Route::get('admin/marketing/create', [MarketingMaterialController::class, 'create'])->name('admin.marketing.create');
    Route::post('admin/marketing', [MarketingMaterialController::class, 'store'])->name('admin.marketing.store');
    Route::delete('admin/marketing/{id}', [MarketingMaterialController::class, 'destroy'])->name('admin.marketing.destroy');
    Route::post('/admin/marketing/upload', [MarketingMaterialController::class, 'upload'])->name('admin.uploadMarketing');
    Route::delete('/admin/marketing/{id}', [MarketingMaterialController::class, 'delete'])->name('admin.deleteMarketing');



Route::post('/notifications/{notification}/markAsRead', [NotificationController::class, 'markAsRead']);
Route::post('/notifications/{notification}/delete', [NotificationController::class, 'delete']);


Route::get('/agent/submitSale', [ContactController::class, 'showContactForm'])->name('agent.submitSale');
Route::post('/create-contact', [ContactController::class, 'createContact'])->name('create.contact');

Route::get('/auto-login', [AutoLoginController::class, 'autoLogin'])->name('auto.login');
Route::get('/agent/auto-login', [AutoLoginController::class, 'autoLoginAgent']);




Route::get('/test-email', function () {
    $details = [
        'title' => 'Test Email',
        'body' => 'This is a test email from your Laravel application.'
    ];

    Mail::raw($details['body'], function ($message) use ($details) {
        $message->to('benjaminpearsey@gmail.com')
                ->subject($details['title']);
    });

    return 'Email Sent!';
});

Route::post('/webhook/ghl', [WebhookController::class, 'handleWebhook'])
    ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);





Route::post('/webhook/messages/send', function (Request $request) {
    $validated = $request->validate([
        'sender_id' => 'required|integer',
        'receiver_id' => 'required|integer',
        'content' => 'required|string',
    ]);

    $attachmentPath = null;
    if ($request->hasFile('attachment')) {
        $attachmentPath = $request->file('attachment')->store('attachments');
    }

    $message = \App\Models\Message::create([
        'sender_id' => $validated['sender_id'],
        'receiver_id' => $validated['receiver_id'],
        'content' => $validated['content'],
        'attachment' => $attachmentPath,
    ]);

    return response()->json(['status' => 'success', 'message' => $message]);
});

// NEW route for GHL conversation webhooks
Route::post('/webhook/ghl-conversation', [GhlConversationController::class, 'handleWebhook'])
    ->name('webhook.ghl.conversation')
    ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

// GET: Retrieve conversation details
Route::get('/ghl/conversation', [GhlConversationController::class, 'getConversation'])
    ->name('ghl.conversation.get');

// POST (Outbound): Send a message to GHL
Route::post('/ghl/conversation/send', [GhlConversationController::class, 'sendMessage'])
    ->name('ghl.conversation.send');

// POST (Inbound): GHL posts inbound messages here
Route::post('/ghl/conversation/inbound', [GhlConversationController::class, 'handleInboundMessage'])
    ->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
    ->name('ghl.conversation.inbound');

Route::get('/oauth/callback/gohighlevel', [OAuthController::class, 'handleGhlCallback'])
    ->name('oauth.callback.gohighlevel');
    
    Route::get('/agent/chat', function () {
    // Pass any required data to the view (like announcements, stats, etc. if needed)
    return view('agent.chat');
})->name('agent.chat');

Route::post('/agent/chat/send', [ChatController::class, 'sendMessage'])->name('agent.chat.send');
Route::get('agent/chat/messages', [ChatController::class, 'getMessages'])->name('agent.chat.messages');






/* -----------------------------------------------------------------
 | Authenticated Message UI
 | -----------------------------------------------------------------*/
Route::middleware('auth')->group(function () {

    /* universal entry point (decides view by role) */
    Route::get('/messages', [MessageController::class, 'index'])
         ->name('messages.index');

    /* ---------------- ADMIN ---------------- */
    Route::prefix('admin')->name('admin.')->group(function () {
        /* open conversation with any user */
        Route::get('/messages/{user}', [MessageController::class, 'view'])
             ->name('messages.view');   // route('admin.messages.view', $user)

        /* send message (admin) */
        Route::post('/messages/send',  [MessageController::class, 'send'])
             ->name('messages.send');   // route('admin.messages.send')
    });

    /* ------------- TOP-LEVEL AGENT (RECRUITER) ------------- */
Route::middleware('auth')
      ->prefix('recruiter')
      ->name('recruiter.')          // <-- prefix
      ->group(function () {
          Route::get('/messages',        [MessageController::class, 'index'])
                ->name('messages.index');

          Route::get('/messages/{user}', [MessageController::class, 'view'])
                ->name('messages.view'); // <-- so full name = recruiter.messages.view

          Route::post('/messages/send',  [MessageController::class, 'send'])
                ->name('messages.send');
      });


    /* ---------------- REGULAR AGENT ---------------- */
    Route::prefix('agent')->name('agent.')->group(function () {
        /* agents only POST to their recruiter */
        Route::post('/messages/send', [MessageController::class, 'send'])
             ->name('messages.send');   // route('agent.messages.send')
    });
});

/* -----------------------------------------------------------------
 | Optional JSON Inbox API (for AJAX / Inertia)
 * -----------------------------------------------------------------*/
Route::middleware('auth:sanctum')
     ->get('/api/messages', [MessageController::class, 'apiIndex'])
     ->name('api.messages');
