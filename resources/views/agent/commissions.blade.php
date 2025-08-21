@extends('layouts.app')

@section('content')
{{-- ═════════════════════════════╗
   ║        HERO SECTION        ║
   ╚════════════════════════════╝--}}
<section class="mb-16">
    <div class="rounded-3xl bg-gradient-to-br from-nwbsNavy via-nwbsNavy to-nwbsMid p-12 text-white shadow-xl">
        <h1 class="text-4xl font-bold tracking-tight flex items-center gap-3">
            <i data-lucide="credit-card" class="w-8 h-8"></i>
            Commissions Dashboard
        </h1>
        <p class="mt-2 text-sm text-white/80">Review, export, and track your commission earnings.</p>
    </div>
</section>



{{-- ═════════════════════════════╗
   ║        SUMMARY CARDS       ║
   ╚════════════════════════════╝--}}
<section class="mb-14 max-w-5xl mx-auto grid gap-8 sm:grid-cols-3">
    @php
        $cards = [
            ['icon'=>'trending-up','label'=>'Total YTD','value'=>'$'.number_format($totalCommissions,2)],
            ['icon'=>'clock','label'=>'Pending','value'=>'$'.number_format($pendingCommissions,2)],
            ['icon'=>'check-circle','label'=>'Paid','value'=>'$'.number_format($paidCommissions,2)],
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
<section class="mb-12 max-w-5xl mx-auto flex flex-wrap gap-6">
    <button onclick="location.href='{{ \App\Helpers\RouteHelper::embeddedRoute('agent.exportCommissions') }}'"
            class="px-6 py-3 bg-nwbsMid hover:bg-nwbsNavy text-white rounded-lg shadow flex items-center gap-2">
        <i data-lucide="download" class="w-5 h-5"></i> Export CSV
    </button>

    @if ($has1099)
        <button onclick="location.href='{{ \App\Helpers\RouteHelper::embeddedRoute('agent.download1099') }}'"
                class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg shadow flex items-center gap-2">
            <i data-lucide="file-text" class="w-5 h-5"></i> Download 1099
        </button>
    @endif
</section>



{{-- ═════════════════════════════╗
   ║      COMMISSIONS TABLE     ║
   ╚════════════════════════════╝--}}
<section class="max-w-6xl mx-auto">
    <div class="overflow-x-auto bg-white rounded-2xl shadow">
        <table class="min-w-full text-sm whitespace-nowrap">
            <thead class="bg-nwbsMid text-white text-left">
                <tr>
                    <th class="p-4 font-medium">Date</th>
                    <th class="p-4 font-medium">Amount</th>
                    <th class="p-4 font-medium">Type</th>
                    <th class="p-4 font-medium">Status</th>
                    <th class="p-4 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($commissions as $comm)
                    <tr class="even:bg-gray-50">
                        <td class="p-4">{{ $comm->created_at->format('Y-m-d') }}</td>
                        <td class="p-4">${{ number_format($comm->commission_amount,2) }}</td>
                        <td class="p-4">{{ ucfirst($comm->commission_type) }}</td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-xs
                                {{ $comm->status === 'pending' ? 'bg-yellow-500/20 text-yellow-600' :
                                   ($comm->status === 'paid' ? 'bg-emerald-500/20 text-emerald-600' : 'bg-gray-400/20 text-gray-700') }}">
                                {{ ucfirst($comm->status) }}
                            </span>
                        </td>
                        <td class="p-4">
                            <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.viewCommission', $comm->id) }}"
                               class="inline-flex items-center gap-1 px-4 py-2 bg-nwbsMid hover:bg-nwbsNavy text-white rounded-lg shadow">
                                <i data-lucide="eye" class="w-4 h-4"></i> View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-500">No commissions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>



@push('scripts')
<script>lucide.createIcons();</script>
@endpush
@endsection
