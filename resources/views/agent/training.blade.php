@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    <!-- Sidebar -->
<div class="sidebar">
    <h2>Agent Dashboard</h2>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.dashboard') }}" class="{{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.manageClients') }}" class="{{ request()->routeIs('agent.manageClients') ? 'active' : '' }}">Manage Clients</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.commissions') }}" class="{{ request()->routeIs('agent.commissions') ? 'active' : '' }}">Commissions</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.downline') }}" class="{{ request()->routeIs('agent.downline') ? 'active' : '' }}">Downline</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.documents') }}" class="{{ request()->routeIs('agent.documents') ? 'active' : '' }}">Documents</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.training') }}" class="{{ request()->routeIs('agent.training') ? 'active' : '' }}">Training</a>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.support') }}" class="{{ request()->routeIs('agent.support') ? 'active' : '' }}">Support</a>
</div>

    <div class="main-content">
        <h1 class="text-3xl font-semibold mb-6">Training</h1>
        <p>Access training materials and resources here.</p>
    </div>
</div>
@endsection
