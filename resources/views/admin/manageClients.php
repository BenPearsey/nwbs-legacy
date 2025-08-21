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

    <div class="main-content">
        <h1 class="text-3xl font-semibold mb-6">Manage Clients</h1>

        <table class="w-full text-left bg-gray-800 text-white">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Assigned Agent</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $client)
                    <tr>
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->phone }}</td>
                        <td>{{ $client->agent->name }}</td>
                      <td>
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.editClient', $client->id) }}" class="text-blue-500">Edit</a>
    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.deleteClient', $client->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-500 ml-2">Delete</button>
    </form>
</td>


                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
