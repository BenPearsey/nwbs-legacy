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

    <!-- Main Content -->
     <div class="main-content">
        <div class="dashboard-card w-full max-w-md mx-auto bg-gray-800 text-white p-6 rounded-lg shadow-lg">
            <h1 class="text-3xl font-semibold mb-6 text-center">Client Details</h1>
            <p><strong>Name:</strong> {{ $client->name }}</p>
            <p><strong>Email:</strong> {{ $client->email }}</p>
            <p><strong>Phone:</strong> {{ $client->phone }}</p>
            <p><strong>Address:</strong> {{ $client->address }}</p>
            <p><strong>Product:</strong> 
                @if ($client->product)
                    {{ $client->product->name }}
                @else
                    No product assigned
                @endif
            </p>
            <p><strong>Created At:</strong> {{ $client->created_at }}</p>
        </div>
    </div>
</div>
@endsection