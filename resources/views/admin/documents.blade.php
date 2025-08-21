@extends('layouts.app')

@section('content')
{{-- ───────── Header ───────── --}}
<section class="mb-12">
    <div class="rounded-xl bg-gradient-to-r from-nwbsNavy to-nwbsMid p-8 text-white shadow">
        <h1 class="text-3xl font-semibold">Manage Documents</h1>
    </div>
</section>

{{-- ───────── Upload card ───────── --}}
<section class="bg-white rounded-xl shadow p-8 mb-14 max-w-4xl mx-auto">
    <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.uploadDocuments') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <div>
            <label for="agent_id" class="form-label">Select Agent</label>
            <select id="agent_id" name="agent_id" required class="form-input">
                @foreach(\App\Models\User::where('role','agent')->get() as $agent)
                    <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="title" class="form-label">Title</label>
            <input id="title" name="title" required class="form-input">
        </div>

        <div>
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="3" class="form-input"></textarea>
        </div>

        <div>
            <label for="file" class="form-label">Upload File</label>
            <input id="file" type="file" name="file" required class="form-input">
        </div>

        <button type="submit"
                class="w-full py-3 rounded-lg bg-nwbsMid hover:bg-nwbsNavy text-white font-semibold shadow">
            Upload Document
        </button>
    </form>
</section>

{{-- ───────── Documents table ───────── --}}
<section class="mb-24">
    <h2 class="text-2xl font-semibold mb-6">Uploaded Documents</h2>

    @if($documents->isEmpty())
        <p class="text-center text-gray-500">No documents uploaded yet.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Title</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Agent</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Description</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($documents as $document)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $document->title }}</td>
                            <td class="px-4 py-3">{{ $document->agent->name }}</td>
                            <td class="px-4 py-3">{{ $document->description }}</td>
                            <td class="px-4 py-3 flex gap-4">
                                <a href="{{ asset('storage/'.$document->file_path) }}" target="_blank"
                                   class="text-nwbsMid hover:underline">View/Download</a>

                                <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('admin.deleteDocument', $document->id) }}" method="POST"
                                      onsubmit="return confirm('Delete this document?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

{{-- shared styles --}}
@push('scripts')
<style>
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1; }
    .form-input { @apply w-full rounded-md border-gray-300 focus:ring-nwbsMid focus:border-nwbsMid; }
</style>
@endpush
@endsection
