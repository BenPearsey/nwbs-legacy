@extends('layouts.app')

@section('content')
{{-- ───────── Page header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Support Tickets</h1>
        <p class="mt-2 text-sm text-white/80">Manage and respond to tickets submitted by agents.</p>
    </div>
</section>

{{-- ───────── Filter bar ───────── --}}
<section class="mb-8">
    <form method="GET" action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.tickets') }}"
          class="flex flex-wrap gap-4 items-center bg-white rounded-xl shadow px-6 py-4 max-w-xl">
        <select name="status"
                class="w-48 rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid">
            <option value="">All Statuses</option>
            <option value="open"     {{ request('status')==='open'     ? 'selected' : '' }}>Open</option>
            <option value="pending"  {{ request('status')==='pending'  ? 'selected' : '' }}>Pending</option>
            <option value="resolved" {{ request('status')==='resolved' ? 'selected' : '' }}>Resolved</option>
        </select>

        <button type="submit"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-medium shadow">
            Filter
        </button>
    </form>
</section>

{{-- ───────── Tickets table ───────── --}}
<section class="bg-white rounded-xl shadow p-8 mb-24">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Agent</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Subject</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Ticket&nbsp;#</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($tickets as $ticket)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $ticket->user->name ?? 'Unknown' }}</td>
                        <td class="px-4 py-3">{{ $ticket->subject }}</td>
                        <td class="px-4 py-3">
                            @php
                                $clr = match($ticket->status) {
                                    'open'     => 'bg-red-100 text-red-700',
                                    'pending'  => 'bg-yellow-100 text-yellow-700',
                                    default    => 'bg-emerald-100 text-emerald-700',
                                };
                            @endphp
                            <span class="inline-block px-2 py-1 rounded {{ $clr }}">
                                {{ ucfirst($ticket->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $ticket->ticket_number }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.tickets.view', $ticket->id) }}"
                               class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white text-xs shadow">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            No tickets available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
