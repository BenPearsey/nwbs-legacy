@extends('layouts.app')

@section('content')
{{-- ═════════════════════════════╗
   ║       SALES TRACKER        ║
   ╚════════════════════════════╝--}}
<section class="mb-12">
    <div class="rounded-3xl bg-gradient-to-br from-nwbsNavy via-nwbsNavy to-nwbsMid
                p-10 text-white shadow-xl">
        <h1 class="text-3xl font-bold leading-tight">
            Sales&nbsp;Tracker
        </h1>
        <p class="text-sm text-white/80 mt-2">
            Monitor all deals you have in progress.
        </p>
    </div>
</section>

<div class="space-y-10">

    {{-- ─── Empty state ─── --}}
    @if ($sales->isEmpty())
        <div class="bg-white rounded-2xl shadow p-10 text-center">
            <i data-lucide="folder-off" class="w-12 h-12 mx-auto text-gray-400 mb-4"></i>
            <p class="text-lg font-medium text-gray-600">
                You don’t have any open sales right now.
            </p>
            <button onclick="location.href='{{ \App\Helpers\RouteHelper::embeddedRoute('agent.submitSale') }}'"
                    class="mt-6 px-6 py-3 bg-nwbsMid hover:bg-nwbsNavy
                           text-white rounded-lg shadow">
                Submit a New Sale
            </button>
        </div>

    {{-- ─── Table view ─── --}}
    @else
        <div class="overflow-x-auto bg-white rounded-2xl shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider text-xs">
                    <tr>
                        <th class="px-6 py-3 text-left">Client</th>
                        <th class="px-6 py-3 text-left">Product</th>
                        <th class="px-6 py-3">Progress</th>
                        <th class="px-6 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ($sales as $sale)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                {{ optional($sale->client)->name ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                {{ optional($sale->product)->name ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4">
                                @php $pct = $sale->progress_percentage ?? 0; @endphp
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-nwbsMid h-2.5 rounded-full transition-all"
                                         style="width:{{ $pct }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 mt-1 inline-block">
                                    {{ $pct }}%
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.sales.view', $sale->id) }}"
                                   class="inline-flex items-center gap-1 px-4 py-2
                                          bg-emerald-600 hover:bg-emerald-700
                                          text-white rounded-md shadow text-xs">
                                    <i data-lucide="eye" class="w-4 h-4"></i> View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
@endsection
