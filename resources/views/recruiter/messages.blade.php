@extends('layouts.app')

@section('content')
<section class="mb-8">
    <h1 class="text-2xl font-semibold text-nwbsMid">Team Messages</h1>
</section>

<div class="grid md:grid-cols-3 gap-6">
    {{-- ───────── Sidebar – Down-line Agents ───────── --}}
    <div class="bg-white rounded-xl shadow p-4">
        <h2 class="text-lg font-semibold mb-4">Your Agents</h2>

        @if ($users->isEmpty())
            <p class="text-gray-500">You don’t have any agents yet.</p>
        @else
            <ul class="space-y-2">
                @foreach ($users as $u)
                    <li>
                        <a href="{{ route('recruiter.messages.view', $u->id) }}"
                           class="block p-2 rounded
                                  {{ $activeUser && $u->id === $activeUser->id
                                         ? 'bg-nwbsMid text-white'
                                         : 'hover:bg-nwbsMid/10' }}">
                            {{ $u->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- ───────── Main Chat Window ───────── --}}
    <div class="md:col-span-2 bg-white rounded-xl shadow flex flex-col">
        <div class="p-4 border-b font-semibold">
            @php
                $headerUser = $activeUser ?: ($messages->first()?->sender);
            @endphp
            @if ($headerUser)
                Conversation with {{ $headerUser->name }}
            @else
                No conversation selected
            @endif
        </div>

        {{-- Messages list --}}
        <div class="flex-1 overflow-y-auto max-h-[450px] p-4 space-y-4">
            @forelse ($messages as $msg)
                <div class="max-w-md {{ $msg->sender_id === auth()->id() ? 'ml-auto text-right' : '' }}">
                    <div class="p-3 rounded-lg shadow
                                {{ $msg->sender_id === auth()->id()
                                     ? 'bg-nwbsMid text-white'
                                     : 'bg-gray-100' }}">
                        {{-- badges --}}
                        @if (optional($msg->sender)->role === 'admin')
                            <span class="text-xs font-bold text-red-600 mr-1">ADMIN:</span>
                        @elseif ($activeUser && $msg->sender_id !== $activeUser->id)
                            <span class="text-xs font-bold text-gray-600 mr-1">{{ $msg->sender->first_name }}:</span>
                        @endif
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

        {{-- Send box (only if an agent is selected) --}}
        @if ($activeUser)
            <form action="{{ route('recruiter.messages.send') }}" method="POST" class="border-t p-4">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $activeUser->id }}">
                <textarea name="content" rows="2" required
                          placeholder="Type your message..."
                          class="form-input w-full mb-3"></textarea>
                <button class="bg-nwbsMid text-white px-4 py-2 rounded hover:bg-nwbsNavy">
                    Send
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
