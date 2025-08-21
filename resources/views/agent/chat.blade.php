@extends('layouts.app')

@section('content')
<div class="dashboard-container flex min-h-screen">
    <!-- Sidebar -->
    <div class="sidebar w-1/4 bg-gray-900 text-white p-6">
        <h2 class="text-2xl font-bold mb-6">Agent Dashboard</h2>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.dashboard') }}" class="block py-2 px-4 rounded hover:bg-gray-700">
            Dashboard
        </a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.manageClients') }}" class="block py-2 px-4 rounded hover:bg-gray-700">
            Manage Clients
        </a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.commissions') }}" class="block py-2 px-4 rounded hover:bg-gray-700">
            Commissions
        </a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.downline') }}" class="block py-2 px-4 rounded hover:bg-gray-700">
            Downline
        </a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.documents') }}" class="block py-2 px-4 rounded hover:bg-gray-700">
            Documents
        </a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.trainings') }}" class="block py-2 px-4 rounded hover:bg-gray-700">
            Training
        </a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.support') }}" class="block py-2 px-4 rounded hover:bg-gray-700">
            Support
        </a>
        <a href="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.chat') }}" class="block py-2 px-4 rounded hover:bg-gray-700 bg-gray-700">
            Chat
        </a>
    </div>

    <!-- Main Content -->
    <div class="main-content w-3/4 p-6">
        <div class="dashboard-card bg-gray-800 text-white p-6 rounded-lg shadow-lg">
            <h1 class="text-3xl font-bold mb-4">Agent Chat</h1>
            <div class="chat-header border-b border-gray-700 pb-2 mb-4">
                <h2 class="text-2xl font-semibold">Conversation with Admin</h2>
                <p class="text-sm text-gray-400">Messages you send go to GoHighLevel (admin sees them there), and inbound messages from the admin appear below.</p>
            </div>

            <!-- Chat Messages Container -->
            <div id="chat-messages" class="chat-messages bg-gray-700 p-4 rounded-lg h-80 overflow-y-auto space-y-4">
                <!-- Conversation bubbles will appear here -->
            </div>

            <!-- Chat Input -->
            <div class="chat-input mt-4 flex">
                <input type="text" id="chat-message"
                       class="flex-grow p-3 rounded border border-gray-600 bg-gray-800 text-white"
                       placeholder="Type your message...">
                <button id="send-button" class="ml-2 bg-blue-500 hover:bg-blue-600 text-white py-3 px-6 rounded">
                    Send
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Retrieve the agent's ID (this must be set on your User model, e.g. user->agent_id)
    const agentId = "{{ Auth::user()->agent_id ?? 'UNKNOWN_AGENT' }}";

    // For demonstration, you can pass a valid GHL conversation ID from your controller
    // If not provided, we'll use a placeholder that might not fetch messages.
    const conversationId = "{{ $conversationId ?? 'YOUR_VALID_CONVERSATION_ID' }}";

    /**
     * Fetch the conversation details (including messages) from your GhlConversationController.
     * Example: GET /ghl/conversation?conversation_id=...
     */
    async function fetchConversation() {
        const url = `/ghl/conversation?conversation_id=${encodeURIComponent(conversationId)}`;
        const response = await fetch(url, { method: 'GET' });
        return await response.json(); // { location_id, conversation_id, conversation_details: {...} }
    }

    /**
     * Send a message via your GhlConversationController's sendMessage method.
     * Example: POST /ghl/conversation/send
     */
    async function sendMessage(message) {
        const url = '/ghl/conversation/send';
        const payload = {
            conversation_id: conversationId,
            message: message,
            agent_id: agentId, // if you want GHL to know which agent sent it
        };
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify(payload)
        });
        return await response.json();
    }

    /**
     * Render messages as conversation bubbles.
     * GHL's conversation details might include something like { data: [ { body, direction, ... }, ... ] }
     * Adjust the parsing based on how GHL returns messages.
     */
    function renderMessages(conversationDetails) {
        // The GHL "conversation_details" might return data under different keys.
        // If it's under 'messages' or 'data', adjust accordingly.
        const chatContainer = document.getElementById('chat-messages');
        chatContainer.innerHTML = '';

        // Example assumption: conversation_details.data is an array of message objects.
        let messages = [];
        if (conversationDetails.conversation_details && conversationDetails.conversation_details.data) {
            messages = conversationDetails.conversation_details.data;
        }

        messages.forEach(msg => {
            const bubble = document.createElement('div');

            // If GHL marks messages as direction=OUTBOUND for agent messages, and direction=INBOUND for admin
            if (msg.direction === 'OUTBOUND') {
                bubble.className = 'bg-blue-600 text-white p-3 rounded-lg max-w-md ml-auto';
            } else {
                bubble.className = 'bg-gray-600 text-white p-3 rounded-lg max-w-md mr-auto';
            }

            // Display the message body. If GHL provides a timestamp or sender name, show them too.
            bubble.innerHTML = `<strong>${msg.senderName ?? 'Admin'}</strong><br>${msg.body ?? ''}<br><small>${msg.createdAt ?? ''}</small>`;
            chatContainer.appendChild(bubble);
        });

        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    /**
     * Periodically load the conversation details.
     */
    async function loadMessages() {
        try {
            const conversation = await fetchConversation();
            renderMessages(conversation);
        } catch (error) {
            console.error('Error loading conversation:', error);
        }
    }

    // Send button event listener
    document.getElementById('send-button').addEventListener('click', async () => {
        const msgInput = document.getElementById('chat-message');
        const message = msgInput.value.trim();
        if (message) {
            await sendMessage(message);
            msgInput.value = '';
            loadMessages();
        }
    });

    // Poll for messages every 5 seconds
    setInterval(loadMessages, 5000);
    loadMessages();
</script>
@endsection
