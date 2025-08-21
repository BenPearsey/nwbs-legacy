@extends('layouts.app')

@section('content')

{{-- ═════════════════════════════╗
   ║        HERO  SECTION       ║
   ╚════════════════════════════╝--}}
<section class="mb-16">
    <div class="rounded-3xl bg-gradient-to-br from-nwbsNavy via-nwbsNavy to-nwbsMid p-12 text-white shadow-xl">
        <h1 class="text-4xl font-bold tracking-tight flex items-center gap-3">
            <i data-lucide="ticket" class="w-8 h-8"></i>
            Ticket&nbsp;Details
        </h1>
        <p class="mt-2 text-sm text-white/80">
            Review the conversation and keep your client in the loop.
        </p>
    </div>
</section>



{{-- ═════════════════════════════╗
   ║        TICKET  CARD        ║
   ╚════════════════════════════╝--}}
<section class="max-w-5xl mx-auto space-y-12">

    {{-- ─── Core information ─── --}}
    <div class="bg-white rounded-2xl shadow-lg p-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <h2 class="text-2xl font-semibold text-nwbsMid mb-2">{{ $ticket->subject }}</h2>
                <p class="text-sm text-gray-500">Created&nbsp;{{ $ticket->created_at->format('M&nbsp;d,&nbsp;Y&nbsp;·&nbsp;H:i') }}</p>
            </div>

            {{-- status badge --}}
            <span class="@class([
                    'px-4 py-2 rounded-full text-sm font-semibold',
                    'bg-red-600  text-white'=> $ticket->status==='open',
                    'bg-yellow-500 text-white'=> $ticket->status==='pending',
                    'bg-green-600 text-white'=> $ticket->status==='resolved'
                ])">
                {{ ucfirst($ticket->status) }}
            </span>
        </div>

        {{-- original message --}}
        <div class="mt-8">
            <h3 class="text-sm font-medium text-gray-700 mb-2">Your&nbsp;Message</h3>
            <p class="bg-gray-50 border rounded-lg p-6 text-gray-800 whitespace-pre-line">
                {{ $ticket->message }}
            </p>
        </div>
    </div>



    {{-- ─── Admin responses ─── --}}
    <div class="bg-white rounded-2xl shadow-lg p-10">
        <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">
            <i data-lucide="messages-square" class="w-5 h-5 text-nwbsMid"></i>
            Admin&nbsp;Responses
        </h2>

        @if ($ticket->comments->isEmpty())
            <p class="text-sm text-gray-500">No responses yet. Our team will get back to you shortly.</p>
        @else
            <div class="space-y-6">
                @foreach ($ticket->comments as $comment)
                    <div class="bg-gray-50 border rounded-lg p-6">
                        <p class="whitespace-pre-line text-gray-800">{{ $comment->message }}</p>
                        <span class="block text-[11px] text-gray-500 mt-3">
                            Admin&nbsp;·&nbsp;{{ $comment->created_at->format('M d, Y · H:i') }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>



    {{-- ─── Back button ─── --}}
    <div class="text-center">
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.support') }}"
           class="inline-flex items-center gap-2 px-8 py-3 bg-nwbsMid hover:bg-nwbsNavy
                  text-white font-semibold rounded-lg shadow">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back&nbsp;to&nbsp;Support
        </a>
    </div>
</section>



@push('scripts')
<script>lucide.createIcons();</script>
@endpush
@endsection
