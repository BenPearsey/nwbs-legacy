<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/agent.css
    <link href="{{ asset('resources/css/coreui.css') }}" rel="stylesheet">
</head>
<body>
    <header>
        @include('partials.agent-header') <!-- Custom navigation for agents -->
    </header>

    <div class="content">
        @yield('content') <!-- Page-specific content -->
    </div>

    <footer>
        @include('partials.agent-footer') <!-- Custom footer for agents -->
    </footer>

    <script src="{{ asset('resources/js/coreui.js') }}"></script>
    <script src="{{ asset('js/agent.js') }}"></script>
</body>
</html>
