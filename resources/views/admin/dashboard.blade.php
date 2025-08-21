@extends('layouts.app')

@section('content')
{{-- ───────── Hero + KPI chips ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">
            Welcome back, {{ Auth::user()->first_name }}!
        </h1>

        <div class="mt-6 flex flex-wrap gap-6">
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">Active Users</span>
                <span class="text-2xl font-bold">{{ $activeUsers }}</span>
            </div>
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">Total Sales</span>
                <span class="text-2xl font-bold">${{ number_format($totalSales, 2) }}</span>
            </div>
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">Pending Tasks</span>
                <span class="text-2xl font-bold">{{ $pendingTasks }}</span>
            </div>
        </div>
    </div>
</section>

{{-- ───────── Two-column grid ───────── --}}
<div class="grid xl:grid-cols-2 gap-10">

    {{-- Recent Activity --}}
    <section class="bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-semibold mb-6">Recent Activity</h2>
        @if($recentActivities->isEmpty())
            <p class="text-gray-500">No recent activity to show.</p>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach($recentActivities as $activity)
                    <li class="py-3">
                        <p><span class="font-semibold text-nwbsMid">{{ $activity->user_name }}</span> {{ $activity->message }}</p>
                        <span class="text-xs text-gray-400">{{ $activity->created_at->format('Y-m-d H:i:s') }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    {{-- Static Notifications --}}
    <section class="bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-semibold mb-6">Notifications</h2>
        <ul class="space-y-3">
            <li class="bg-gray-50 p-4 rounded-lg shadow-sm">
                <strong>New Agent Registered</strong>
                <span class="block text-xs text-gray-500">{{ now()->subHours(2)->format('Y-m-d H:i:s') }}</span>
            </li>
            <li class="bg-gray-50 p-4 rounded-lg shadow-sm">
                <strong>Weekly Sales Report Available</strong>
                <span class="block text-xs text-gray-500">{{ now()->subDays(1)->format('Y-m-d H:i:s') }}</span>
            </li>
        </ul>
    </section>

    {{-- Admin Tools --}}
    <section class="bg-white rounded-xl shadow p-6 xl:col-span-2">
        <h2 class="text-xl font-semibold mb-6">Admin Tools</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="flex flex-col bg-gray-50 rounded-lg shadow p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="p-3 rounded-lg bg-emerald-500/10 text-emerald-600">
                        <i data-lucide="download" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-semibold">Export Statistics</h3>
                </div>
                <p class="flex-1">Download detailed reports on users, sales, and tasks.</p>
                <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.exportStats') }}" method="POST" class="mt-6">
                    @csrf
                    <button type="submit"
                            class="w-full py-2 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-medium">
                        Export CSV
                    </button>
                </form>
            </div>

            <div class="flex flex-col bg-gray-50 rounded-lg shadow p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="p-3 rounded-lg bg-cyan-500/10 text-cyan-600">
                        <i data-lucide="megaphone" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-semibold">Announcements</h3>
                </div>
                <p class="flex-1">Create and manage announcements for agents and staff.</p>
                <button onclick="location.href='{{ \App\Helpers\RouteHelper::embeddedRoute('admin.announcements') }}'"
                        class="w-full py-2 mt-6 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-medium">
                    Manage
                </button>
            </div>
        </div>
    </section>

    {{-- Add New Sale form --}}
    <section class="bg-white rounded-xl shadow p-8 xl:col-span-2">
        <h2 class="text-2xl font-semibold mb-8">Add New Sale</h2>

        <form method="POST" action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.sales.store') }}" class="space-y-10">
            @csrf

            {{-- Client info --}}
            <div>
                <h3 class="text-lg font-semibold mb-4">Client Information</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="client_name" class="form-label">Client Name</label>
                        <input id="client_name" name="client_name" type="text" required class="form-input">
                    </div>
                    <div>
                        <label for="business_name" class="form-label">Business Name</label>
                        <input id="business_name" name="business_name" type="text" class="form-input">
                    </div>
                    <div class="md:col-span-2">
                        <label for="address" class="form-label">Address</label>
                        <input id="address" name="address" type="text" class="form-input">
                    </div>
                    <div>
                        <label for="city" class="form-label">City</label>
                        <input id="city" name="city" type="text" class="form-input">
                    </div>
                    <div>
                        <label for="state" class="form-label">State</label>
                        <input id="state" name="state" type="text" class="form-input">
                    </div>
                    <div>
                        <label for="zip" class="form-label">Zip Code</label>
                        <input id="zip" name="zip" type="text" class="form-input">
                    </div>
                    <div>
                        <label for="phone" class="form-label">Phone</label>
                        <input id="phone" name="phone" type="text" class="form-input">
                    </div>
                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" class="form-input">
                    </div>
                </div>
            </div>

            {{-- Agent & product --}}
            <div>
                <h3 class="text-lg font-semibold mb-4">Agent & Product</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="agent_id" class="form-label">Select Agent</label>
                        <select id="agent_id" name="agent_id" class="form-input">
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="product_id" class="form-label">Select Product</label>
                        <select id="product_id" name="product_id" class="form-input">
                            <option value="">-- Choose a Product --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Pricing --}}
            <div>
                <h3 class="text-lg font-semibold mb-4">Pricing</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label for="base_price" class="form-label">Base Price</label>
                        <input id="base_price" name="base_price" type="number" value="500" required class="form-input">
                    </div>
                    <div>
                        <label for="shipping_fee" class="form-label">Shipping Fee</label>
                        <input id="shipping_fee" name="shipping_fee" type="number" class="form-input">
                    </div>
                    <div>
                        <label for="processing_fee" class="form-label">Processing Fee</label>
                        <input id="processing_fee" name="processing_fee" type="number" class="form-input">
                    </div>
                </div>
            </div>

            {{-- Calculated outputs --}}
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="form-label">Calculated Sale Amount</label>
                    <p id="calculated-sale-amount" class="output-box">0.00</p>
                </div>
                <div>
                    <label class="form-label">Calculated Commission</label>
                    <p id="calculated-commission" class="output-box">0.00</p>
                </div>
            </div>

            {{-- submit --}}
            <button type="submit" class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
                Submit Sale
            </button>
        </form>
    </section>
</div>

{{-- shared styles & JS --}}
@push('scripts')
<style>
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1; }
    .form-input { @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid; }
    .output-box { @apply bg-gray-50 border rounded-md p-3 font-semibold; }
</style>

<script>
const base = document.getElementById('base_price'),
      ship = document.getElementById('shipping_fee'),
      proc = document.getElementById('processing_fee'),
      saleOut = document.getElementById('calculated-sale-amount'),
      commOut = document.getElementById('calculated-commission');

function calc() {
    const b = parseFloat(base.value)||0,
          s = parseFloat(ship.value)||0,
          p = parseFloat(proc.value)||0;
    saleOut.textContent = (b + s).toFixed(2);
    commOut.textContent = (b - p).toFixed(2);
}
[base, ship, proc].forEach(el => el.addEventListener('input', calc));
calc();
</script>
@endpush
@endsection
