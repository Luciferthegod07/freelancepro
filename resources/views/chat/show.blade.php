@include('layouts.dashboard-start', ['title' => 'Chat'])

@php
    $otherUser = auth()->id() === $conversation->client_user_id
        ? $conversation->freelancer
        : $conversation->client;

    $initial = $otherUser && $otherUser->name
        ? strtoupper(substr($otherUser->name, 0, 1))
        : 'U';

    $statusColor = $otherUser && $otherUser->status === 'active'
        ? 'bg-green-400'
        : ($otherUser && $otherUser->status === 'busy' ? 'bg-yellow-400' : 'bg-slate-400');

    $project = \App\Models\Project::where('client_id', $conversation->client_user_id)
        ->where('user_id', $conversation->freelancer_user_id)
        ->latest()
        ->first();
@endphp

<div class="max-w-6xl mx-auto">

    <div class="bg-slate-900 border border-white/10 rounded-3xl shadow-xl overflow-hidden">

        <div class="p-4 md:p-5 border-b border-white/10 bg-slate-900 flex items-center justify-between gap-4">

            <div class="flex items-center gap-4 min-w-0">

                <a href="/chat"
                   class="bg-slate-800 hover:bg-slate-700 px-3 py-2 rounded-xl font-semibold shrink-0">
                    ←
                </a>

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

                <div class="min-w-0">

                    <h1 class="text-xl md:text-2xl font-bold truncate">
                        {{ $otherUser->name ?? 'User' }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-2 mt-1">

                        <span class="text-indigo-400 capitalize text-sm">
                            {{ $otherUser->role ?? 'user' }}
                        </span>

                        <span class="text-slate-600">•</span>

                        <span class="text-slate-400 capitalize text-sm">
                            {{ $otherUser->status ?? 'offline' }}
                        </span>

                        @if($project)
                            <span class="hidden sm:inline text-slate-600">•</span>

                            <span class="hidden sm:inline text-slate-400 text-sm truncate max-w-xs">
                                {{ $project->title }}
                            </span>
                        @endif

                    </div>

                </div>

            </div>

            <div class="hidden md:flex items-center gap-3">

                @if($project)
                    <a href="/projects/{{ $project->id }}/milestones"
                       class="bg-purple-600 hover:bg-purple-700 px-4 py-3 rounded-xl font-semibold text-sm">
                        Milestones
                    </a>
                @endif

                @if(auth()->id() === $conversation->client_user_id)
                    <a href="/client/freelancers/{{ $conversation->freelancer_user_id }}"
                       class="bg-slate-800 hover:bg-slate-700 px-4 py-3 rounded-xl font-semibold text-sm">
                        View Profile
                    </a>
                @endif

            </div>

        </div>

        @if($project)
            <div class="px-4 md:px-6 py-4 bg-slate-950 border-b border-white/10">

                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">

                    <div class="bg-slate-900 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs">
                            Project
                        </p>

                        <p class="font-bold mt-1 truncate">
                            {{ $project->title }}
                        </p>
                    </div>

                    <div class="bg-slate-900 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs">
                            Budget
                        </p>

                        <p class="font-bold mt-1">
                            ₹{{ number_format($project->budget ?? 0, 2) }}
                        </p>
                    </div>

                    <div class="bg-slate-900 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs">
                            Status
                        </p>

                        <p class="font-bold mt-1 capitalize text-indigo-400">
                            {{ $project->status }}
                        </p>
                    </div>

                    <div class="bg-slate-900 border border-white/10 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs">
                            Deadline
                        </p>

                        <p class="font-bold mt-1">
                            {{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('d M Y') : 'No deadline' }}
                        </p>
                    </div>

                </div>

            </div>
        @endif

        <div id="chatBox"
             class="h-[60vh] md:h-[580px] overflow-y-auto p-4 md:p-6 space-y-5 bg-slate-950">

            @forelse($messages as $message)

                @php
                    $isMine = $message->sender_user_id === auth()->id();
                @endphp

                <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">

                    <div class="max-w-[85%] md:max-w-[72%]">

                        <div class="flex items-end gap-3 {{ $isMine ? 'flex-row-reverse' : '' }}">

                            @if(!$isMine)
                                <div class="shrink-0">
                                    @if($otherUser && $otherUser->profile_image)
                                        <img src="{{ $otherUser->profile_image_url }}"
                                             class="w-9 h-9 rounded-xl object-cover border border-white/10"
                                             alt="{{ $otherUser->name }}">
                                    @else
                                        <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-sm font-bold">
                                            {{ $initial }}
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div>

                                <div class="px-5 py-4 rounded-3xl shadow-lg
                                    {{ $isMine
                                        ? 'bg-indigo-600 text-white rounded-br-md'
                                        : 'bg-slate-800 text-slate-100 rounded-bl-md border border-white/10' }}">

                                    @if($message->message)
                                        <p class="leading-7 whitespace-pre-wrap break-words">
                                            {{ $message->message }}
                                        </p>
                                    @endif

                                    @if($message->attachment)

                                        <div class="{{ $message->message ? 'mt-4' : '' }}">

                                            @if($message->is_image)

                                                <a href="{{ $message->attachment_url }}"
                                                   target="_blank">

                                                    <img src="{{ $message->attachment_url }}"
                                                         class="rounded-2xl max-h-80 w-auto border border-white/10 hover:opacity-90 transition">

                                                </a>

                                            @elseif($message->is_video)

                                                <video controls class="rounded-2xl max-h-80 w-full border border-white/10 bg-black">
                                                    <source src="{{ $message->attachment_url }}">
                                                </video>

                                            @elseif($message->is_pdf)

                                                <div class="bg-black/20 rounded-2xl p-5 border border-white/10">

                                                    <div class="flex items-center justify-between gap-4">

                                                        <div class="flex items-center gap-4">

                                                            <div class="text-4xl">
                                                                📄
                                                            </div>

                                                            <div>

                                                                <h4 class="font-bold">
                                                                    {{ $message->attachment_name }}
                                                                </h4>

                                                                <p class="text-sm opacity-70">
                                                                    PDF Document
                                                                </p>

                                                            </div>

                                                        </div>

                                                        <a href="{{ $message->attachment_url }}"
                                                           target="_blank"
                                                           class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-xl text-sm font-semibold">
                                                            Open
                                                        </a>

                                                    </div>

                                                </div>

                                            @else

                                                <div class="bg-black/20 rounded-2xl p-5 border border-white/10">

                                                    <div class="flex items-center justify-between gap-4">

                                                        <div class="flex items-center gap-4">

                                                            <div class="text-4xl">
                                                                📁
                                                            </div>

                                                            <div>

                                                                <h4 class="font-bold break-all">
                                                                    {{ $message->attachment_name }}
                                                                </h4>

                                                                <p class="text-sm opacity-70 uppercase">
                                                                    {{ $message->attachment_type }}
                                                                </p>

                                                            </div>

                                                        </div>

                                                        <a href="{{ $message->attachment_url }}"
                                                           download
                                                           class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-xl text-sm font-semibold">
                                                            Download
                                                        </a>

                                                    </div>

                                                </div>

                                            @endif

                                        </div>

                                    @endif

                                </div>

                                <div class="flex items-center gap-2 mt-2 {{ $isMine ? 'justify-end' : 'justify-start' }}">

                                    <p class="text-xs text-slate-500">
                                        {{ $message->created_at->format('d M, h:i A') }}
                                    </p>

                                    @if($isMine)
                                        <span class="text-xs {{ $message->is_read ? 'text-green-400' : 'text-slate-500' }}">
                                            {{ $message->is_read ? 'Seen' : 'Sent' }}
                                        </span>
                                    @endif

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="h-full flex items-center justify-center text-center">

                    <div class="max-w-md">

                        <div class="w-24 h-24 rounded-full bg-indigo-600/10 text-indigo-400 flex items-center justify-center text-4xl mx-auto mb-6">
                            💬
                        </div>

                        <h2 class="text-3xl font-bold mb-3">
                            No messages yet
                        </h2>

                        <p class="text-slate-400 leading-7">
                            Start the conversation with {{ $otherUser->name ?? 'this user' }}.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

        <form method="POST"
              action="/chat/{{ $conversation->id }}/send"
              enctype="multipart/form-data"
              class="p-4 md:p-5 border-t border-white/10 bg-slate-900">
            @csrf

            <div class="flex items-end gap-3">

                <label class="flex bg-slate-800 hover:bg-slate-700 w-12 h-12 rounded-2xl items-center justify-center shrink-0 cursor-pointer">
                    📎

                    <input type="file"
                           id="attachmentInput"
                           name="attachment"
                           class="hidden">
                </label>

                <textarea name="message"
                          id="messageInput"
                          rows="1"
                          maxlength="2000"
                          placeholder="Type your message..."
                          class="flex-1 resize-none bg-slate-950 border border-white/10 rounded-2xl px-5 py-3 text-white focus:outline-none focus:border-indigo-500 max-h-40"></textarea>

                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 px-5 md:px-7 py-3 rounded-2xl font-semibold shrink-0">
                    Send
                </button>

            </div>

            <div id="selectedFileBox"
                 class="hidden mt-3 bg-slate-950 border border-white/10 rounded-2xl p-3 text-sm text-slate-300">
                Selected file:
                <span id="selectedFileName" class="text-indigo-300 font-semibold break-all"></span>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mt-3">

                <p class="text-xs text-slate-500">
                    Chat is available only after work offer approval.
                </p>

                <p class="text-xs text-slate-500">
                    Max 10MB attachment upload
                </p>

            </div>

        </form>

    </div>

</div>

<script>
    const chatBox = document.getElementById('chatBox');
    const messageInput = document.getElementById('messageInput');
    const attachmentInput = document.getElementById('attachmentInput');
    const selectedFileBox = document.getElementById('selectedFileBox');
    const selectedFileName = document.getElementById('selectedFileName');

    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    if (messageInput) {
        messageInput.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 160) + 'px';
        });
    }

    if (attachmentInput) {
        attachmentInput.addEventListener('change', function () {
            if (this.files.length > 0) {
                selectedFileName.innerText = this.files[0].name;
                selectedFileBox.classList.remove('hidden');
            } else {
                selectedFileName.innerText = '';
                selectedFileBox.classList.add('hidden');
            }
        });
    }
</script>

@include('layouts.dashboard-end')