@extends('layouts.app')

@section('content')
<section class="mb-8">
    <h1 class="text-2xl font-semibold text-nwbsMid">Admin Messaging</h1>
</section>

<div class="grid md:grid-cols-3 gap-6">
    {{-- Sidebar: User List --}}
    <div class="bg-white rounded-xl shadow p-4">
        <h2 class="text-lg font-semibold mb-4">Users</h2>
        <ul class="space-y-2">
            @foreach ($users as $user)
                <li>
                    <a href="{{ route('admin.messages.view', $user->id) }}"
                       class="block p-2 rounded
                              {{ $activeUser->id === $user->id
                                   ? 'bg-nwbsMid text-white'
                                   : 'hover:bg-nwbsMid/10' }}">
                        {{ $user->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Message View --}}
    <div class="md:col-span-2 bg-white rounded-xl shadow flex flex-col">
        <div class="p-4 border-b font-semibold">
            Conversation with {{ $activeUser->name }}
        </div>

        <div class="flex-1 overflow-y-auto max-h-[400px] p-4 space-y-4">
            @forelse ($messages as $msg)
                <div class="max-w-md {{ $msg->sender_id === auth()->id() ? 'ml-auto text-right' : '' }}">
                    <div class="p-3 rounded-lg shadow
                                {{ $msg->sender_id === auth()->id()
                                   ? 'bg-nwbsMid text-white'
                                   : 'bg-gray-100' }}">
                        {{ $msg->content }}
                    </div>
                    <div class="text-xs text-gray-400 mt-1">
                        {{ $msg->created_at->diffForHumans() }}
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No messages yet.</p>
            @endforelse
        </div>

        <form action="{{ route('admin.messages.send') }}" method="POST" class="border-t p-4">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $activeUser->id }}">
            <textarea name="content" rows="2" required
                      placeholder="Type your message..."
                      class="form-input w-full mb-3"></textarea>
            <button class="bg-nwbsMid text-white px-4 py-2 rounded hover:bg-nwbsNavy">
                Send
            </button>
        </form>
    </div>
</div>
@endsection
