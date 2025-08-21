<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="{{ asset('resources/css/coreui.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <header>
        @include('partials.admin-header') <!-- Custom navigation for admins -->
    </header>

    <div class="content">
        @yield('content') <!-- Page-specific content -->
    </div>

    <footer>
        @include('partials.admin-footer') <!-- Custom footer for admins -->
    </footer>

    <script src="{{ asset('resources/js/coreui.js') }}"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
