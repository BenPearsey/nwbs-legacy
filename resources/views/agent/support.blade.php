@extends('layouts.app')

@section('content')

{{-- ═════════════════════════════╗
   ║        HERO  SECTION       ║
   ╚════════════════════════════╝--}}
<section class="mb-16">
    <div class="rounded-3xl bg-gradient-to-br from-nwbsNavy via-nwbsNavy to-nwbsMid p-12 text-white shadow-xl">
        <h1 class="text-4xl font-bold tracking-tight flex items-center gap-3">
            <i data-lucide="life-buoy" class="w-8 h-8"></i>
            Support&nbsp;Center
        </h1>
        <p class="mt-2 text-sm text-white/80">
            Reach out to the NWBS team or review your existing tickets.
        </p>
    </div>
</section>



{{-- ═════════════════════════════╗
   ║    CONTACT  INFORMATION    ║
   ╚════════════════════════════╝--}}
<section class="max-w-7xl mx-auto mb-16">
    <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col md:flex-row md:items-center gap-8">
        <div class="flex-1 space-y-4 text-sm">
            <p>
                <strong class="text-gray-700">Email:&nbsp;</strong>
                <a href="mailto:support@noworrybizsolutions.com?subject=Support%20Request"
                   class="text-nwbsMid hover:underline">
                    support@noworrybizsolutions.com
                </a>
            </p>
            <p>
                <strong class="text-gray-700">Phone:&nbsp;</strong>
                <a href="tel:+18886098007" class="text-nwbsMid hover:underline">
                    +1&nbsp;888-609-8007
                </a>
            </p>
        </div>
        <div>
            <i data-lucide="headset" class="w-16 h-16 text-nwbsMid"></i>
        </div>
    </div>
</section>



{{-- ═════════════════════════════╗
   ║       TWO-COLUMN GRID      ║
   ╚════════════════════════════╝--}}
<div class="max-w-7xl mx-auto grid gap-12 lg:grid-cols-2">

    {{-- ─── Submit Ticket ─── --}}
    <section class="bg-white rounded-2xl shadow-lg p-10">
        <h2 class="text-2xl font-semibold mb-6 flex items-center gap-2">
            <i data-lucide="mail-plus" class="w-6 h-6 text-nwbsMid"></i>
            Submit&nbsp;a&nbsp;Ticket
        </h2>

        <p class="text-sm text-gray-600 mb-8">
            Provide a clear subject and detailed message so we can assist you quickly.
        </p>

        <form method="POST" action="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.support.submit') }}" class="space-y-6">
            @csrf
            <div>
                <label for="subject" class="form-label">Subject</label>
                <input id="subject" name="subject" type="text" class="form-input" required>
            </div>

            <div>
                <label for="message" class="form-label">Message</label>
                <textarea id="message" name="message" rows="5" class="form-input" required></textarea>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold rounded-lg shadow">
                Submit Ticket
            </button>
        </form>
    </section>



    {{-- ─── Ticket History ─── --}}
    <section class="bg-white rounded-2xl shadow-lg p-10">
        <h2 class="text-2xl font-semibold mb-6 flex items-center gap-2">
            <i data-lucide="list" class="w-6 h-6 text-nwbsMid"></i>
            Your&nbsp;Tickets
        </h2>

        @if ($tickets->isEmpty())
            <p class="text-sm text-gray-500">You have no open tickets.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="p-3 text-left">Subject</th>
                            <th class="p-3 text-center">Status</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr class="border-b last:border-0 hover:bg-gray-50">
                                <td class="p-3">{{ $ticket->subject }}</td>
                                <td class="p-3 text-center capitalize font-medium">
                                    <span class="@class([
                                           'text-red-600'   => $ticket->status==='open',
                                           'text-yellow-500'=> $ticket->status==='pending',
                                           'text-green-600' => $ticket->status==='resolved'
                                        ])">
                                        {{ $ticket->status }}
                                    </span>
                                </td>
                                <td class="p-3 text-center">
                                    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.tickets.view', $ticket->id) }}"
                                       class="inline-flex items-center gap-1 text-nwbsMid hover:underline">
                                        <i data-lucide="eye" class="w-4 h-4"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

</div>



{{-- ═══════════════════  SHARED SHORT STYLES  ═══════════════════--}}
@push('scripts')
<style>
    .form-label{ @apply block text-sm font-medium text-gray-700 mb-1 }
    .form-input{ @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid }
</style>
<script>lucide.createIcons();</script>
@endpush
@endsection
