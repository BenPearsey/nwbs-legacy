@extends('layouts.app')

@section('content')
{{-- ───────── Header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Announcements</h1>
        <p class="mt-2 text-sm text-white/80">Post updates and manage existing announcements.</p>
    </div>
</section>

<div class="grid lg:grid-cols-2 gap-12 mb-24">

    {{-- ───────── New announcement form ───────── --}}
    <section class="bg-white rounded-xl shadow p-8">
        <h2 class="text-2xl font-semibold mb-6">Create New Announcement</h2>

        <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.storeAnnouncement') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="form-label">Title</label>
                <input id="title" name="title" required class="form-input">
            </div>

            <div>
                <label for="body" class="form-label">Body</label>
                <textarea id="body" name="body" rows="4" class="form-input"></textarea>
            </div>

            <div>
                <label for="file" class="form-label">File (optional)</label>
                <input id="file" type="file" name="file" class="form-input">
            </div>

            <div>
                <label for="link" class="form-label">Link (optional)</label>
                <input id="link" type="url" name="link" class="form-input">
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
                Post Announcement
            </button>
        </form>
    </section>

    {{-- ───────── Announcement list ───────── --}}
    <section class="space-y-8">
        @forelse($announcements as $announcement)
            <div class="bg-white rounded-xl shadow">
                <div class="flex items-start justify-between p-6 border-b">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $announcement->title }}</h3>
                        <p class="text-xs text-gray-500">{{ $announcement->created_at->format('F d, Y') }}</p>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.editAnnouncement', $announcement->id) }}"
                           class="inline-flex items-center px-3 py-1 rounded-lg bg-yellow-500 hover:bg-yellow-600 text-white text-xs shadow">
                            Edit
                        </a>

                        <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.deleteAnnouncement', $announcement->id) }}" method="POST"
                              onsubmit="return confirm('Delete this announcement?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center px-3 py-1 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs shadow">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>

                <div class="p-6 space-y-4 text-sm">
                    <p>{{ $announcement->body }}</p>

                    @if($announcement->file_path)
                        <p>
                            <a href="{{ asset('storage/'.$announcement->file_path) }}" target="_blank"
                               class="text-nwbsMid hover:underline">View Attachment</a>
                        </p>
                    @endif

                    @if($announcement->link)
                        <p>
                            <a href="{{ $announcement->link }}" target="_blank"
                               class="text-nwbsMid hover:underline">{{ $announcement->link }}</a>
                        </p>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500">No announcements posted yet.</p>
        @endforelse
    </section>
</div>

{{-- shared form styles --}}
@push('scripts')
<style>
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1; }
    .form-input { @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid; }
</style>
@endpush
@endsection
