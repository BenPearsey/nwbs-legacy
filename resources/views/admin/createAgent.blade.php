@extends('layouts.app')

@section('content')
{{-- ───────── Page header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Create New Agent</h1>
    </div>
</section>

{{-- ───────── Flash + validation errors ───────── --}}
@if(session('success'))
    <div class="rounded-lg bg-emerald-500/90 text-white px-4 py-3 shadow mb-8">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="rounded-lg bg-red-500/90 text-white px-4 py-3 shadow mb-8">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- ───────── Form card ───────── --}}
<section class="bg-white rounded-xl shadow p-8 max-w-3xl mx-auto">
    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.createAgent') }}" method="POST" class="space-y-8">
        @csrf

        {{-- First / last name --}}
        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="first_name" class="form-label">First Name</label>
                <input id="first_name" name="first_name" required class="form-input">
            </div>
            <div>
                <label for="last_name" class="form-label">Last Name</label>
                <input id="last_name" name="last_name" required class="form-input">
            </div>
        </div>

        <div>
            <label for="email" class="form-label">Agent Email</label>
            <input id="email" name="email" type="email" required class="form-input">
        </div>

        {{-- Product & commissions --}}
        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="product_id" class="form-label">Select Product</label>
                <select id="product_id" name="product_id" class="form-input">
                    @foreach(\App\Models\Product::all() as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="first_month_commission" class="form-label">First-Month Commission</label>
                <input id="first_month_commission" name="first_month_commission" type="number" required class="form-input">
            </div>
            <div>
                <label for="residual_commission" class="form-label">Residual Commission</label>
                <input id="residual_commission" name="residual_commission" type="number" required class="form-input">
            </div>
            <div>
                <label for="referrer_id" class="form-label">Referrer ID (optional)</label>
                <input id="referrer_id" name="referrer_id" class="form-input">
            </div>
        </div>

        {{-- Address --}}
        <div>
            <label for="address" class="form-label">Address</label>
            <input id="address" name="address" class="form-input">
        </div>

        {{-- DOB & SSN --}}
        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="dob" class="form-label">Date of Birth</label>
                <input id="dob" name="dob" type="date" class="form-input">
            </div>
            <div>
                <label for="ssn" class="form-label">SSN</label>
                <input id="ssn" name="ssn" class="form-input">
            </div>
        </div>

        <button type="submit"
                class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
            Create Agent
        </button>
    </form>
</section>

{{-- shared field styles --}}
@push('scripts')
<style>
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1; }
    .form-input { @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid; }
</style>
@endpush
@endsection
