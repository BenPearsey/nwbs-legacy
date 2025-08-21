@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Agent Dashboard</h2>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.dashboard') }}" class="active">Dashboard</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.manageClients') }}">Manage Clients</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.commissions') }}">Commissions</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.downline') }}">Downline</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.documents') }}">Documents</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.trainings') }}">Training</a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.support') }}">Support</a>
    </div>

<div class="main-content">
      <h2 class="mb-4">Messaging</h2>

    <!-- Messages Panel -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Conversation
        </div>
        <div class="card-body" id="messages-container" style="height: 500px; overflow-y: auto; background-color: black; padding: 10px;">

            @foreach ($messages as $message)
                <!-- User's Message -->
                @if($message->sender_id === auth()->id())
                    <div class="d-flex justify-content-end mb-3">
                        <div class="p-3 bg-primary text-white rounded-3 shadow-sm" style="max-width: 75%; word-wrap: break-word;">
                            {{ $message->content }}
                            @if ($message->attachment)
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $message->attachment) }}" class="text-white" download>📎 Download Attachment</a>
                                </div>
                            @endif
                            <div class="text-end text-light mt-1" style="font-size: 0.8rem;">{{ $message->created_at->format('M d, h:i A') }}</div>
                        </div>
                    </div>
                @else
                <!-- Admin's Message -->
                    <div class="d-flex justify-content-start mb-3">
                        <div class="p-3 bg-secondary text-dark rounded-3 shadow-sm" style="max-width: 75%; word-wrap: break-word;">
                            {{ $message->content }}
                            @if ($message->attachment)
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $message->attachment) }}" class="text-dark" download>📎 Download Attachment</a>
                                </div>
                            @endif
                            <div class="text-start text-muted mt-1" style="font-size: 0.8rem;">{{ $message->created_at->format('M d, h:i A') }}</div>
                        </div>
                    </div>
                @endif
            @endforeach

        </div>
    </div>

    <!-- Message Input -->
    <div class="mt-3">
        <form action="/messages/send" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="d-flex align-items-center">
                <!-- Textarea -->
                <textarea name="content" class="form-control me-2" placeholder="Type your message..." style="height: 80px; flex: 1;" required></textarea>
                
                <!-- Add Attachment -->
                <label class="btn btn-outline-secondary me-2 d-flex align-items-center justify-content-center" for="attachment" style="height: 40px; width: 40px; border-radius: 50%;">
                    <i class="bi bi-paperclip"></i>
                </label>
                <input type="file" name="attachment" id="attachment" class="d-none">

                <!-- Send Button -->
                <button type="submit" class="btn btn-primary px-4">Send</button>
            </div>
        </form>
    </div>
</div>

<!-- Auto-Refresh Messages -->
<script>
    setInterval(function() {
        fetch('/messages').then(response => response.text()).then(html => {
            document.getElementById('messages-container').innerHTML = new DOMParser().parseFromString(html, 'text/html').getElementById('messages-container').innerHTML;
        });
    }, 5000); // Refresh every 5 seconds
</script>
@endsection