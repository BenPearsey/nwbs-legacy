@extends('layouts.app')

@section('content')
{{-- ═════════════════════════════╗
   ║        HERO SECTION        ║
   ╚════════════════════════════╝--}}
<section class="mb-16">
    <div class="rounded-3xl bg-gradient-to-br from-nwbsNavy via-nwbsNavy to-nwbsMid p-12 text-white shadow-xl">
        <h1 class="text-4xl font-bold tracking-tight flex items-center gap-3">
            <i data-lucide="layers" class="w-8 h-8"></i>
            Downline&nbsp;Tracker
        </h1>
        <p class="mt-2 text-sm text-white/80">Overview of your recruits, their production and commissions.</p>
    </div>
</section>



{{-- ═════════════════════════════╗
   ║        SUMMARY CARDS       ║
   ╚════════════════════════════╝--}}
<section class="mb-14 max-w-5xl mx-auto grid gap-8 sm:grid-cols-3">
    @php
        $cards = [
            ['icon'=>'users','label'=>'Total Agents','value'=>$downlineAgents->count()],
            ['icon'=>'dollar-sign','label'=>'Downline Sales','value'=>'$'.number_format($totalDownlineSales,2)],
            ['icon'=>'wallet','label'=>'Downline Commissions','value'=>'$'.number_format($totalDownlineCommissions,2)],
        ];
    @endphp
    @foreach($cards as $c)
        <div class="bg-white rounded-2xl shadow-inner p-6 text-center">
            <i data-lucide="{{ $c['icon'] }}" class="w-6 h-6 text-nwbsMid mx-auto mb-2"></i>
            <p class="text-xs uppercase tracking-wide text-gray-500">{{ $c['label'] }}</p>
            <p class="text-2xl font-bold">{{ $c['value'] }}</p>
        </div>
    @endforeach
</section>



{{-- ═════════════════════════════╗
   ║        ACTION BUTTONS      ║
   ╚════════════════════════════╝--}}
<section class="mb-12 max-w-5xl mx-auto">
    <button onclick="location.href='{{ \App\Helpers\RouteHelper::embeddedRoute('agent.exportDownline') }}'"
            class="px-6 py-3 bg-nwbsMid hover:bg-nwbsNavy text-white rounded-lg shadow flex items-center gap-2">
        <i data-lucide="download" class="w-5 h-5"></i> Export CSV
    </button>
</section>



{{-- ═════════════════════════════╗
   ║      DOWNLINE  TABLE       ║
   ╚════════════════════════════╝--}}
<section class="max-w-6xl mx-auto">
    @if ($downlineAgents->isEmpty())
        <p class="text-center text-gray-500">No recruits found in your downline.</p>
    @else
        <div class="overflow-x-auto bg-white rounded-2xl shadow">
            <table class="min-w-full text-sm whitespace-nowrap">
                <thead class="bg-nwbsMid text-white text-left">
                    <tr>
                        <th class="p-4 font-medium">Name</th>
                        <th class="p-4 font-medium">Email</th>
                        <th class="p-4 font-medium">Total&nbsp;Sales</th>
                        <th class="p-4 font-medium">Total&nbsp;Commissions</th>
                        <th class="p-4 font-medium">Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($downlineAgents as $a)
                        <tr class="even:bg-gray-50">
                            <td class="p-4">{{ $a->name }}</td>
                            <td class="p-4">{{ $a->email }}</td>
                            <td class="p-4">${{ number_format($a->sales->sum('sale_amount'),2) }}</td>
                            <td class="p-4">${{ number_format($a->commissions->sum('commission_amount'),2) }}</td>
                            <td class="p-4">{{ $a->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>



@push('scripts')
<script>lucide.createIcons();</script>
@endpush
@endsection
