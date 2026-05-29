@include('layouts.dashboard-start', ['title' => 'Notifications'])

@php
    $totalNotifications = $notifications->count();
    $unreadNotifications = $notifications->where('is_read', false)->count();
    $readNotifications = $notifications->where('is_read', true)->count();
@endphp

<div class="max-w-6xl mx-auto space-y-8">

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-10 shadow-xl">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

            <div>
                <h1 class="text-4xl md:text-5xl font-black">
                    Notification Center
                </h1>

                <p class="text-slate-300 mt-4 max-w-2xl leading-8">
                    Track messages, invoices, reviews, complaints, project updates and platform activity.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4 text-center">
                    <h3 class="text-3xl font-black">
                        {{ $totalNotifications }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Total
                    </p>
                </div>

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4 text-center">
                    <h3 class="text-3xl font-black text-red-400">
                        {{ $unreadNotifications }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Unread
                    </p>
                </div>

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4 text-center">
                    <h3 class="text-3xl font-black text-green-400">
                        {{ $readNotifications }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Read
                    </p>
                </div>
            </div>

        </div>

    </div>

    <div class="space-y-5">

        @forelse($notifications as $notification)

            @php
                $icon = '🔔';
                $color = 'bg-indigo-600';

                if ($notification->type === 'chat') {
                    $icon = '💬';
                    $color = 'bg-indigo-600';
                } elseif (str_contains($notification->type ?? '', 'invoice')) {
                    $icon = '🧾';
                    $color = 'bg-green-600';
                } elseif (str_contains($notification->type ?? '', 'proposal')) {
                    $icon = '📢';
                    $color = 'bg-purple-600';
                } elseif (str_contains($notification->type ?? '', 'complaint')) {
                    $icon = '⚠️';
                    $color = 'bg-red-600';
                } elseif (str_contains($notification->type ?? '', 'review')) {
                    $icon = '⭐';
                    $color = 'bg-yellow-600';
                } elseif (str_contains($notification->type ?? '', 'account')) {
                    $icon = '👤';
                    $color = 'bg-slate-700';
                }
            @endphp

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-5 md:p-6 shadow-xl hover:border-indigo-500/40 transition
                {{ !$notification->is_read ? 'ring-1 ring-indigo-500/30' : '' }}">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                    <div class="flex items-start gap-4 flex-1">

                        <div class="w-14 h-14 rounded-2xl {{ $notification->is_read ? 'bg-slate-800 text-slate-400' : $color . ' text-white' }} flex items-center justify-center text-2xl shrink-0">
                            {{ $icon }}
                        </div>

                        <div class="flex-1 min-w-0">

                            <div class="flex flex-wrap items-center gap-3 mb-2">

                                @if(!$notification->is_read)
                                    <span class="w-3 h-3 rounded-full bg-red-500"></span>
                                @endif

                                <h2 class="text-xl md:text-2xl font-bold">
                                    {{ $notification->title }}
                                </h2>

                                <span class="px-3 py-1 rounded-full text-xs font-bold capitalize
                                    {{ $notification->is_read
                                        ? 'bg-green-500/20 text-green-300'
                                        : 'bg-red-500/20 text-red-300' }}">
                                    {{ $notification->is_read ? 'Read' : 'Unread' }}
                                </span>

                                @if($notification->type)
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-800 text-slate-300 capitalize">
                                        {{ str_replace('_', ' ', $notification->type) }}
                                    </span>
                                @endif

                            </div>

                            <p class="text-slate-300 leading-7">
                                {{ $notification->message }}
                            </p>

                            <p class="text-slate-500 text-sm mt-3">
                                {{ $notification->created_at->format('d M Y • h:i A') }}
                                •
                                {{ $notification->created_at->diffForHumans() }}
                            </p>

                        </div>

                    </div>

                    <div class="flex flex-col sm:flex-row md:flex-col gap-3 md:min-w-[160px]">

                        @if(!$notification->is_read)
                            <form method="POST" action="/notifications/{{ $notification->id }}/read">
                                @csrf

                                <button type="submit"
                                        class="w-full bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl font-semibold">
                                    Mark as Read
                                </button>
                            </form>
                        @endif

                        @if($notification->url)
                            <a href="{{ $notification->url }}"
                               class="text-center bg-slate-800 hover:bg-slate-700 px-5 py-3 rounded-xl font-semibold">
                                Open
                            </a>
                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-12 text-center">

                <div class="w-24 h-24 rounded-full bg-indigo-600/10 text-indigo-400 flex items-center justify-center text-5xl mx-auto mb-6">
                    🔔
                </div>

                <h2 class="text-3xl font-bold mb-4">
                    No Notifications Yet
                </h2>

                <p class="text-slate-400 max-w-xl mx-auto">
                    Your marketplace activity notifications will appear here.
                </p>

            </div>

        @endforelse

    </div>

</div>

@include('layouts.dashboard-end')