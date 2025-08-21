@extends('layouts.app')

@section('content')
{{-- ══════════════════  HERO  ══════════════════ --}}
<section class="mb-14">
    <div class="rounded-3xl bg-gradient-to-r from-nwbsNavy to-nwbsMid
                p-12 text-white shadow-xl">
        <h1 class="text-3xl font-bold tracking-tight">
            Add&nbsp;New&nbsp;Recruit
        </h1>
        <p class="mt-2 text-sm text-white/80 max-w-3xl">
            Complete every required field (<span class="text-pink-300">*</span>)
            to onboard your new recruit and start earning overrides.
        </p>
    </div>
</section>

{{-- ══════════════════  FORM CARD  ══════════════════ --}}
<section class="max-w-5xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl p-10">

        <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.addRecruit') }}" method="POST" class="space-y-10">
            @csrf

            {{-- Name --}}
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="first_name" class="form-label">First Name*</label>
                    <input id="first_name" name="first_name" value="{{ old('first_name') }}"
                           required class="form-input">
                </div>
                <div>
                    <label for="last_name" class="form-label">Last Name*</label>
                    <input id="last_name" name="last_name" value="{{ old('last_name') }}"
                           required class="form-input">
                </div>
            </div>

            {{-- Contact --}}
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="email" class="form-label">Email Address*</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                           required class="form-input">
                </div>
                <div>
                    <label for="phone" class="form-label">Phone Number*</label>
                    <input id="phone" name="phone" value="{{ old('phone') }}"
                           required class="form-input">
                </div>
            </div>

            {{-- Commission Details Title --}}
            <div>
                <h2 class="text-xl font-semibold">Commission Details</h2>
            </div>

            {{-- Enhanced Commission --}}
            <div>
                <label for="enhanced_commission" class="form-label">Enhanced Commission</label>
                <input id="enhanced_commission"
                       name="enhanced_commission"
                       type="number"
                       step="0.01"
                       value="{{ old('enhanced_commission', 75) }}"
                       required
                       class="form-input">
            </div>

            {{-- Premium Commission --}}
            <div>
                <label for="premium_commission" class="form-label">Premium Commission</label>
                <input id="premium_commission"
                       name="premium_commission"
                       type="number"
                       step="0.01"
                       value="{{ old('premium_commission', 125) }}"
                       required
                       class="form-input">
            </div>

            {{-- Address --}}
            <div>
                <label for="address" class="form-label">Address</label>
                <input id="address" name="address"
                       value="{{ old('address') }}"
                       class="form-input">
            </div>

            {{-- City / State / ZIP --}}
            <div class="grid sm:grid-cols-3 gap-6">
                <div>
                    <label for="city" class="form-label">City</label>
                    <input id="city" name="city" value="{{ old('city') }}" class="form-input">
                </div>
                <div>
                    <label for="state" class="form-label">State</label>
                    <input id="state" name="state" value="{{ old('state') }}" class="form-input">
                </div>
                <div>
                    <label for="zip_code" class="form-label">ZIP Code</label>
                    <input id="zip_code" name="zip_code" value="{{ old('zip_code') }}" class="form-input">
                </div>
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full py-3 bg-nwbsMid hover:bg-nwbsNavy
                           text-white font-semibold rounded-lg shadow">
                Add Recruit
            </button>
        </form>

       
    </div>
</section>

@push('scripts')
<style>
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1; }
    .form-input { @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid; }
</style>
@endpush
@endsection
