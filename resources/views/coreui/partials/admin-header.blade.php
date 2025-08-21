<nav class="navbar navbar-dark bg-dark">
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.dashboard') }}" class="navbar-brand">Admin Dashboard</a>
    <ul class="nav">
        <li class="nav-item"><a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.users') }}" class="nav-link">Manage Users</a></li>
        <li class="nav-item"><a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.settings') }}" class="nav-link">Settings</a></li>
        <li class="nav-item"><a href="{{ \App\Helpers\RouteHelper::embeddedRoute('logout') }}" class="nav-link">Logout</a></li>
    </ul>
</nav>
