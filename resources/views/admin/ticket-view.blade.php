@extends('layouts.app')

@section('content')
{{-- ───────── Header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Ticket Details</h1>
    </div>
</section>

{{-- ───────── Ticket card ───────── --}}
<section class="bg-white rounded-xl shadow p-8 mb-24 max-w-4xl mx-auto">
    {{-- meta --}}
    <div class="space-y-4">
        <p><strong>Agent:</strong> {{ $ticket->user->name ?? 'Unknown' }}</p>
        <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
        <p><strong>Message:</strong> {{ $ticket->message }}</p>
        <p><strong>Status:</strong>
            @php
                $clr = match($ticket->status){
                    'open'     => 'bg-red-100 text-red-700',
                    'pending'  => 'bg-yellow-100 text-yellow-700',
                    default    => 'bg-emerald-100 text-emerald-700',
                };
            @endphp
            <span class="inline-block px-2 py-1 rounded {{ $clr }}">
                {{ ucfirst($ticket->status) }}
            </span>
        </p>
        <p><strong>Submitted On:</strong> {{ $ticket->created_at->format('M d, Y H:i') }}</p>
    </div>

    {{-- conversation --}}
    <h2 class="text-2xl font-semibold mt-10 mb-4">Conversation</h2>
    <div class="bg-gray-50 border rounded-lg max-h-80 overflow-y-auto px-6 py-4 space-y-6">
        @forelse($ticket->comments as $comment)
            <div>
                <p class="font-semibold text-nwbsMid">{{ $comment->user->name ?? 'Unknown' }}</p>
                <p class="mt-1">{{ $comment->message }}</p>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $comment->created_at->format('M d, Y H:i') }}
                </p>
            </div>
        @empty
            <p class="text-gray-500 text-center">No comments yet.</p>
        @endforelse
    </div>

    {{-- add comment --}}
    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.tickets.comment', $ticket->id) }}" method="POST" class="mt-8 space-y-4">
        @csrf
        <textarea name="message" rows="4" required
                  class="w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid p-4"
                  placeholder="Add a comment…"></textarea>
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
            Add Comment
        </button>
    </form>

    {{-- resolve --}}
    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.tickets.resolve', $ticket->id) }}" method="POST" class="mt-6">
        @csrf @method('PATCH')
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold shadow">
            Resolve Ticket
        </button>
    </form>
</section>
@endsection
