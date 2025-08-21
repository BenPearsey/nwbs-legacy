@extends('layouts.app')

@section('content')
{{-- ═══════════════════  HERO  ═══════════════════ --}}
<section class="mb-14">
    {{-- identical gradient + spacing as dashboard --}}
    <div
        class="rounded-3xl bg-gradient-to-br from-nwbsNavy via-nwbsNavy to-nwbsBlue
               bg-[length:200%_200%] bg-left-top
               p-12 text-white shadow-xl">

        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
            Marketing&nbsp;Materials
        </h1>
        <p class="mt-2 text-sm sm:text-base text-white/80 max-w-xl">
            Browse professionally-designed assets to help you promote
            No Worry&nbsp;Business&nbsp;Solutions.
        </p>
    </div>
</section>


{{-- ═══════════════════  MATERIALS GRID  ═══════════════════ --}}
<section class="space-y-12">
    @if ($materials->isEmpty())
        <p class="text-center text-gray-500">No marketing materials available.</p>
    @else
        <div class="grid gap-10 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($materials as $m)
                @php
                    $ext      = strtolower(pathinfo($m->file_path, PATHINFO_EXTENSION));
                    $isImage  = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                    $isPdf    = $ext === 'pdf';
                @endphp

                <article class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col">
                    {{-- preview --}}
                    <div class="h-44 w-full flex items-center justify-center
                                {{ $isImage ? '' : 'bg-gray-100' }}">
                        @if ($isImage)
                            <img src="{{ asset('storage/'.$m->file_path) }}"
                                 alt="{{ $m->title }}" class="object-cover w-full h-full">
                        @elseif ($isPdf)
                            <i data-lucide="file-text" class="w-12 h-12 text-gray-400"></i>
                        @else
                            <i data-lucide="file" class="w-12 h-12 text-gray-400"></i>
                        @endif
                    </div>

                    {{-- details --}}
                    <div class="p-6 flex flex-col flex-1 text-sm">
                        <h3 class="text-lg font-semibold text-nwbsMid">{{ $m->title }}</h3>
                        <p class="mt-1 flex-1">{{ $m->description }}</p>

                        <a href="{{ asset('storage/'.$m->file_path) }}" target="_blank"
                           class="mt-4 inline-flex items-center gap-2
                                  text-nwbsMid hover:underline font-medium">
                            <i data-lucide="download" class="w-4 h-4"></i> View / Download
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
@endsection
