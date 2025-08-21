@extends('layouts.app')

@section('content')
{{-- ───────── Header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Edit Announcement</h1>
    </div>
</section>

{{-- ───────── Edit form card ───────── --}}
<section class="bg-white rounded-xl shadow p-8 max-w-4xl mx-auto mb-24">
    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.updateAnnouncement', $announcement->id) }}" method="POST"
          enctype="multipart/form-data" class="space-y-8">
        @csrf @method('PUT')

        <div>
            <label for="title" class="form-label">Title</label>
            <input id="title" name="title" value="{{ $announcement->title }}" required class="form-input">
        </div>

        <div>
            <label for="body" class="form-label">Body</label>
            <textarea id="body" name="body" rows="4" class="form-input">{{ $announcement->body }}</textarea>
        </div>

        <div>
            <label for="file" class="form-label">Replace File (optional)</label>
            <input id="file" type="file" name="file" class="form-input">
            @if($announcement->file_path)
                <p class="text-sm mt-2">
                    Current file:
                    <a href="{{ asset('storage/'.$announcement->file_path) }}" target="_blank"
                       class="text-nwbsMid hover:underline">View</a>
                </p>
            @endif
        </div>

        <div>
            <label for="link" class="form-label">Link (optional)</label>
            <input id="link" type="url" name="link" value="{{ $announcement->link }}" class="form-input">
        </div>

        <button type="submit"
                class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
            Update Announcement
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
