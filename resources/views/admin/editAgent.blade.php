@extends('layouts.app')

@section('content')
{{-- ───────── Header & agent snapshot ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Edit Agent</h1>

        <div class="mt-6 grid sm:grid-cols-3 gap-6">
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">Name</span>
                <span class="text-lg font-semibold">{{ $agent->name }}</span>
            </div>
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">Email</span>
                <span class="text-lg font-semibold break-all">{{ $agent->email }}</span>
            </div>
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">Role</span>
                <span class="text-lg font-semibold">{{ ucfirst($agent->role) }}</span>
            </div>
        </div>
    </div>
</section>

{{-- ───────── Edit form card ───────── --}}
<section class="bg-white rounded-xl shadow p-8 max-w-3xl mx-auto">
    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.updateAgent', $agent->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('POST') {{-- kept exactly as in original --}}

        <div>
            <label for="name" class="form-label">Name</label>
            <input id="name" name="name" value="{{ $agent->name }}" required
                   class="form-input">
        </div>

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ $agent->email }}" required
                   class="form-input">
        </div>

        <div>
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-input">
                <option value="active"   {{ $agent->status === 'active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $agent->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div>
            <label for="address" class="form-label">Address</label>
            <input id="address" name="address" value="{{ $agent->address }}" class="form-input">
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="dob" class="form-label">Date of Birth</label>
                <input id="dob" name="dob" type="date" value="{{ $agent->dob }}" class="form-input">
            </div>
            <div>
                <label for="ssn" class="form-label">SSN</label>
                <input id="ssn" name="ssn" value="{{ $agent->ssn }}" class="form-input">
            </div>
        </div>

        <button type="submit"
                class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
            Update Agent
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
