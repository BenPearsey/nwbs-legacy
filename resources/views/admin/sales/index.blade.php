@extends('layouts.app')

@section('content')
{{-- ───────── Page Heading ───────── --}}
<h1 class="text-3xl font-semibold mb-12">All Sales</h1>

{{-- ========== In-Progress Sales ========== --}}
<section class="bg-white rounded-xl shadow p-8 mb-12">
    <h2 class="text-2xl font-semibold mb-6">In-Progress Sales</h2>

    @if($inProgressSales->isEmpty())
        <p class="text-gray-500">No in-progress sales at the moment.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Sale&nbsp;ID</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Client</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Agent</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Sale&nbsp;Amount</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($inProgressSales as $sale)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $sale->id }}</td>
                            <td class="px-4 py-3">{{ optional($sale->client)->name }}</td>
                            <td class="px-4 py-3">{{ optional($sale->agent)->name }}</td>
                            <td class="px-4 py-3">${{ number_format($sale->sale_amount, 2) }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.sales.update', $sale->id) }}"
                                   class="inline-block px-4 py-2 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white text-xs font-medium shadow">
                                    Update
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

{{-- ========== Completed Sales ========== --}}
<section class="bg-white rounded-xl shadow p-8">
    <h2 class="text-2xl font-semibold mb-6">Completed Sales</h2>

    @if($completedSales->isEmpty())
        <p class="text-gray-500">No completed sales.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Sale&nbsp;ID</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Client</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Agent</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Sale&nbsp;Amount</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Completed&nbsp;On</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($completedSales as $sale)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $sale->id }}</td>
                            <td class="px-4 py-3">{{ optional($sale->client)->name }}</td>
                            <td class="px-4 py-3">{{ optional($sale->agent)->name }}</td>
                            <td class="px-4 py-3">${{ number_format($sale->sale_amount, 2) }}</td>
                            <td class="px-4 py-3">{{ $sale->updated_at->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
