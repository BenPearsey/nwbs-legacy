<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $portalType = auth()->check() && auth()->user()->role === 'admin' ? 'Admin' : 'Agent';
    @endphp
    
    @php
    $isEmbedded = request()->query('embedded') === '1';
@endphp

    
    <title>{{ $portalType }} Portal</title>

    <!-- Tailwind stand-alone -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nwbsNavy : '#0E2A7F',
                        nwbsMid  : '#1545B4',
                        bodyBg   : '#F7F9FC',
                    }
                }
            }
        };
    </script>

    <!-- ═════════ GLOBAL FORM STYLES ═════════ -->
    <style type="text/tailwindcss">
        @layer base {
            /* Plain elements */
            input[type='text'],
            input[type='email'],
            input[type='tel'],
            input[type='number'],
            input[type='password'],
            input[type='date'],
            select,
            textarea,
            /* Old “form-*” utilities still used in legacy Blade views */
            .form-input,
            .form-select,
            .form-textarea {
                @apply w-full rounded-md border border-gray-300 bg-white
                       text-gray-900 placeholder-gray-400
                       focus:outline-none focus:ring-2 focus:ring-nwbsMid
                       focus:border-nwbsMid;
            }
        }
    </style>

    <!-- Flowbite + Lucide -->
    <script defer src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <!-- ═══════  FIX: keep overlay *under* sidebar & hide it on desktop  ═══════ -->
    <style>
        /* 1) Sidebar always above the overlay */
        #sideNav      { z-index: 60 !important; }
        /* 2) Flowbite’s backdrop stays below sidebar */
        .drawer-overlay { z-index: 40 !important; }
        /* 3) On desktop (≥ 1024 px) we never need the backdrop */
        @media (min-width: 1024px) {
            .drawer-overlay { display:none !important; }
        }
    </style>
</head>

@php
/* ------------------- sidebar link arrays ------------------- */
$adminLinks = [
  ['name'=>'Dashboard','icon'=>'home','route'=>'admin.dashboard'],
  ['name'=>'Sales','icon'=>'bar-chart-3','route'=>'admin.sales.index'],
  ['name'=>'Manage Agents','icon'=>'users','route'=>'admin.manageAgents'],
  ['name'=>'Manage Clients','icon'=>'user','route'=>'admin.manageClients'],
  ['name'=>'Commissions','icon'=>'dollar-sign','route'=>'admin.commissions'],
  ['name'=>'Manage Training','icon'=>'graduation-cap','route'=>'admin.trainings.manage'],
  ['name'=>'Manage Marketing','icon'=>'megaphone','route'=>'admin.marketing.index'],
  ['name'=>'Manage Documents','icon'=>'file-text','route'=>'admin.documents'],
  ['name'=>'Support Tickets','icon'=>'phone','route'=>'admin.tickets'],
  ['name'=>'Training','icon'=>'graduation-cap','route'=>'agent.trainings', 'params' => []],
  ['name'=>'Support','icon'=>'phone','route'=>'agent.support', 'params' => []],
];

$agentLinks = [
  ['name'=>'Dashboard','icon'=>'home','route'=>'agent.dashboard'],
  ['name'=>'Manage Clients','icon'=>'user','route'=>'agent.manageClients'],
  ['name'=>'Commissions','icon'=>'dollar-sign','route'=>'agent.commissions'],
  ['name'=>'Downline','icon'=>'layers','route'=>'agent.downline'],
  ['name'=>'Documents','icon'=>'file-text','route'=>'agent.documents'],
  ['name'=>'Training','icon'=>'graduation-cap','route'=>'agent.trainings', 'params' => []],
  ['name'=>'Support','icon'=>'phone','route'=>'agent.support', 'params' => []],
];

if (! (auth()->user()->is_recruiter ?? false)) {
    $agentLinks = array_filter($agentLinks, fn ($l) => $l['name'] !== 'Downline');
}
$links     = auth()->check() && auth()->user()->role === 'admin' ? $adminLinks : $agentLinks;
$homeRoute = $links[0]['route'] ?? '#';
$unread    = $notifications->count() ?? 0;
@endphp

<body class="font-sans text-gray-900 bg-bodyBg {{ $isEmbedded ? 'embedded-mode' : '' }}">

<!-- ═════ NAVBAR ═════ -->
<nav class="fixed inset-x-0 top-0 z-40 h-16 bg-nwbsNavy text-white shadow">
  <div class="w-full h-full flex items-center px-4 sm:px-6 lg:px-8">

    <!-- burger -->
    <button data-drawer-target="sideNav" data-drawer-toggle="sideNav"
            class="lg:hidden p-2 mr-3 rounded hover:bg-white/20">
      <i data-lucide="menu" class="w-6 h-6"></i>
    </button>

    <!-- logo + label -->
    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute($homeRoute) }}" class="flex items-center gap-3">
      <img src="{{ asset('logo.png') }}" class="h-10 w-auto" alt="NWBS logo">
      <span class="text-lg font-semibold hidden sm:inline">{{ $portalType }} Portal</span>
    </a>

    <!-- right side -->

@if($isEmbedded)
  <div class="hidden md:flex items-center gap-6 ml-12">
@foreach($links as $link)
  @php
    $linkUrl = \App\Helpers\RouteHelper::embeddedRoute($link['route'], $link['params'] ?? []);
  @endphp

  <a href="{{ $linkUrl }}"
     class="text-sm font-medium px-3 py-2 rounded-md transition
            {{ request()->routeIs($link['route']) ? 'bg-white text-nwbsNavy' : 'hover:bg-white/10' }}">
    {{ $link['name'] }}
  </a>
@endforeach

  </div>
@endif

    <div class="flex items-center gap-6 ml-auto">

      <!-- bell -->
      <button id="notifBtn" data-dropdown-toggle="notifMenu"
              class="relative p-2 rounded hover:bg-white/20">
        <i data-lucide="bell" class="h-5 w-5"></i>
        @if($unread)
          <span class="absolute -top-1 -right-1 flex items-center justify-center
                        h-4 w-4 text-[10px] font-medium rounded-full bg-red-600">
              {{ $unread }}
          </span>
        @endif
      </button>

      <!-- profile -->
      <button id="profileBtn" data-dropdown-toggle="profileMenu" class="flex items-center gap-2">
        <img src="{{ asset('user.svg') }}" class="h-9 w-9 rounded-full border border-white/40" alt="">
        <i data-lucide="chevron-down" class="h-4 w-4 hidden sm:block"></i>
      </button>
    </div>
  </div>
</nav>

<!-- bell dropdown -->
<div id="notifMenu" class="z-50 hidden w-80 max-h-96 overflow-y-auto bg-white rounded-lg shadow-lg p-4">
  <h3 class="text-sm font-semibold mb-3">Notifications</h3>
  <ul class="space-y-2 text-sm">
    @forelse($notifications as $n)
      <li>
        <a href="javascript:void(0)" onclick="markAsRead({{ $n->id }}, '{{ $n->link ?? '#' }}')"
           class="block rounded p-2 hover:bg-gray-50">
          <strong class="text-nwbsMid">{{ $n->type==='support'?'Support Ticket':'General' }}</strong>
          <p>{{ $n->message }}</p>
          <small class="text-gray-400">{{ $n->created_at->format('M d, Y H:i') }}</small>
        </a>
      </li>
    @empty
      <li class="text-gray-500">No notifications.</li>
    @endforelse
  </ul>
</div>

<!-- profile dropdown -->
<div id="profileMenu" class="z-50 hidden w-48 bg-white rounded-lg shadow-lg py-2 text-sm">
  <a href="{{ auth()->user()->role==='admin' ? \App\Helpers\RouteHelper::embeddedRoute('admin.profile') : \App\Helpers\RouteHelper::embeddedRoute('agent.profile') }}"
     class="flex items-center gap-2 px-4 py-2 text-gray-800 hover:bg-gray-100">
    <i data-lucide="user" class="h-4 w-4"></i> Profile
  </a>
  <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"
     class="flex items-center gap-2 px-4 py-2 text-gray-800 hover:bg-gray-100">
    <i data-lucide="log-out" class="h-4 w-4"></i> Logout
  </a>
</div>
<form id="logout-form" action="{{ \App\Helpers\RouteHelper::embeddedRoute('logout') }}" method="POST" class="hidden">@csrf</form>

<!-- ═════ SIDEBAR ═════ -->
@if(!$isEmbedded)
<aside id="sideNav"
       class="fixed left-0 top-0 lg:top-16           <!-- ⬅ add lg:top-16 -->
              z-[60] h-screen w-64
              -translate-x-full lg:translate-x-0
              bg-white shadow-lg transition-transform">
  <div class="h-16 flex items-center pl-6 border-b font-semibold text-nwbsNavy">
      Menu
  </div>

  <nav class="p-4">
      <ul class="space-y-1 text-sm">
          @foreach($links as $link)
              <li>
                  <a  href="{{ \App\Helpers\RouteHelper::embeddedRoute($link['route'], $link['params'] ?? []) }}"

                      class="flex items-center gap-3 px-3 py-2 rounded-md transition
                             {{ request()->routeIs($link['route'])
                                 ? 'bg-nwbsMid text-white font-medium'
                                 : 'text-gray-700 hover:bg-gray-100' }}">
                      <i data-lucide="{{ $link['icon'] }}" class="h-4 w-4 flex-shrink-0"></i>
                      <span>{{ $link['name'] }}</span>
                  </a>
              </li>
          @endforeach
      </ul>
  </nav>
</aside>
@endif

<!-- ═════ PAGE CONTENT ═════ -->
<div class="pt-16 {{ $isEmbedded ? '' : 'lg:pl-64' }} min-h-screen">
  <main class="p-6 lg:p-8">@yield('content')</main>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) { window.lucide.createIcons(); }
  });

  /* close drawer on link click (mobile) */
  document.querySelectorAll('#sideNav a').forEach(a=>{
      a.addEventListener('click',()=>{ if(innerWidth<1024)
          document.getElementById('sideNav').classList.add('-translate-x-full'); });
  });
</script>
@stack('scripts')

@if($isEmbedded)
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const links = document.querySelectorAll('a[href^="/"]'); // only relative links
    links.forEach(link => {
      const url = new URL(link.href, window.location.origin);
      if (!url.searchParams.has('embedded')) {
        url.searchParams.set('embedded', '1');
        link.href = url.toString();
      }

      // Optional: prevent target=_blank from breaking iframe
      if (link.target === '_blank') {
        link.removeAttribute('target');
      }
    });
  });
</script>
@endif


</body>
</html>
