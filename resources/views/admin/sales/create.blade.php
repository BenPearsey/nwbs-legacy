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
    <h1 class="text-3xl font-semibold mb-6">Upload Marketing Material</h1>

    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.marketing.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div class="form-group">
            <label for="title" class="block text-gray-300">Title</label>
            <input type="text" name="title" id="title" class="form-input bg-gray-700 text-white w-full rounded-lg" required>
        </div>

        <div class="form-group">
            <label for="description" class="block text-gray-300">Description</label>
            <textarea name="description" id="description" class="form-input bg-gray-700 text-white w-full rounded-lg"></textarea>
        </div>

        <div class="form-group">
            <label for="file" class="block text-gray-300">File</label>
            <input type="file" name="file" id="file" class="form-input bg-gray-700 text-white w-full rounded-lg" required>
        </div>

        <div class="form-group">
            <label for="folder" class="block text-gray-300">Folder (Optional)</label>
            <input type="text" name="folder" id="folder" class="form-input bg-gray-700 text-white w-full rounded-lg">
        </div>

        <div class="form-group">
            <button type="submit" class="dashboard-btn w-full">Upload Material</button>
        </div>
    </form>
</div>
@endsection