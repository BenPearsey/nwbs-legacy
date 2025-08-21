@extends('layouts.app')

@section('content')
{{-- ───────── Page heading ───────── --}}
<h1 class="text-3xl font-semibold mb-12">Update Sale</h1>

{{-- ========== Sale summary card ========== --}}
<section class="bg-white rounded-xl shadow p-8 mb-12">
    <h2 class="text-xl font-semibold mb-6">Basic Details</h2>

    <div class="grid md:grid-cols-2 gap-6 text-sm">
        <p><span class="font-semibold text-gray-700">Sale&nbsp;ID:</span> {{ $sale->id }}</p>
        <p><span class="font-semibold text-gray-700">Client Name:</span>
            {{ $sale->client ? $sale->client->name : 'N/A' }}
        </p>
        <p><span class="font-semibold text-gray-700">Agent Name:</span>
            {{ optional($sale->agent)->name ?? 'N/A' }}
        </p>
        <p><span class="font-semibold text-gray-700">Sale Amount:</span>
            ${{ number_format($sale->sale_amount, 2) }}
        </p>
    </div>
</section>

{{-- ========== Update form card ========== --}}
<section class="bg-white rounded-xl shadow p-8">
    <h2 class="text-xl font-semibold mb-6">Edit Progress</h2>

    <form method="POST" action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.sales.saveProgress', $sale->id) }}" class="space-y-6">
        @csrf
        {{-- use PATCH if your controller expects it --}}
        {{-- @method('PATCH') --}}

        {{-- Sale status --}}
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Sale Status</label>
            <select id="status" name="status"
                    class="w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid">
                <option value="in_progress" @selected($sale->status === 'in_progress')>In Progress</option>
                <option value="completed"   @selected($sale->status === 'completed')>Completed</option>
            </select>
        </div>

        {{-- Progress details --}}
        <div>
            <label for="progress_details" class="block text-sm font-medium text-gray-700 mb-1">
                Progress Details
            </label>
            <textarea id="progress_details" name="progress_details" rows="4"
                      class="w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid">{{ $sale->progress_details ?? '' }}</textarea>
        </div>

        {{-- Progress percentage --}}
        <div>
            <label for="progress_percentage" class="block text-sm font-medium text-gray-700 mb-1">
                Progress&nbsp;Percentage
            </label>
            <input id="progress_percentage" name="progress_percentage" type="number"
                   value="{{ $sale->progress_percentage ?? 0 }}"
                   class="w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid">
        </div>

        <button type="submit"
                class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
            Save Changes
        </button>
    </form>
</section>
@endsection
