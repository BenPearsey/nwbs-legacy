@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    <div class="sidebar">
        <h2>Agent Dashboard</h2>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.dashboard') }}">Dashboard</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.manageClients') }}">Manage Clients</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.commissions') }}">Commissions</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.downline') }}">Downline</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.documents') }}">Documents</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.trainings') }}">Training</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.support') }}" class="active">Support</a>
    </div>

    <div class="main-content">

<div class="container">
    <h2>Support Ticket Details</h2>
    <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
    <p><strong>Message:</strong> {{ $ticket->message }}</p>
    <p><strong>Status:</strong> {{ ucfirst($ticket->status) }}</p>
    <p><strong>Resolved By Admin:</strong> {{ $ticket->admin_response ?? 'N/A' }}</p>
    <p><strong>Submitted On:</strong> {{ $ticket->created_at->format('F d, Y H:i') }}</p>
</div>

</div>
@endsection