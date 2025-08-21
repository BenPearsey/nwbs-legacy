@extends('layouts.app')

@section('content')
{{-- ───────── Header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Manage Marketing Materials</h1>
    </div>
</section>

{{-- ───────── Upload card ───────── --}}
<section class="bg-white rounded-xl shadow p-8 mb-14 max-w-4xl mx-auto">
    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.uploadMarketing') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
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
            <label for="folder" class="form-label">Folder</label>
            <input id="folder" name="folder" required class="form-input">
        </div>

        <div>
            <label for="file" class="form-label">Upload File</label>
            <input id="file" type="file" name="file" required class="form-input">
        </div>

        <button type="submit"
                class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
            Upload
        </button>
    </form>
</section>

{{-- ───────── Materials gallery ───────── --}}
<section class="mb-24">
    <h2 class="text-2xl font-semibold mb-6">Existing Materials</h2>

    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-8">
        @forelse($materials as $material)
            <div class="bg-white rounded-xl shadow overflow-hidden flex flex-col">
                {{-- Preview area --}}
                <div class="w-full aspect-video bg-gray-100 flex items-center justify-center">
                    @if(strtolower(pathinfo($material->file_path, PATHINFO_EXTENSION)) === 'pdf')
                        <canvas id="pdf-preview-{{ $material->id }}" class="w-full h-full"></canvas>
                    @else
                        <img src="{{ asset('storage/'.$material->file_path) }}"
                             alt="{{ $material->title }}" class="object-cover w-full h-full">
                    @endif
                </div>

                {{-- Metadata --}}
                <div class="p-4 flex-1 flex flex-col">
                    <h3 class="font-semibold leading-snug">{{ $material->title }}</h3>
                    <p class="text-sm text-gray-600 my-2">{{ $material->description }}</p>

                    <a href="{{ asset('storage/'.$material->file_path) }}" target="_blank"
                       class="text-nwbsMid hover:underline text-sm mt-auto">View / Download</a>

                    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.deleteMarketing', $material->id) }}"
                          method="POST" class="mt-3">
                        @csrf @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Delete this file?')"
                                class="text-red-600 text-xs hover:underline">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500 col-span-full">No marketing materials available.</p>
        @endforelse
    </div>
</section>

{{-- PDF.js preview logic (unchanged) --}}
<script src="https://mozilla.github.io/pdf.js/build/pdf.js"></script>
@push('scripts')
<style>
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1; }
    .form-input { @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid; }
</style>

<script>
const pdfjsLib = window['pdfjs-dist/build/pdf'];
pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://mozilla.github.io/pdf.js/build/pdf.worker.js';

@foreach($materials as $material)
@if(strtolower(pathinfo($material->file_path, PATHINFO_EXTENSION)) === 'pdf')
    (function(){
        const canvas  = document.getElementById('pdf-preview-{{ $material->id }}');
        if(!canvas) return;
        const ctx     = canvas.getContext('2d');
        const url     = "{{ asset('storage/'.$material->file_path) }}";
        pdfjsLib.getDocument(url).promise
            .then(pdf => pdf.getPage(1))
            .then(page => {
                const vp = page.getViewport({scale:1});
                canvas.width  = vp.width;
                canvas.height = vp.height;
                return page.render({canvasContext:ctx, viewport:vp}).promise;
            })
            .catch(()=>{ ctx.fillText('Preview error',10,20); });
    })();
@endif
@endforeach
</script>
@endpush
@endsection
