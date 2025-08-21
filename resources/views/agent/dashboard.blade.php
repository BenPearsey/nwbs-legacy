@extends('layouts.app')

@section('content')
{{-- ═════════════════════════════╗
   ║        HERO SECTION        ║
   ╚════════════════════════════╝--}}
<section class="mb-16">
    {{-- darker, richer gradient --}}
    <div class="rounded-3xl bg-gradient-to-br from-nwbsNavy via-nwbsNavy to-nwbsMid p-12 text-white shadow-xl">
        <h1 class="text-4xl font-bold tracking-tight">
            Welcome&nbsp;back,&nbsp;{{ Auth::user()->first_name }}!
        </h1>

        {{-- KPI chips --}}
        <div class="mt-10 grid gap-8 sm:grid-cols-3">
            @php
                $kpis = [
                    ['icon'=>'dollar-sign','label'=>'Total Sales','value'=>'$'.number_format($totalSales,2)],
                    ['icon'=>'wallet','label'=>'Total Commissions','value'=>'$'.number_format($totalCommissions,2)],
                    ['icon'=>'users','label'=>'Downline Agents','value'=>$downlineAgentsCount],
                ];
            @endphp
            @foreach($kpis as $k)
                <div class="bg-white/15 backdrop-blur rounded-2xl p-6 text-center shadow-inner">
                    <i data-lucide="{{ $k['icon'] }}" class="w-6 h-6 mx-auto mb-2"></i>
                    <p class="text-xs uppercase tracking-wide text-white/70">{{ $k['label'] }}</p>
                    <p class="text-2xl font-bold">{{ $k['value'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>



{{-- ═════════════════════════════╗
   ║    MAIN DASHBOARD GRID     ║
   ╚════════════════════════════╝--}}
<div class="grid gap-12 lg:grid-cols-12">

    {{-- ─── Announcements ─── --}}
    <section class="lg:col-span-7 xl:col-span-8">
        <h2 class="text-2xl font-semibold mb-6">Latest Announcements</h2>

        <div class="space-y-8">
        {{-- ……………  **unchanged announcements loop**  …………… --}}
@forelse ($announcements as $a)
@php $ext = strtolower(pathinfo($a->file_path, PATHINFO_EXTENSION)); @endphp
<article class="rounded-2xl shadow-lg overflow-hidden bg-white flex flex-col lg:flex-row">
    <div class="h-44 lg:h-auto lg:w-52 flex items-center justify-center bg-gray-100 shrink-0">
        @switch(true)
            @case(in_array($ext,['jpg','jpeg','png','gif']))
                <img src="{{ asset('storage/'.$a->file_path) }}" class="object-cover w-full h-full">
                @break
            @case(in_array($ext,['mp4','avi','mov']))
                <video muted loop autoplay class="object-cover w-full h-full">
                    <source src="{{ asset('storage/'.$a->file_path) }}" type="video/mp4">
                </video>
                @break
            @default
                <span class="text-gray-400 text-sm">No Preview</span>
        @endswitch
    </div>

<div class="p-6 flex flex-col flex-1">
    <h3 class="text-lg font-semibold text-nwbsMid">{{ $a->title }}</h3>
    <p class="my-2 text-sm line-clamp-3 flex-1">{{ $a->body }}</p>

    @php
        $isEmbedded = request()->query('embedded') === '1';
        $announcementLink = $a->link;
        if ($isEmbedded && $announcementLink) {
            $separator = str_contains($announcementLink, '?') ? '&' : '?';
            $announcementLink .= $separator . 'embedded=1';
        }

        $downloadLink = $a->file_path ? asset('storage/' . $a->file_path) : null;
    @endphp

    <div class="flex gap-6 flex-wrap text-xs">
        @if($a->link)
            <a href="{{ $announcementLink }}" class="text-nwbsMid hover:underline">View More</a>
        @endif
        @if($a->file_path)
            <a href="{{ $downloadLink }}" target="_blank" class="text-nwbsMid hover:underline">Download</a>
        @endif
    </div>

    <span class="text-[11px] text-gray-400 mt-3">{{ $a->created_at->format('M d, Y · H:i') }}</span>
</div>

</article>
@empty
<p class="text-sm text-gray-500">Nothing new the last&nbsp;30&nbsp;days.</p>
@endforelse
        </div>
    </section>



    {{-- ─── Notifications ─── --}}
    <aside class="lg:col-span-5 xl:col-span-4">
        <h2 class="text-2xl font-semibold mb-6">Notifications</h2>

        <div class="space-y-4">
            @forelse ($notifications as $n)
                <div class="bg-white rounded-xl shadow flex items-start gap-4 p-5">
                    <i data-lucide="bell-ring" class="w-5 h-5 text-nwbsMid shrink-0"></i>
                    <div class="text-sm flex-1">
                        <p class="font-medium">{{ $n->title }}</p>
                        <p class="mt-1">{{ $n->message }}</p>
                        @if($n->link)
                            <a href="{{ $n->link }}" class="text-nwbsMid hover:underline text-xs">Details</a>
                        @endif
                        <span class="block text-[11px] text-gray-400 mt-1">{{ $n->created_at->format('M d, Y · H:i') }}</span>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">You’re all caught up!</p>
            @endforelse
        </div>
    </aside>



    {{-- ─── Sales Tracker ─── --}}
    <section class="lg:col-span-12">
        <div class="rounded-2xl bg-white shadow flex flex-col md:flex-row md:items-center md:justify-between p-8 mb-14">
            <div>
                <h2 class="text-2xl font-semibold mb-1">Sales Tracker</h2>
                <p class="text-sm text-gray-500">Monitor deals currently in progress.</p>
            </div>
            <button onclick="location.href='{{ \App\Helpers\RouteHelper::embeddedRoute('agent.sales.tracker') }}'"
                    class="mt-6 md:mt-0 px-7 py-3 bg-nwbsMid hover:bg-nwbsNavy text-white rounded-lg shadow">
                Open Tracker
            </button>
        </div>
    </section>



{{-- ─── Quick Actions ─── --}}
<section class="lg:col-span-12">
    <h2 class="text-2xl font-semibold mb-6">Quick Actions</h2>

    @php
        // 3 columns for recruiters, 2 for regular agents
        $cols = auth()->user()->is_recruiter ? 'sm:grid-cols-3' : 'sm:grid-cols-2';
    @endphp

    <div class="grid gap-10 sm:grid-cols-2 {{ $cols }}">
        {{-- Marketing – solid brand colour --}}
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.marketing.index') }}"
           class="rounded-2xl bg-nwbsMid hover:bg-nwbsNavy text-white px-8 py-14 shadow-xl
                  flex flex-col items-center gap-2 transition">
            <i data-lucide="megaphone" class="w-10 h-10 mb-2"></i>
            <strong class="text-lg font-semibold tracking-wide">Marketing</strong>
            <span class="text-xs text-white/80">Resources &amp; tools</span>
        </a>

        {{-- Submit Sale --}}
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.submitSale') }}"
           class="rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-500
                  text-white px-8 py-14 shadow-xl flex flex-col items-center gap-2
                  hover:-translate-y-1 hover:shadow-2xl transition">
            <i data-lucide="file-plus" class="w-10 h-10 mb-2"></i>
            <strong class="text-lg font-semibold tracking-wide">Submit Sale</strong>
            <span class="text-xs text-white/80">Log new deal</span>
        </a>

        {{-- Add Recruit – recruiters only --}}
        @if(auth()->user()->is_recruiter)
            <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.addAgent') }}"
               class="rounded-2xl bg-gradient-to-br from-cyan-600 to-cyan-500
                      text-white px-8 py-14 shadow-xl flex flex-col items-center gap-2
                      hover:-translate-y-1 hover:shadow-2xl transition">
                <i data-lucide="user-plus" class="w-10 h-10 mb-2"></i>
                <strong class="text-lg font-semibold tracking-wide">Add Recruit</strong>
                <span class="text-xs text-white/80">Register recruit</span>
            </a>
        @endif
    </div>
</section>

</div>



@push('scripts')
<script>lucide.createIcons();</script>
@endpush
@endsection
