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

<div>
    <h1>Edit Override Amount for {{ $agent->name }}</h1>
    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.updateOverride', $agent->id) }}" method="POST">
        @csrf
        <label for="override_amount">Override Amount ($):</label>
        <input type="number" name="override_amount" step="0.01" value="{{ $agent->override_amount }}" required>
        <button type="submit">Save</button>
    </form>
</div>
@endsection