@extends('layouts.app')

@section('content')
{{-- ───────── Header & KPI chips ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Sales Overview</h1>

        <div class="mt-6 flex flex-wrap gap-6">
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">Total Sales</span>
                <span class="text-2xl font-bold">
                    ${{ number_format(\App\Models\Sale::sum('sale_amount'), 2) }}
                </span>
            </div>
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">First-Month Sales</span>
                <span class="text-2xl font-bold">
                    {{ \App\Models\Sale::where('is_first_month', true)->count() }}
                </span>
            </div>
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">Total Agents</span>
                <span class="text-2xl font-bold">
                    {{ \App\Models\User::where('role', 'agent')->count() }}
                </span>
            </div>
        </div>
    </div>
</section>

<div class="grid xl:grid-cols-2 gap-10">

    {{-- ───────── Create Sale form ───────── --}}
    <section class="bg-white rounded-xl shadow p-8">
        <h2 class="text-2xl font-semibold mb-6">Create New Sale</h2>

        <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.storeSale') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="agent_id" class="block text-sm font-medium text-gray-700 mb-1">Agent</label>
                <select id="agent_id" name="agent_id"
                        class="w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid">
                    @foreach(\App\Models\User::where('role', 'agent')->get() as $agent)
                        <option value="{{ $agent->id }}">{{ $agent->first_name }} {{ $agent->last_name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="sale_amount" class="block text-sm font-medium text-gray-700 mb-1">Sale Amount</label>
                <input id="sale_amount" name="sale_amount" type="number" step="0.01" required
                       class="w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid">
            </div>

            <div class="flex items-center gap-3">
                <input id="is_first_month" name="is_first_month" type="checkbox"
                       class="rounded border-gray-300 text-nwbsMid focus:ring-nwbsMid">
                <label for="is_first_month" class="text-sm text-gray-700">First-Month Sale</label>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
                Submit Sale
            </button>
        </form>
    </section>

    {{-- ───────── Recent Sales table ───────── --}}
    <section class="bg-white rounded-xl shadow p-8">
        <h2 class="text-2xl font-semibold mb-6">Recent Sales</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Agent</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Sale Amount</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">First Month</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach(\App\Models\Sale::latest()->take(10)->get() as $sale)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                {{ $sale->agent->first_name }} {{ $sale->agent->last_name }}
                            </td>
                            <td class="px-4 py-3">
                                ${{ number_format($sale->sale_amount, 2) }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $sale->is_first_month ? 'Yes' : 'No' }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $sale->created_at->format('Y-m-d') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
