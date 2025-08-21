@extends('layouts.app')

@section('content')
{{-- ───────── Header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Edit Client</h1>
    </div>
</section>

{{-- ───────── Edit form card ───────── --}}
<section class="bg-white rounded-xl shadow p-8 max-w-3xl mx-auto">
    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.updateClient', $client->id) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="form-label">Client Name</label>
            <input id="name" name="name" value="{{ $client->name }}" required class="form-input">
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="email" class="form-label">Client Email</label>
                <input id="email" name="email" type="email" value="{{ $client->email }}" required class="form-input">
            </div>
            <div>
                <label for="phone" class="form-label">Client Phone</label>
                <input id="phone" name="phone" value="{{ $client->phone }}" required class="form-input">
            </div>
        </div>

        <div>
            <label for="address" class="form-label">Address</label>
            <input id="address" name="address" value="{{ $client->address }}" class="form-input">
        </div>

        <div>
            <label for="agent_id" class="form-label">Assigned Agent</label>
            <select id="agent_id" name="agent_id" class="form-input">
                <option value="">Unassigned</option>
                @foreach($agents as $agent)
                    <option value="{{ $agent->id }}" {{ $client->agent_id == $agent->id ? 'selected' : '' }}>
                        {{ $agent->first_name }} {{ $agent->last_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit"
                class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
            Update Client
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
