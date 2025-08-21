@extends('layouts.app')

@section('content')
{{-- ───────── Page header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Commissions Management</h1>
    </div>
</section>

{{-- ───────── Commissions table ───────── --}}
<section class="bg-white rounded-xl shadow p-8">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Agent</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Sale&nbsp;ID</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Amount</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Type</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($commissions as $commission)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $commission->user->name }}</td>
                        <td class="px-4 py-3">{{ $commission->sale_id }}</td>
                        <td class="px-4 py-3">${{ $commission->commission_amount }}</td>
                        <td class="px-4 py-3">{{ ucfirst($commission->commission_type) }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-1 rounded {{ $commission->status==='pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-emerald-100 text-emerald-800' }}">
                                {{ ucfirst($commission->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($commission->status === 'pending')
                                <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.approveCommission', $commission->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs shadow">
                                        Approve
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
