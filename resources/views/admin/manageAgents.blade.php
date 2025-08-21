@extends('layouts.app')

@section('content')
{{-- ───────── Header & KPI chips ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Manage Agents</h1>

        <div class="mt-6 flex flex-wrap gap-6">
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">Total Agents</span>
                <span class="text-2xl font-bold">
                    {{ \App\Models\User::where('role', 'agent')->count() }}
                </span>
            </div>
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">Active Agents</span>
                <span class="text-2xl font-bold">
                    {{ \App\Models\User::where('role', 'agent')->where('status', 'active')->count() }}
                </span>
            </div>
            <div class="flex flex-col bg-white/20 backdrop-blur px-5 py-4 rounded-lg">
                <span class="text-xs uppercase tracking-wide text-white/80">Inactive Agents</span>
                <span class="text-2xl font-bold">
                    {{ \App\Models\User::where('role', 'agent')->where('status', 'inactive')->count() }}
                </span>
            </div>
        </div>
    </div>
</section>

<div class="space-y-12">

    {{-- Flash message --}}
    @if(session('success'))
        <div class="rounded-lg bg-emerald-500/90 text-white px-4 py-3 shadow">
            {{ session('success') }}
        </div>
    @endif

    {{-- ───────── Agents table ───────── --}}
    <section class="bg-white rounded-xl shadow p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold">Agents Overview</h2>

            <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.createAgent') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-medium shadow">
                <i data-lucide="plus" class="w-4 h-4"></i> Add New Agent
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Agent Name</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Email</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Role</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach(\App\Models\User::where('role', 'agent')->get() as $agent)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                {{ $agent->first_name }} {{ $agent->last_name }}
                            </td>
                            <td class="px-4 py-3">{{ $agent->email }}</td>
                            <td class="px-4 py-3">{{ ucfirst($agent->role) }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.editAgent', $agent->id) }}"
                                   class="text-nwbsMid hover:underline">Edit</a>

                                <span class="text-gray-300 mx-1">|</span>

                                <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.deleteAgent', $agent->id) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:underline"
                                            onclick="return confirm('Delete this agent?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
