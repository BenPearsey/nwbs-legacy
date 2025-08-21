<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/vendors/simplebar.css') }}" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-black to-silver">

    <div class="container mt-5">
        @yield('content')
    </div>

    <footer class="bg-light py-4 text-center">
        <p>&copy; 2024 No Worry Business Solutions, LLC. All Rights Reserved.</p>
    </footer>

    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/toasts.js') }}"></script>
    <script src="{{ asset('js/widgets.js') }}"></script>
    <script src="{{ asset('js/charts.js') }}"></script>
</body>
</html>
