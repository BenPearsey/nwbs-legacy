@extends('layouts.app')

@section('content')
<div class="dashboard-container marketing-page">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Agent Dashboard</h2>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.dashboard') }}" class="{{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.manageClients') }}" class="{{ request()->routeIs('agent.manageClients') ? 'active' : '' }}">Manage Clients</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.commissions') }}" class="{{ request()->routeIs('agent.commissions') ? 'active' : '' }}">Commissions</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.downline') }}" class="{{ request()->routeIs('agent.downline') ? 'active' : '' }}">Downline</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.documents') }}" class="{{ request()->routeIs('agent.documents') ? 'active' : '' }}">Documents</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.trainings') }}" class="{{ request()->routeIs('agent.trainings') ? 'active' : '' }}">Training</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.support') }}" class="{{ request()->routeIs('agent.support') ? 'active' : '' }}">Support</a>
    </div>
    
    <!-- Main Content -->
     <div class="main-content">
        <h1>{{ $training->title }}</h1>
        <div style="max-width: 800px; margin: 0 auto;">
            @if($videoId)
                <iframe width="100%" height="450" src="https://www.youtube.com/embed/{{ $videoId }}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            @else
                <p>Invalid video link.</p>
            @endif
        </div>
        <p>{{ $training->description }}</p>
    </div>
</div>
@endsection