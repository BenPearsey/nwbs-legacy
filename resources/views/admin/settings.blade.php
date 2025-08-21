@extends('layouts.app')

@section('content')
{{-- ───────── Header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Settings</h1>
    </div>
</section>

<div class="grid lg:grid-cols-2 gap-12 mb-24">

    {{-- ───────── Platform Features ───────── --}}
    <section class="bg-white rounded-xl shadow p-8">
        <h2 class="text-2xl font-semibold mb-6">Platform Features</h2>

        <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.updateSettings') }}" method="POST" class="space-y-6">
            @csrf @method('PUT')

            {{-- agent self-registration --}}
            <div>
                <label for="enable_agent_registration" class="form-label">
                    Enable Agent Self-Registration
                </label>
                <select id="enable_agent_registration" name="enable_agent_registration" class="form-input">
                    <option value="1" {{ $settings['enable_agent_registration'] ? 'selected' : '' }}>Enabled</option>
                    <option value="0" {{ !$settings['enable_agent_registration'] ? 'selected' : '' }}>Disabled</option>
                </select>
            </div>

            {{-- require approval --}}
            <div>
                <label for="require_agent_approval" class="form-label">
                    Require Admin Approval for New Agents
                </label>
                <select id="require_agent_approval" name="require_agent_approval" class="form-input">
                    <option value="1" {{ $settings['require_agent_approval'] ? 'selected' : '' }}>Enabled</option>
                    <option value="0" {{ !$settings['require_agent_approval'] ? 'selected' : '' }}>Disabled</option>
                </select>
            </div>

            {{-- client portal --}}
            <div>
                <label for="enable_client_portal" class="form-label">
                    Enable Client Portal Access
                </label>
                <select id="enable_client_portal" name="enable_client_portal" class="form-input">
                    <option value="1" {{ $settings['enable_client_portal'] ? 'selected' : '' }}>Enabled</option>
                    <option value="0" {{ !$settings['enable_client_portal'] ? 'selected' : '' }}>Disabled</option>
                </select>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
                Save Changes
            </button>
        </form>
    </section>

    {{-- ───────── Notification Preferences ───────── --}}
    <section class="bg-white rounded-xl shadow p-8">
        <h2 class="text-2xl font-semibold mb-6">Notification Preferences</h2>

        <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.updateNotifications') }}" method="POST" class="space-y-6">
            @csrf @method('PUT')

            {{-- notify signup --}}
            <div>
                <label for="notify_on_agent_signup" class="form-label">
                    Notify Admin on New Agent Signup
                </label>
                <select id="notify_on_agent_signup" name="notify_on_agent_signup" class="form-input">
                    <option value="1" {{ $settings['notify_on_agent_signup'] ? 'selected' : '' }}>Enabled</option>
                    <option value="0" {{ !$settings['notify_on_agent_signup'] ? 'selected' : '' }}>Disabled</option>
                </select>
            </div>

            {{-- notify assignment --}}
            <div>
                <label for="notify_on_client_assignment" class="form-label">
                    Notify Assigned Agent on New Client
                </label>
                <select id="notify_on_client_assignment" name="notify_on_client_assignment" class="form-input">
                    <option value="1" {{ $settings['notify_on_client_assignment'] ? 'selected' : '' }}>Enabled</option>
                    <option value="0" {{ !$settings['notify_on_client_assignment'] ? 'selected' : '' }}>Disabled</option>
                </select>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
                Save Preferences
            </button>
        </form>
    </section>
</div>

{{-- shared field styles --}}
@push('scripts')
<style>
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1; }
    .form-input { @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid; }
</style>
@endpush
@endsection
