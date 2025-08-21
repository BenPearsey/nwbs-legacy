@extends('layouts.app')

@section('content')
{{-- ═══════════════════  HERO  ═══════════════════ --}}
<section class="mb-14">
    <div class="rounded-3xl bg-gradient-to-r from-nwbsNavy to-nwbsMid
                p-12 text-white shadow-xl">
        <h1 class="text-3xl font-bold tracking-tight">
            Remote&nbsp;Sale&nbsp;Instructions
        </h1>
        <p class="mt-2 text-sm text-white/80 max-w-3xl">
            Share these steps with your client so their remote order flows
            smoothly—and so the sale appears in your tracker with zero delays.
        </p>
    </div>
</section>

{{-- ═══════════════════  STEP CARD  ═══════════════════ --}}
<section class="max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl p-10">
        <ol class="relative border-l-2 border-nwbsMid pl-8 space-y-10">

            <li class="step">
                The client will receive an email containing the funnel link.
            </li>

            <li class="step">
                The funnel opens with the contract. The client must enter their
                <strong>name & email</strong>.
                <br><span class="text-sm text-gray-500">
                    The email <em>must</em> match the one submitted on the intake form.
                </span>
            </li>

            <li class="step">
                Confirm your name appears as the agent of record and the
                client’s name is above the signature/date line.
            </li>

            <li class="step">
                After signing, the client clicks <strong>Finish</strong> (top-right)
                and waits for the success message before choosing <em>Next</em>.
            </li>

            <li class="step">
                On the payment page, ensure all billing info is correct.
                <br>Let them know the Reputation Management service includes
                <em>one</em> QR-code stand. Additional stands require checking the
                box and selecting a quantity.
            </li>

            <li class="step">
                Upon payment, a “Thank You” page confirms their order.
            </li>

            <li class="step">
                A NWBS team member will reach out within <strong>24 hours</strong>
                (weekdays 8 am – 5 pm).
                <br>Questions? Contact you directly, email
                <a href="mailto:support@noworrybizsolutions.com"
                   class="text-nwbsMid hover:underline">support@noworrybizsolutions.com</a>,
                or call <span class="whitespace-nowrap">+1 (888) 609-8007</span>.
            </li>

        </ol>

        <div class="text-center mt-12">
            <button onclick="window.location.href='{{ \App\Helpers\RouteHelper::embeddedRoute('agent.dashboard') }}'"
                    class="px-8 py-3 bg-nwbsMid hover:bg-nwbsNavy
                           text-white rounded-lg shadow">
                Close
            </button>
        </div>
    </div>
</section>

@push('scripts')
<style>
    /* timeline dots */
    .step{
        @apply relative pl-6 text-[15px] leading-relaxed;
    }
    .step::before{
        @apply content-[''] absolute -left-[15px] top-1.5
               w-3 h-3 rounded-full bg-nwbsMid ring-4 ring-white;
    }
</style>
@endpush
@endsection
