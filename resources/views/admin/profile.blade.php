@extends('layouts.app')

@section('content')
{{-- ───────── Header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Admin Profile</h1>
    </div>
</section>

{{-- ───────── Profile form card ───────── --}}
<section class="bg-white rounded-xl shadow p-8 max-w-xl mx-auto mb-24">
    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.updateProfile') }}" method="POST" class="space-y-8">
        @csrf @method('PUT')

        <div>
            <label for="name" class="form-label">Name</label>
            <input id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required class="form-input">
        </div>

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required class="form-input">
        </div>

        <div>
            <label for="phone" class="form-label">Phone (optional)</label>
            <input id="phone" name="phone" value="{{ old('phone', Auth::user()->phone) }}" class="form-input">
        </div>

        <hr class="border-t">

        <div>
            <label for="password" class="form-label">New Password (optional)</label>
            <input id="password" type="password" name="password" class="form-input">
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-input">
        </div>

        <button type="submit"
                class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
            Update Profile
        </button>
    </form>
</section>

{{-- shared styles --}}
@push('scripts')
<style>
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1; }
    .form-input { @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid; }
</style>
@endpush
@endsection
