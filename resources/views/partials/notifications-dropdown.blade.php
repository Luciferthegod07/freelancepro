@php
    $recentNotifications = \App\Models\Notification::where('user_id', auth()->id())
        ->latest()
        ->take(6)
        ->get();

    $unreadNotifications = \App\Models\Notification::where('user_id', auth()->id())
        ->where('is_read', false)
        ->count();

    $notificationUrl = auth()->user()->role === 'client'
        ? '/client/notifications'
        : (auth()->user()->role === 'freelancer'
            ? '/freelancer/notifications'
            : '/dashboard');
@endphp

<div class="relative">

    <button type="button"
            onclick="toggleNotificationMenu(event)"
            class="relative bg-slate-800 hover:bg-slate-700 px-3 md:px-4 py-2 rounded-xl text-xs md:text-sm transition">

        <span class="hidden sm:inline">Notifications</span>
        <span class="sm:hidden">🔔</span>

        @if($unreadNotifications > 0)
            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-[10px] md:text-xs px-2 py-1 rounded-full">
                {{ $unreadNotifications }}
            </span>
        @endif

    </button>

    <div id="notificationDropdown"
         class="hidden fixed sm:absolute right-4 sm:right-0 top-20 sm:top-auto sm:mt-3 w-[calc(100vw-2rem)] sm:w-96 bg-slate-900 border border-white/10 rounded-2xl shadow-2xl z-50 overflow-hidden">

        <div class="p-4 border-b border-white/10 flex items-center justify-between gap-4">

            <div>
                <h3 class="font-bold text-lg">
                    Notifications
                </h3>

                <p class="text-slate-400 text-xs">
                    {{ $unreadNotifications }} unread notifications
                </p>
            </div>

            <a href="{{ $notificationUrl }}"
               class="text-indigo-400 hover:underline text-sm">
                View All
            </a>

        </div>

        <div class="max-h-96 overflow-y-auto no-scrollbar">

            @forelse($recentNotifications as $notification)

                <form method="POST"
                      action="/notifications/{{ $notification->id }}/read"
                      class="border-b border-white/10 last:border-b-0">
                    @csrf

                    <button type="submit"
                            class="w-full text-left p-4 hover:bg-white/10 transition">

                        <div class="flex items-start gap-3">

                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center shrink-0
                                {{ $notification->is_read ? 'bg-slate-800 text-slate-400' : 'bg-indigo-600 text-white' }}">

                                @if($notification->type === 'chat')
                                    💬
                                @elseif(str_contains($notification->type ?? '', 'invoice'))
                                    🧾
                                @elseif(str_contains($notification->type ?? '', 'proposal'))
                                    📢
                                @elseif(str_contains($notification->type ?? '', 'complaint'))
                                    ⚠️
                                @elseif(str_contains($notification->type ?? '', 'review'))
                                    ⭐
                                @else
                                    🔔
                                @endif

                            </div>

                            <div class="flex-1 min-w-0">

                                <div class="flex items-start justify-between gap-3">

                                    <h4 class="font-semibold truncate {{ $notification->is_read ? 'text-slate-300' : 'text-white' }}">
                                        {{ $notification->title }}
                                    </h4>

                                    @if(!$notification->is_read)
                                        <span class="w-2.5 h-2.5 rounded-full bg-red-500 shrink-0 mt-2"></span>
                                    @endif

                                </div>

                                <p class="text-sm text-slate-400 mt-1 line-clamp-2">
                                    {{ $notification->message }}
                                </p>

                                <p class="text-xs text-slate-500 mt-2">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>

                            </div>

                        </div>

                    </button>

                </form>

            @empty

                <div class="p-8 text-center">

                    <div class="w-16 h-16 rounded-full bg-indigo-600/10 text-indigo-400 flex items-center justify-center text-3xl mx-auto mb-4">
                        🔔
                    </div>

                    <h3 class="font-bold text-xl">
                        No notifications yet
                    </h3>

                    <p class="text-slate-400 text-sm mt-2">
                        New updates will appear here.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="p-4 border-t border-white/10 bg-slate-950">

            <a href="{{ $notificationUrl }}"
               class="block text-center bg-indigo-600 hover:bg-indigo-700 px-5 py-3 rounded-xl font-semibold">
                Open Notification Center
            </a>

        </div>

    </div>

</div>