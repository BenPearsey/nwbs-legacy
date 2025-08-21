@extends('layouts.guest')

@section('content')
<div class="w-full max-w-md space-y-8
            bg-white/95 backdrop-blur
            rounded-2xl shadow-2xl p-10">

    {{-- Brand logo (swap src for your real SVG/PNG) --}}
    <div class="text-center space-y-3">
        <img src="{{ asset('favicon.ico') }}" alt="NWBS Logo"
             class="mx-auto h-16 w-auto" />
        <h1 class="text-2xl font-bold text-[#0E2A7F] leading-tight">
            No Worry Business Solutions<br>
            <span class="text-[#1545B4]">Agent Portal</span>
        </h1>
    </div>

    {{-- Login form --}}
    <form method="POST" action="{{ \App\Helpers\RouteHelper::embeddedRoute('login') }}" class="space-y-6">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-[#4B5563] mb-1">
                Email
            </label>
            <input id="email" name="email" type="email" required autofocus
                   class="block w-full rounded-lg border-gray-300
                          focus:ring-[#2F7EF7] focus:border-[#2F7EF7]
                          text-gray-900"/>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-[#4B5563] mb-1">
                Password
            </label>
            <input id="password" name="password" type="password" required
                   class="block w-full rounded-lg border-gray-300
                          focus:ring-[#2F7EF7] focus:border-[#2F7EF7]
                          text-gray-900"/>
        </div>

        <button type="submit"
                class="w-full py-2 rounded-lg
                       bg-[#2F7EF7] hover:bg-[#1F62D8]
                       text-white font-semibold tracking-wide transition-colors">
            Login
        </button>
    </form>
</div>
@endsection
