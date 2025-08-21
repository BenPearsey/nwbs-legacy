@extends('layouts.app')

@section('content')

{{-- ═════════════════════════════╗
   ║        HERO  SECTION       ║
   ╚════════════════════════════╝--}}
<section class="mb-16">
    <div class="rounded-3xl bg-gradient-to-br from-nwbsNavy via-nwbsNavy to-nwbsMid p-12 text-white shadow-xl">
        <h1 class="text-4xl font-bold tracking-tight flex items-center gap-3">
            <i data-lucide="user-circle" class="w-8 h-8"></i>
            Your&nbsp;Profile
        </h1>
        <p class="mt-2 text-sm text-white/80">
            Update your contact information and login credentials.
        </p>
    </div>
</section>



{{-- ═════════════════════════════╗
   ║        PROFILE CARD        ║
   ╚════════════════════════════╝--}}
<section class="max-w-xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl p-10">

        {{-- flash --}}
        @if (session('success'))
            <div class="mb-8 px-6 py-4 rounded-lg bg-emerald-100 text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.updateProfile') }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- name --}}
            <div>
                <label for="name" class="form-label">Name</label>
                <input id="name" name="name" type="text"
                       value="{{ old('name', Auth::user()->name) }}"
                       class="form-input" required>
            </div>

            {{-- email --}}
            <div>
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email"
                       value="{{ old('email', Auth::user()->email) }}"
                       class="form-input" required>
            </div>

            {{-- phone --}}
            <div>
                <label for="phone" class="form-label">Phone&nbsp;(optional)</label>
                <input id="phone" name="phone" type="text"
                       value="{{ old('phone', Auth::user()->phone) }}"
                       class="form-input">
            </div>

            {{-- password --}}
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="password" class="form-label">New&nbsp;Password&nbsp;(optional)</label>
                    <input id="password" name="password" type="password" class="form-input">
                </div>
                <div>
                    <label for="password_confirmation" class="form-label">Confirm&nbsp;Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-input">
                </div>
            </div>

            {{-- submit --}}
            <button type="submit"
                    class="w-full py-3 bg-nwbsMid hover:bg-nwbsNavy
                           text-white font-semibold rounded-lg shadow">
                Update&nbsp;Profile
            </button>
        </form>
    </div>
</section>



{{-- shared utilities --}}
@push('scripts')
<style>
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1 }
    .form-input { @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid }
</style>
<script>lucide.createIcons();</script>
@endpush
@endsection
