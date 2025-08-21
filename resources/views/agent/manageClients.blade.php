@extends('layouts.app')

@section('content')
{{-- ═════════════════════════════╗
   ║        HERO SECTION        ║
   ╚════════════════════════════╝--}}
<section class="mb-16">
    <div class="rounded-3xl bg-gradient-to-br from-nwbsNavy via-nwbsNavy to-nwbsMid
                p-12 text-white shadow-xl">
        <h1 class="text-4xl font-bold tracking-tight">
            Manage&nbsp;Clients
        </h1>
        <p class="mt-2 text-sm text-white/80 max-w-xl">
            All clients assigned to you appear below. Click **View** to open the full
            profile and product details.
        </p>
    </div>
</section>

{{-- ═════════════════════════════╗
   ║        CLIENT TABLE        ║
   ╚════════════════════════════╝--}}
<section class="max-w-7xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-700">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Phone</th>
                        <th class="px-6 py-4">Address</th>
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($clients as $client)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-medium whitespace-nowrap">
                                {{ $client->name }}
                            </td>
                            <td class="px-6 py-4">{{ $client->email }}</td>
                            <td class="px-6 py-4">{{ $client->phone }}</td>
                            <td class="px-6 py-4">{{ $client->address }}</td>
                            <td class="px-6 py-4">
                                {{ optional($client->product)->name ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a  href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.viewClient', $client->id) }}"
                                    class="inline-flex items-center gap-1
                                           px-4 py-2 rounded-lg text-white
                                           bg-nwbsMid hover:bg-nwbsNavy shadow">
                                    <i data-lucide="eye" class="w-4 h-4"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-slate-400">
                                No clients found under your management.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
@endsection
