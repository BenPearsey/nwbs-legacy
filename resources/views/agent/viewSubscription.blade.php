@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Agent Dashboard</h2>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.dashboard') }}" class="active">Dashboard</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.manageClients') }}">Manage Clients</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.commissions') }}">Commissions</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.downline') }}">Downline</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.documents') }}">Documents</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.trainings') }}">Training</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.support') }}">Support</a>
    </div>


    <div class="main-content">
        <div class="dashboard-card bg-gray-800 text-white p-8 rounded-lg shadow-lg">
            <h1 class="text-4xl font-semibold mb-6">Subscription Details</h1>

            @if($client->subscription)
                <p><strong>Product:</strong> {{ $client->subscription->product->name }}</p>
                <p><strong>Start Date:</strong> {{ $client->subscription->start_date->format('M d, Y') }}</p>
                <p><strong>Renewal Date:</strong> {{ $client->subscription->renewal_date->format('M d, Y') }}</p>
            @else
                <p>No subscription found for this client.</p>
            @endif
        </div>
    </div>
</div>
@endsection