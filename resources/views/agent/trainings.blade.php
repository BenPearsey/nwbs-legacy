@extends('layouts.app')

@section('content')
{{-- ═════════════════════════════╗
   ║        HERO  SECTION       ║
   ╚════════════════════════════╝--}}
<section class="mb-16">
    <div class="rounded-3xl bg-gradient-to-br from-nwbsNavy via-nwbsNavy to-nwbsMid p-12 text-white shadow-xl">
        <h1 class="text-4xl font-bold tracking-tight flex items-center gap-3">
            <i data-lucide="graduation-cap" class="w-8 h-8"></i>
            Training&nbsp;Materials
        </h1>
        <p class="mt-2 text-sm text-white/80">
            Sharpen your skills with the latest videos, guides and PDFs.
        </p>
    </div>
</section>



{{-- ═════════════════════════════╗
   ║    MATERIALS  BY  TOPIC    ║
   ╚════════════════════════════╝--}}
@foreach ($categories as $cat)
    <section class="mb-14 max-w-7xl mx-auto">
        <h2 class="text-2xl font-semibold mb-6 flex items-center gap-2">
            <i data-lucide="folder" class="w-5 h-5 text-nwbsMid"></i> {{ $cat->title }}
        </h2>

        @if ($cat->trainings->isEmpty())
            <p class="text-sm text-gray-500">No materials yet in this category.</p>
        @else
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($cat->trainings as $t)
                    @php $ext = strtolower(pathinfo($t->file_path, PATHINFO_EXTENSION)); @endphp

                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col">
                        {{-- preview --}}
                        <div class="h-44 w-full bg-gray-100 flex items-center justify-center relative">
                            {{-- Video (YouTube) --}}
                            @if ($t->media_type === 'video')
                                @php
                                    preg_match('/[\\?\\&]v=([^\\?\\&]+)/', $t->video_url, $matches);
                                    $vId = $matches[1] ?? null;
                                @endphp
                                @if ($vId)
                                    <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.trainings.video', $t->id) }}" class="absolute inset-0">
                                        <img src="https://img.youtube.com/vi/{{ $vId }}/0.jpg"
                                             alt="{{ $t->title }}" class="object-cover w-full h-full">
                                        <span class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                            <i data-lucide="play-circle" class="w-12 h-12 text-white"></i>
                                        </span>
                                    </a>
                                @else
                                    <span class="text-gray-400">No Preview</span>
                                @endif

                            {{-- Image file --}}
                            @elseif (in_array($ext, ['jpg','jpeg','png','gif']))
                                <img src="{{ asset('storage/'.$t->file_path) }}" class="object-cover w-full h-full">

                            {{-- PDF preview (first page) --}}
                            @elseif ($ext === 'pdf')
                                <canvas id="pdf-{{ $t->id }}" class="w-full h-full !max-h-44"></canvas>
                                @pushOnce('pdf-js')
                                    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
                                @endPushOnce
                                @push('scripts')
                                    <script>
                                        (function(id,url){
                                            if(typeof pdfjsLib==="undefined"){return setTimeout(()=>arguments.callee(id,url),200);}
                                            pdfjsLib.GlobalWorkerOptions.workerSrc =
                                                'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';
                                            pdfjsLib.getDocument(url).promise.then(pdf=>pdf.getPage(1))
                                            .then(page=>{
                                                const canvas=document.getElementById(id),
                                                      ctx=canvas.getContext('2d'),
                                                      vp=page.getViewport({scale:1});
                                                const ratio=canvas.parentElement.clientWidth/vp.width;
                                                canvas.height=vp.height*ratio; canvas.width=vp.width*ratio;
                                                page.render({canvasContext:ctx,viewport:page.getViewport({scale:ratio})});
                                            });
                                        })('pdf-{{ $t->id }}', "{{ asset('storage/'.$t->file_path) }}");
                                    </script>
                                @endpush

                            {{-- other --}}
                            @else
                                <span class="text-gray-400">No Preview</span>
                            @endif
                        </div>

                        {{-- details --}}
                        <div class="p-6 flex flex-col flex-1">
                            <h3 class="text-lg font-semibold text-nwbsMid">{{ $t->title }}</h3>
                            <p class="text-sm text-gray-600 flex-1 mt-1">{{ $t->description }}</p>

                            @if ($t->media_type === 'video')
                                <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.trainings.video', $t->id) }}"
                                   class="mt-4 inline-flex items-center gap-2 text-nwbsMid hover:underline text-sm font-medium">
                                    <i data-lucide="play" class="w-4 h-4"></i> Watch Video
                                </a>
                            @else
                                <a href="{{ asset('storage/'.$t->file_path) }}" target="_blank"
                                   class="mt-4 inline-flex items-center gap-2 text-nwbsMid hover:underline text-sm font-medium">
                                    <i data-lucide="download" class="w-4 h-4"></i> View&nbsp;/&nbsp;Download
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endforeach



@push('scripts')
<script>lucide.createIcons();</script>
@endpush
@endsection
