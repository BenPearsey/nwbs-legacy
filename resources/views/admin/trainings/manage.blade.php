@extends('layouts.app')

@section('content')
{{-- ───────── Page header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Manage Training Materials</h1>
    </div>
</section>

{{-- ───────── Upload form (accordion-style) ───────── --}}
<section class="mb-14">
    <details class="group max-w-4xl mx-auto bg-white rounded-xl shadow">
        <summary class="flex items-center justify-between cursor-pointer px-6 py-4">
            <span class="font-medium text-lg">Upload New Material</span>
            <i data-lucide="chevron-down"
               class="w-5 h-5 transition group-open:rotate-180"></i>
        </summary>
        <div class="border-t px-6 py-8">
            <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.training.upload') }}" method="POST"
                  enctype="multipart/form-data" class="space-y-8">
                @csrf

                <div>
                    <label for="title" class="form-label">Title</label>
                    <input id="title" name="title" required class="form-input">
                </div>

                <div>
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-input"></textarea>
                </div>

                <div>
                    <label for="category_id" class="form-label">Category</label>
                    <select id="category_id" name="category_id" required class="form-input">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- media type --}}
                <div>
                    <span class="form-label">Training Type</span>
                    <div class="flex items-center gap-10 mt-3">
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="media_type" value="file" checked class="radio">
                            File
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="media_type" value="video" class="radio">
                            Video
                        </label>
                    </div>
                </div>

                <div id="file-upload-container">
                    <label for="file" class="form-label">Upload File</label>
                    <input id="file" type="file" name="file" class="form-input">
                </div>

                <div id="video-url-container" class="hidden">
                    <label for="video_url" class="form-label">YouTube Video URL</label>
                    <input id="video_url" type="url" name="video_url" class="form-input">
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
                    Upload
                </button>
            </form>
        </div>
    </details>
</section>

{{-- ───────── Masonry-like preview grid ───────── --}}
<section class="mb-24">
    <h2 class="text-2xl font-semibold mb-6">Your Materials</h2>

    <div class="columns-1 sm:columns-2 lg:columns-3 gap-6 space-y-6">
        @forelse($trainings as $training)
            <div class="break-inside-avoid bg-white rounded-xl shadow overflow-hidden flex flex-col">
                {{-- preview --}}
                <div class="w-full aspect-video bg-gray-100 flex items-center justify-center">
                    @if($training->media_type === 'video')
                        @php
                            preg_match('/[\\?\\&]v=([^\\?\\&]+)/', $training->video_url, $m);
                            $vid = $m[1] ?? null;
                        @endphp
                        @if($vid)
                            <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.trainings.video', $training->id) }}">
                                <img src="https://img.youtube.com/vi/{{ $vid }}/hqdefault.jpg"
                                     class="object-cover w-full h-full" alt="{{ $training->title }}">
                            </a>
                        @else
                            <span class="text-gray-400">No Preview</span>
                        @endif
                    @else
                        @php $ext = strtolower(pathinfo($training->file_path, PATHINFO_EXTENSION)); @endphp
                        @if(in_array($ext,['jpg','jpeg','png','gif']))
                            <img src="{{ asset('storage/'.$training->file_path) }}"
                                 class="object-cover w-full h-full" alt="{{ $training->title }}">
                        @else
                            <span class="text-gray-400">No Preview</span>
                        @endif
                    @endif
                </div>

                {{-- details --}}
                <div class="p-4 flex-1 flex flex-col">
                    <h3 class="font-semibold leading-snug">{{ $training->title }}</h3>
                    <p class="text-sm text-gray-600 my-2">{{ $training->description }}</p>

                    <div class="mt-auto flex items-center justify-between text-sm">
                        @if($training->media_type === 'video')
                            <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.trainings.video', $training->id) }}"
                               class="text-nwbsMid hover:underline">Watch Video</a>
                        @else
                            <a href="{{ asset('storage/'.$training->file_path) }}" target="_blank"
                               class="text-nwbsMid hover:underline">View / Download</a>
                        @endif

                        <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.training.delete', $training->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete this training material?')"
                                    class="text-red-600 hover:underline">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500 w-full">No training materials available.</p>
        @endforelse
    </div>
</section>

{{-- toggle JS --}}
@push('scripts')
<style>
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1; }
    .form-input { @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid; }
    .radio      { @apply text-nwbsMid focus:ring-nwbsMid; }
</style>

<script>
document.querySelectorAll('input[name="media_type"]').forEach(radio=>{
    radio.addEventListener('change', e=>{
        const isVideo = e.target.value === 'video';
        document.getElementById('video-url-container').classList.toggle('hidden', !isVideo);
        document.getElementById('file-upload-container').classList.toggle('hidden', isVideo);
    });
});
</script>
@endpush
@endsection
