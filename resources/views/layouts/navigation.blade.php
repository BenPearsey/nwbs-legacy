<!-- resources/views/layouts/navigation.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>No Worry Business Solutions Agent Portal</title>

    <link href="{{ asset('css/style.css') }}" rel="stylesheet" />
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-gradient-to-r from-gray-800 via-gray-700 to-gray-600 text-white">
    <div class="min-h-screen">
        <nav x-data="{ open:false }" class="relative z-[60]">
            <div class="max-w-7xl mx-auto px-4 flex items-center justify-between py-4">
                {{-- Logo --}}
                <a href="{{ \App\Helpers\RouteHelper::embeddedRoute(auth()->user()->is_admin ? 'admin.dashboard' : 'agent.dashboard') }}">
                    <x-application-logo class="h-10 w-auto fill-current text-white" />
                </a>

                {{-- Desktop links --}}
                <div class="hidden sm:flex space-x-8">
                    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute(auth()->user()->is_admin ? 'admin.dashboard' : 'agent.dashboard') }}"
                       class="text-white hover:text-gray-300">Dashboard</a>
                    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('logout') }}"
                       onclick="event.preventDefault();document.getElementById('logout-form').submit();"
                       class="text-white hover:text-gray-300">Logout</a>
                </div>

                {{-- Mobile hamburger --}}
                <button @click="open = !open" class="sm:hidden focus:outline-none">
                    <svg x-show="!open" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- BACKDROP (dims page, behind menu) --}}
            <div  x-show="open"
                  x-transition.opacity
                  class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[40]"
                  @click="open=false"></div>

            {{-- OFF-CANVAS MENU --}}
            <aside x-show="open"
                   x-transition:enter="transition ease-out duration-300"
                   x-transition:enter-start="-translate-x-full"
                   x-transition:enter-end="translate-x-0"
                   x-transition:leave="transition ease-in duration-200"
                   x-transition:leave-start="translate-x-0"
                   x-transition:leave-end="-translate-x-full"
                   class="fixed top-0 left-0 h-full w-72 max-w-[80vw] bg-gray-900 shadow-2xl
                          z-[60] flex flex-col space-y-6 p-6 sm:hidden">

                <a href="{{ \App\Helpers\RouteHelper::embeddedRoute(auth()->user()->is_admin ? 'admin.dashboard' : 'agent.dashboard') }}"
                   class="text-white text-lg hover:text-gray-300">Dashboard</a>

                <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('logout') }}"
                   onclick="event.preventDefault();document.getElementById('logout-form').submit();"
                   class="text-white text-lg hover:text-gray-300">Logout</a>
            </aside>
        </nav>

        {{-- Main content --}}
        <main class="container mx-auto px-4 py-10">
            @yield('content')
        </main>

        <footer class="text-center py-4 border-t border-gray-600">
            <p class="text-sm text-gray-300">&copy; {{ date('Y') }} No Worry Business Solutions, LLC. All Rights Reserved.</p>
        </footer>
    </div>

    {{-- Hidden logout form --}}
    <form id="logout-form" action="{{ \App\Helpers\RouteHelper::embeddedRoute('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
