@include('layouts.dashboard-start', ['title' => 'Messages'])

<div class="max-w-7xl mx-auto space-y-8">

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl overflow-hidden relative">

        <div class="absolute -right-20 -top-20 w-72 h-72 bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

            <div>
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 px-4 py-2 rounded-full text-sm text-indigo-200 mb-5">
                    <span class="w-2 h-2 rounded-full bg-green-400"></span>
                    Secure Project Chat
                </div>

                <h1 class="text-4xl md:text-5xl font-black">
                    Messages
                </h1>

                <p class="text-slate-300 mt-4 max-w-2xl leading-8">
                    Chat with clients and freelancers after work proposals are approved.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 w-full lg:w-auto">

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4 text-center">
                    <h3 class="text-3xl font-black">
                        {{ $conversations->count() }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Conversations
                    </p>
                </div>

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4 text-center">
                    <h3 class="text-3xl font-black text-indigo-400">
                        {{ \App\Models\Message::where('receiver_user_id', auth()->id())->where('is_read', false)->count() }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Unread
                    </p>
                </div>

            </div>

        </div>

    </div>

    <div class="bg-slate-900 border border-white/10 rounded-3xl shadow-xl overflow-hidden">

        <div class="grid grid-cols-1 lg:grid-cols-3 min-h-[720px]">

            <div class="lg:col-span-1 border-r border-white/10 bg-slate-900">

                <div class="p-5 md:p-6 border-b border-white/10">

                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-bold">
                                Inbox
                            </h2>

                            <p class="text-slate-400 mt-1 text-sm">
                                Your project conversations
                            </p>
                        </div>

                        <span class="bg-indigo-600/20 text-indigo-300 px-3 py-2 rounded-xl text-sm font-bold">
                            {{ $conversations->count() }}
                        </span>
                    </div>

                    <div class="mt-5">
                        <input type="text"
                               id="chatSearch"
                               onkeyup="filterChats()"
                               placeholder="Search conversations..."
                               class="w-full bg-slate-950 border border-white/10 rounded-2xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">
                    </div>

                </div>

                <div id="chatList" class="divide-y divide-white/10 max-h-[620px] overflow-y-auto">

                    @forelse($conversations as $conversation)

                        @php
                            $otherUser = auth()->id() === $conversation->client_user_id
                                ? $conversation->freelancer
                                : $conversation->client;

                            $lastMessage = \App\Models\Message::where('conversation_id', $conversation->id)
                                ->latest()
                                ->first();

                            $unreadCount = \App\Models\Message::where('conversation_id', $conversation->id)
                                ->where('receiver_user_id', auth()->id())
                                ->where('is_read', false)
                                ->count();

                            $initial = $otherUser && $otherUser->name
                                ? strtoupper(substr($otherUser->name, 0, 1))
                                : 'U';

                            $statusColor = $otherUser && $otherUser->status === 'active'
                                ? 'bg-green-400'
                                : ($otherUser && $otherUser->status === 'busy' ? 'bg-yellow-400' : 'bg-slate-400');
                        @endphp

                        <a href="/chat/{{ $conversation->id }}"
                           class="chat-item flex items-center gap-4 p-5 hover:bg-white/10 transition group"
                           data-name="{{ strtolower($otherUser->name ?? 'user') }}"
                           data-role="{{ strtolower($otherUser->role ?? 'user') }}">

                            <div class="relative shrink-0">

                                @if($otherUser && $otherUser->profile_image)
                                    <img src="{{ $otherUser->profile_image_url }}"
                                         class="w-14 h-14 rounded-2xl object-cover border border-white/10"
                                         alt="{{ $otherUser->name }}">
                                @else
                                    <div class="w-14 h-14 rounded-2xl bg-indigo-600 flex items-center justify-center text-xl font-bold">
                                        {{ $initial }}
                                    </div>
                                @endif

                                <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-slate-900 {{ $statusColor }}"></span>

                            </div>

                            <div class="flex-1 min-w-0">

                                <div class="flex items-center justify-between gap-3">

                                    <h2 class="font-bold truncate group-hover:text-indigo-300 transition">
                                        {{ $otherUser->name ?? 'User' }}
                                    </h2>

                                    @if($lastMessage)
                                        <span class="text-xs text-slate-500 shrink-0">
                                            {{ $lastMessage->created_at->diffForHumans() }}
                                        </span>
                                    @endif

                                </div>

                                <div class="flex items-center justify-between gap-3 mt-1">

                                    <p class="text-sm {{ $unreadCount > 0 ? 'text-white font-semibold' : 'text-slate-400' }} truncate">
                                        {{ $lastMessage->message ?? 'No messages yet. Tap to start chatting.' }}
                                    </p>

                                    @if($unreadCount > 0)
                                        <span class="bg-red-600 text-white text-xs px-2 py-1 rounded-full shrink-0">
                                            {{ $unreadCount }}
                                        </span>
                                    @endif

                                </div>

                                <div class="flex items-center gap-2 mt-2">

                                    <span class="text-xs text-indigo-400 capitalize">
                                        {{ $otherUser->role ?? 'user' }}
                                    </span>

                                    <span class="text-slate-600">•</span>

                                    <span class="text-xs text-slate-500 capitalize">
                                        {{ $otherUser->status ?? 'offline' }}
                                    </span>

                                </div>

                            </div>

                        </a>

                    @empty

                        <div class="p-10 text-center">

                            <div class="w-20 h-20 rounded-full bg-indigo-600/10 text-indigo-400 flex items-center justify-center text-4xl mx-auto mb-6">
                                💬
                            </div>

                            <h2 class="text-2xl font-bold mb-3">
                                No chats yet
                            </h2>

                            <p class="text-slate-400 leading-7">
                                Once a client accepts a proposal, the chat will appear here.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

            <div class="lg:col-span-2 hidden lg:flex items-center justify-center bg-slate-950 relative overflow-hidden">

                <div class="absolute top-20 right-20 w-80 h-80 bg-indigo-600/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-20 left-20 w-80 h-80 bg-purple-600/10 rounded-full blur-3xl"></div>

                <div class="relative text-center max-w-md px-6">

                    <div class="w-28 h-28 rounded-full bg-indigo-600/20 text-indigo-400 flex items-center justify-center text-5xl mx-auto mb-6">
                        💬
                    </div>

                    <h2 class="text-4xl font-black mb-4">
                        Select a conversation
                    </h2>

                    <p class="text-slate-400 leading-8">
                        Choose a client or freelancer from the left to open the professional project chatbox.
                    </p>

                    <div class="mt-8 grid grid-cols-3 gap-3">
                        <div class="bg-slate-900 border border-white/10 rounded-2xl p-4">
                            <p class="text-2xl font-black">
                                {{ $conversations->count() }}
                            </p>
                            <p class="text-xs text-slate-500 mt-1">
                                Chats
                            </p>
                        </div>

                        <div class="bg-slate-900 border border-white/10 rounded-2xl p-4">
                            <p class="text-2xl font-black text-indigo-400">
                                🔒
                            </p>
                            <p class="text-xs text-slate-500 mt-1">
                                Secure
                            </p>
                        </div>

                        <div class="bg-slate-900 border border-white/10 rounded-2xl p-4">
                            <p class="text-2xl font-black text-green-400">
                                ✓
                            </p>
                            <p class="text-xs text-slate-500 mt-1">
                                Hired
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    function filterChats() {
        const input = document.getElementById('chatSearch');
        const filter = input.value.toLowerCase();
        const items = document.querySelectorAll('.chat-item');

        items.forEach(function (item) {
            const name = item.getAttribute('data-name') || '';
            const role = item.getAttribute('data-role') || '';

            if (name.includes(filter) || role.includes(filter)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>

@include('layouts.dashboard-end')