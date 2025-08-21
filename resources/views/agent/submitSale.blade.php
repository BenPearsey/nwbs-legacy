@extends('layouts.app')

@section('content')
{{-- ══════════ HERO ══════════ --}}
<section class="mb-14">
    <div class="rounded-3xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-12 text-white shadow-xl">
        <h1 class="text-3xl font-bold tracking-tight">New Client Intake Form</h1>
        <p class="mt-2 text-sm text-white/80">
            Please complete all required fields (<span class="text-pink-300">*</span>).
        </p>
    </div>
</section>

{{-- ══════════ FORM CARD ══════════ --}}
<section class="max-w-5xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl p-10">
        <p class="text-sm text-gray-600 mb-8 text-center">
            Ensure everything is correct before submitting—this information feeds your
            Sales Tracker and downstream commission calculations.
        </p>

        <form method="POST" action="{{ \App\Helpers\RouteHelper::embeddedRoute('create.contact') }}" class="space-y-10">
            @csrf

            {{-- Agent (prefilled / read-only) --}}
            @if(App\Helpers\RoleHelper::isAgent(auth()->user()))
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="agent_name" class="form-label">Agent Name</label>
                    <input id="agent_name" name="agent_name" type="text"
                           value="{{ auth()->user()->name }}" class="form-input bg-gray-100" readonly>
                </div>
                <div>
                    <label for="agent_code" class="form-label">Agent ID</label>
                    <input id="agent_code" name="agent_code" type="text"
                           value="{{ auth()->user()->agent_id }}" class="form-input bg-gray-100" readonly>
                </div>
            </div>
            @endif

            {{-- Client name --}}
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="first_name" class="form-label">First Name*</label>
                    <input id="first_name" name="first_name" type="text" class="form-input" required>
                </div>
                <div>
                    <label for="last_name" class="form-label">Last Name*</label>
                    <input id="last_name" name="last_name" type="text" class="form-input" required>
                </div>
            </div>

            {{-- Business --}}
            <div>
                <label for="business_name" class="form-label">Business Name*</label>
                <input id="business_name" name="business_name" type="text" class="form-input" required>
            </div>

            {{-- Contact --}}
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="email" class="form-label">Email*</label>
                    <input id="email" name="email" type="email" class="form-input" required>
                </div>
                <div>
                    <label for="phone" class="form-label">Phone*</label>
                    <input id="phone" name="phone" type="text" class="form-input" required>
                </div>
            </div>

            {{-- Address (street optional) --}}
            <div>
                <label for="address" class="form-label">Address</label>
                <input id="address" name="address" type="text" class="form-input">
            </div>

            <div class="grid sm:grid-cols-3 gap-6">
                <div>
                    <label for="city" class="form-label">City*</label>
                    <input id="city" name="city" type="text" class="form-input" required>
                </div>
                <div>
                    <label for="state" class="form-label">State*</label>
                    <input id="state" name="state" type="text" class="form-input" required>
                </div>
                <div>
                    <label for="postal_code" class="form-label">Postal Code*</label>
                    <input id="postal_code" name="postal_code" type="text" class="form-input" required>
                </div>
            </div>

            {{-- Sale type --}}
            <div>
                <label for="sale_type" class="form-label">Sale Type*</label>
                <select id="sale_type" name="sale_type" class="form-input" required>
                    <option value="In-Person" selected>In Person</option>
                    <option value="Remote">Remote</option>
                </select>
            </div>

            {{-- NEW: Product tier --}}
            <div>
                <label for="product_tier" class="form-label">Product Tier*</label>
                <select id="product_tier" name="product_tier" class="form-input" required>
                    <option value="Enhanced Reputation Management" selected>
                        Enhanced Reputation Management ($250)
                    </option>
                    <option value="Premium Reputation Management">
                        Premium Reputation Management ($500)
                    </option>
                </select>
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full py-3 bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold rounded-lg shadow">
                Submit Client
            </button>
        </form>
    </div>
</section>

@push('scripts')
<style>
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1; }
    .form-input { @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid; }
</style>
<script>lucide.createIcons();</script>
@endpush
@endsection
