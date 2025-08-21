@extends('layouts.app')

@section('content')
{{-- ═════════════════════════════╗
   ║        HERO SECTION        ║
   ╚════════════════════════════╝--}}
<section class="mb-16">
    <div class="rounded-3xl bg-gradient-to-br from-nwbsNavy via-nwbsNavy to-nwbsMid p-12 text-white shadow-xl">
        <h1 class="text-4xl font-bold tracking-tight flex items-center gap-3">
            <i data-lucide="file-text" class="w-8 h-8"></i>
            Your&nbsp;Documents
        </h1>
        <p class="mt-2 text-sm text-white/80">
            Download marketing flyers, contracts, and other resources shared with you.
        </p>
    </div>
</section>



{{-- ═════════════════════════════╗
   ║     DOCUMENTS  GALLERY     ║
   ╚════════════════════════════╝--}}
<section class="max-w-6xl mx-auto">
    @if ($documents->isEmpty())
        <p class="text-center text-gray-500">No documents have been shared with you yet.</p>
    @else
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($documents as $doc)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col">
                    {{-- simple type badge --}}
                    <div class="px-4 py-2 bg-nwbsMid text-white text-xs font-medium tracking-wide">
                        {{ strtoupper(pathinfo($doc->file_path, PATHINFO_EXTENSION)) }}
                    </div>

                    {{-- body --}}
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-lg font-semibold text-nwbsMid mb-1">{{ $doc->title }}</h3>
                        <p class="text-sm text-gray-600 flex-1">{{ $doc->description }}</p>

                        <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank"
                           class="mt-4 inline-flex items-center gap-2 text-nwbsMid hover:underline text-sm font-medium">
                            <i data-lucide="download" class="w-4 h-4"></i> View&nbsp;/&nbsp;Download
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>



@push('scripts')
<script>lucide.createIcons();</script>
@endpush
@endsection
