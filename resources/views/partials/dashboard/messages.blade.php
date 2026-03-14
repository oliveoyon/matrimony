@extends('layouts.dashboard')

@section('dashboard-content')
<div class="dashboard-section">
    <h3>Messages
        @if(($unreadMessagesCount ?? 0) > 0)
            <span style="background:#dc2626;color:#fff;border-radius:999px;padding:2px 8px;font-size:12px;vertical-align:middle;">
                {{ $unreadMessagesCount }}
            </span>
        @endif
    </h3>
    @if(isset($remainingMessageQuota))
        <p style="margin-top:4px;margin-bottom:10px;color:#475569;font-size:13px;">
            Message quota:
            @if(is_null($remainingMessageQuota))
                <strong>Unlimited</strong>
            @else
                <strong>{{ $remainingMessageQuota }} remaining</strong>
            @endif
        </p>
    @endif
    @if($errors->any())
        <div class="alert-message-lock" style="background:#fee2e2;color:#991b1b;">
            {{ $errors->first() }}
        </div>
    @endif
    @if(!$canMessage)
        <div class="alert-message-lock">
            Your current subscription does not allow messaging.
            <a href="{{ route('subscribe') }}">Upgrade plan</a>
        </div>
    @endif

    <div class="chat-layout">
        <div class="chat-list">
            <form method="GET" action="{{ route('dashboard.messages') }}" style="margin-bottom:10px;">
                @if($activeConversation)
                    <input type="hidden" name="conversation" value="{{ $activeConversation->id }}">
                @endif
                <input
                    type="text"
                    name="q"
                    value="{{ $conversationSearch ?? '' }}"
                    placeholder="Search conversation..."
                    style="width:100%;border:1px solid #ddd;border-radius:8px;padding:8px;"
                >
            </form>
            @forelse($conversations as $conversation)
                @php
                    $partner = $conversation->users->firstWhere('id', '!=', auth()->id());
                    $latest = $conversation->latestMessage;
                @endphp
                <a class="chat-item {{ $activeConversation && $activeConversation->id === $conversation->id ? 'active' : '' }}"
                   href="{{ route('dashboard.messages', ['conversation' => $conversation->id, 'q' => $conversationSearch]) }}">
                    <div class="chat-name">
                        {{ $partner->name ?? 'Member' }}
                        @if(($conversation->unread_count ?? 0) > 0)
                            <span class="chat-unread">{{ $conversation->unread_count }}</span>
                        @endif
                    </div>
                    <div class="chat-preview">{{ $latest?->body ? \Illuminate\Support\Str::limit($latest->body, 45) : 'No messages yet' }}</div>
                </a>
            @empty
                <p>No conversations yet.</p>
            @endforelse
        </div>

        <div class="chat-panel">
            @if($activeConversation)
                <div class="chat-messages" id="chatMessages"
                     data-conversation-id="{{ $activeConversation->id }}"
                     data-poll-url="{{ route('dashboard.messages.poll', $activeConversation) }}"
                     data-partner-last-read-at="{{ !empty($partnerLastReadAt) ? \Carbon\Carbon::parse($partnerLastReadAt)->toISOString() : '' }}">
                    @forelse($activeMessages as $msg)
                        <div class="chat-bubble {{ $msg->sender_id === auth()->id() ? 'me' : 'them' }}"
                             data-msg-id="{{ $msg->id }}"
                             data-created-at="{{ $msg->created_at->toISOString() }}">
                            <div>{{ $msg->body }}</div>
                            <small class="msg-meta">
                                {{ $msg->created_at->format('d M h:i A') }}
                                @if($msg->sender_id === auth()->id())
                                    |
                                    @if(!empty($partnerLastReadAt) && $msg->created_at->lte(\Carbon\Carbon::parse($partnerLastReadAt)))
                                        Seen
                                    @else
                                        Sent
                                    @endif
                                @endif
                            </small>
                        </div>
                    @empty
                        <p>No messages yet.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('dashboard.messages.send', $activeConversation) }}" class="chat-form">
                    @csrf
                    <textarea name="body" rows="3" placeholder="Write a message..." {{ $canMessage ? '' : 'disabled' }}></textarea>
                    <button type="submit" class="btn" {{ $canMessage ? '' : 'disabled' }}>Send</button>
                </form>
            @else
                <p>Select a conversation to start chatting.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
.alert-message-lock {
    padding: 10px 12px;
    background: #fff3cd;
    color: #856404;
    border-radius: 8px;
    margin-bottom: 16px;
}
.chat-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 16px;
}
.chat-list {
    background: #fff;
    border-radius: 10px;
    padding: 10px;
    max-height: 560px;
    overflow-y: auto;
}
.chat-item {
    display: block;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #eee;
    margin-bottom: 8px;
    text-decoration: none;
    color: #222;
}
.chat-item.active {
    border-color: #16a34a;
    background: #f0fdf4;
}
.chat-name {
    font-weight: 600;
}
.chat-preview {
    font-size: 12px;
    color: #666;
    margin-top: 4px;
}
.chat-unread {
    background: #dc2626;
    color: #fff;
    border-radius: 999px;
    padding: 1px 7px;
    font-size: 11px;
    margin-left: 6px;
}
.chat-panel {
    background: #fff;
    border-radius: 10px;
    padding: 12px;
}
.chat-messages {
    min-height: 380px;
    max-height: 460px;
    overflow-y: auto;
    padding-right: 6px;
}
.chat-bubble {
    max-width: 70%;
    padding: 10px;
    margin-bottom: 8px;
    border-radius: 10px;
    background: #f1f5f9;
}
.chat-bubble.me {
    margin-left: auto;
    background: #dcfce7;
}
.chat-bubble small {
    display: block;
    margin-top: 6px;
    color: #555;
    font-size: 11px;
}
.chat-form {
    margin-top: 12px;
}
.chat-form textarea {
    width: 100%;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 10px;
    margin-bottom: 8px;
    resize: vertical;
}
@media (max-width: 992px) {
    .chat-layout {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chatBox = document.getElementById('chatMessages');
    if (!chatBox) return;

    const pollUrl = chatBox.dataset.pollUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function scrollToBottom() {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function lastMessageId() {
        const last = chatBox.querySelector('.chat-bubble:last-child');
        return last ? Number(last.dataset.msgId || 0) : 0;
    }

    function escapeHtml(s) {
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function updateSeenStates(partnerLastReadIso) {
        if (!partnerLastReadIso) return;
        const partnerLastRead = new Date(partnerLastReadIso);
        chatBox.querySelectorAll('.chat-bubble.me').forEach(function (el) {
            const createdAt = new Date(el.dataset.createdAt);
            const meta = el.querySelector('.msg-meta');
            if (!meta) return;
            const base = meta.textContent.split('|')[0].trim();
            const status = createdAt <= partnerLastRead ? 'Seen' : 'Sent';
            meta.textContent = `${base} | ${status}`;
        });
    }

    function appendMessage(msg) {
        const wrapper = document.createElement('div');
        wrapper.className = `chat-bubble ${msg.is_me ? 'me' : 'them'}`;
        wrapper.dataset.msgId = msg.id;
        wrapper.dataset.createdAt = msg.created_at_iso;
        const statusPart = msg.is_me ? ' | Sent' : '';
        wrapper.innerHTML = `
            <div>${escapeHtml(msg.body)}</div>
            <small class="msg-meta">${msg.created_at_human}${statusPart}</small>
        `;
        chatBox.appendChild(wrapper);
    }

    async function pollMessages() {
        try {
            const since = lastMessageId();
            const url = `${pollUrl}?since_id=${since}`;
            const res = await fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (Array.isArray(data.messages) && data.messages.length > 0) {
                data.messages.forEach(appendMessage);
                scrollToBottom();
            }
            updateSeenStates(data.partner_last_read_at || '');
        } catch (e) {
            // Silent polling failure; next tick will retry.
        }
    }

    scrollToBottom();
    updateSeenStates(chatBox.dataset.partnerLastReadAt || '');
    setInterval(pollMessages, 8000);
});
</script>
@endpush
