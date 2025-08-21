@extends('layouts.app')

@section('content')
{{-- ═══════════════════ SUCCESS HERO ═══════════════════ --}}
<section class="my-20">
    <div class="max-w-3xl mx-auto text-center
                rounded-3xl bg-gradient-to-br from-emerald-600 to-emerald-500
                text-white p-14 shadow-2xl">

        <i data-lucide="check-circle" class="w-16 h-16 mx-auto mb-6"></i>

        <h1 class="text-3xl sm:text-4xl font-extrabold mb-4">
            Agent Added&nbsp;Successfully!
        </h1>

        <p class="max-w-md mx-auto text-white/90 text-sm sm:text-base">
            Your recruit is now part of your downline and has received an email
            with their login instructions.
        </p>

        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.addAgent') }}"
           class="inline-block mt-10 px-8 py-3 rounded-lg
                  bg-white/20 hover:bg-white/30 text-white font-medium shadow">
            Add&nbsp;Another&nbsp;Agent
        </a>
    </div>
</section>

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
@endsection
