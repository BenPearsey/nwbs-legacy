<nav class="navbar navbar-light bg-light">
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.dashboard') }}" class="navbar-brand">Agent Dashboard</a>
    <ul class="nav">
        <li class="nav-item"><a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.clients') }}" class="nav-link">Clients</a></li>
        <li class="nav-item"><a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.reports') }}" class="nav-link">Reports</a></li>
        <li class="nav-item"><a href="{{ \App\Helpers\RouteHelper::embeddedRoute('logout') }}" class="nav-link">Logout</a></li>
    </ul>
</nav>
