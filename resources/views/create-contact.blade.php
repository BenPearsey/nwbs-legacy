@php
    use App\Helpers\RoleHelper;
@endphp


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
    <form method="POST" action="{{ \App\Helpers\RouteHelper::embeddedRoute('create.contact') }}">
        @csrf

        @if(RoleHelper::isAgent(auth()->user()))
            <!-- Prefilled Agent Name -->
            <label for="agent_name">Agent Name:</label>
            <input type="text" id="agent_name" name="agent_name" value="{{ auth()->user()->name }}" readonly>

            <!-- Prefilled Agent Code -->
            <label for="agent_code">Agent Code:</label>
            <input type="text" id="agent_code" name="agent_code" value="{{ auth()->user()->agent_id }}" readonly>
        @endif

        <!-- Contact Name -->
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>

        <!-- Contact Email -->
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <!-- Contact Phone -->
        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone">

        <button type="submit">Create Contact</button>
    </form>
</div>
@endsection


