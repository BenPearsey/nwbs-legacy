@extends('layouts.app')

@section('content')
    <div class="dashboard-container">
        <!-- Sidebar -->
       <div class="sidebar">
    <h2>Admin Dashboard</h2>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.sales.index') }}" class="{{ request()->routeIs('admin.sales.index') ? 'active' : '' }}">Sales</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.manageAgents') }}" class="{{ request()->routeIs('admin.manageAgents') ? 'active' : '' }}">Manage Agents</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.manageClients') }}" class="{{ request()->routeIs('admin.manageClients') ? 'active' : '' }}">Manage Clients</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.commissions') }}" class="{{ request()->routeIs('admin.commissions') ? 'active' : '' }}">Commissions</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.marketing.index') }}" class="{{ request()->routeIs('admin.marketing.index') ? 'active' : '' }}">Manage Marketing</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.tickets') }}" class="{{ request()->routeIs('admin.tickets') ? 'active' : '' }}">Support Tickets</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">Reports</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">Settings</a>
</div>


    <!-- Main Content -->
    <div class="main-content">
        <h1 class="text-3xl font-semibold mb-6">Reports</h1>

        <!-- Stats Overview -->
        <div class="stats-container mb-6">
            <div class="stats-box">
                <h3>Total Sales</h3>
                <p>${{ number_format($totalSales, 2) }}</p>
            </div>
            <div class="stats-box">
                <h3>Total Agents</h3>
                <p>{{ $totalAgents }}</p>
            </div>
            <div class="stats-box">
                <h3>Total Clients</h3>
                <p>{{ $totalClients }}</p>
            </div>
        </div>

        <!-- Sales Report Table -->
        <div class="reports-container mb-6">
            <h2 class="text-xl font-semibold mb-4">Sales Report</h2>
            <table class="w-full bg-gray-800 text-white rounded-lg shadow-lg">
                <thead>
                    <tr>
                        <th class="p-2">Date</th>
                        <th class="p-2">Total Sales</th>
                        <th class="p-2">Agent</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($salesData as $sale)
                        <tr>
                            <td class="p-2">{{ $sale->date }}</td>
                            <td class="p-2">${{ number_format($sale->total_sales, 2) }}</td>
                            <td class="p-2">{{ $sale->agent_name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Export Button -->
        <div class="export-container">
            <h2 class="text-xl font-semibold mb-4">Export Reports</h2>
            <p class="text-gray-300 mb-4">Download detailed reports for offline analysis.</p>
            <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.exportReports') }}" class="bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">Export CSV</a>
        </div>
    </div>
</div>
@endsection

