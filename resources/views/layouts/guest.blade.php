<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Agent Portal') }}</title>

    {{-- ✅ Official stand-alone build (auto-injects CSS) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Optional: customize Tailwind at runtime --}}
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              nwbsNavy:  '#0E2A7F',
              nwbsMid:   '#1545B4',
              nwbsBright:'#2F7EF7',
            }
          }
        }
      }
    </script>

    {{-- Flowbite (works with the stand-alone build) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

    {{-- Brand favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    {{-- ⛔ REMOVE legacy style sheets so they don’t override Tailwind --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/tailwind.min.css') }}"> --}}
</head>

{{-- Full-viewport NWBS gradient --}}
<body class="min-h-screen flex flex-col justify-between
             bg-gradient-to-br
             from-[#0E2A7F] via-[#1545B4] to-[#2F7EF7]
             text-white">

<main class="flex-1 flex items-center justify-center py-12 px-4">
    @yield('content')
</main>

<footer class="py-6 text-center text-xs text-white/90">
    &copy; {{ date('Y') }} No Worry Business Solutions, LLC. All Rights Reserved.
</footer>
</body>
</html>
