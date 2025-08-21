
@extends('layouts.app')

@section('content')
<div class="dashboard-container">
      <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Dashboard</h2>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.dashboard') }}">Dashboard</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.sales.index') }}" class="active">Sales</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.manageAgents') }}">Manage Agents</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.manageClients') }}">Manage Clients</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.reports') }}">Reports</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.settings') }}">Settings</a>
    </div>
   
    <!-- Main Content -->
    <div class="main-content">
        <div class="dashboard-card bg-gray-800 text-white p-8 rounded-lg shadow-lg">
            <h1 class="text-3xl font-semibold mb-6">
                Viewing Sale #{{ $sale->id }}
            </h1>

            <p><strong>Client Name:</strong> 
                {{ optional($sale->client)->name ?? 'N/A' }}
            </p>
            <p><strong>Product:</strong>
                {{ optional($sale->product)->name ?? 'N/A' }}
            </p>
            <p><strong>Sale Amount:</strong>
                ${{ number_format($sale->sale_amount, 2) }}
            </p>
            <p><strong>Status:</strong> 
                {{ $sale->status ?? 'N/A' }}
            </p>

            {{-- If you have progress_details or progress_percentage --}}
            @if(!empty($sale->progress_details))
                <p><strong>Progress Details:</strong> {{ $sale->progress_details }}</p>
            @endif

            <br>
            <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.sales.tracker') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                Back to Sales Tracker
            </a>
        </div>
    </div>
</div>
@endsection
