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
            <h1 class="text-3xl font-semibold mb-6">Upload Documents for Agent</h1>

            <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.storeDocuments') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label for="agent_id" class="block text-gray-300">Select Agent</label>
                    <select name="agent_id" id="agent_id" class="w-full p-2 bg-gray-800 text-white rounded-lg">
                        @foreach(\App\Models\User::where('role', 'agent')->get() as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="document_type" class="block text-gray-300">Document Type</label>
                    <select name="document_type" id="document_type" class="w-full p-2 bg-gray-800 text-white rounded-lg">
                        <option value="w9">W9</option>
                        <option value="direct_deposit">Direct Deposit</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="document" class="block text-gray-300">Upload Document</label>
                    <input type="file" name="document" id="document" class="w-full p-2 bg-gray-800 text-white rounded-lg" required>
                </div>

                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">Upload Document</button>
            </form>
        </div>
    </div>
@endsection
