<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} - FreelancePro</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-slate-950 text-white min-h-screen">

@php
    $unreadNotifications = \App\Models\Notification::where('user_id', auth()->id())
        ->where('is_read', false)
        ->count();

    $unreadMessages = \App\Models\Message::where('receiver_user_id', auth()->id())
        ->where('is_read', false)
        ->count();

    $recentNotifications = \App\Models\Notification::where('user_id', auth()->id())
        ->latest()
        ->take(6)
        ->get();

    $notificationUrl = auth()->user()->role === 'client'
        ? '/client/notifications'
        : (auth()->user()->role === 'freelancer'
            ? '/freelancer/notifications'
            : '/dashboard');

    $profileUrl = auth()->user()->role === 'freelancer'
        ? '/freelancer/profile'
        : '/profile';

    $initial = strtoupper(substr(auth()->user()->name, 0, 1));
@endphp

<div id="mobileOverlay"
     onclick="closeMobileMenu()"
     class="hidden fixed inset-0 bg-black/60 z-40 md:hidden">
</div>

<div id="mobileSidebar"
     class="fixed top-0 left-0 h-full w-80 max-w-[85vw] bg-slate-900 border-r border-white/10 z-50 transform -translate-x-full transition-transform duration-300 md:hidden overflow-y-auto no-scrollbar">

    <div class="p-5 border-b border-white/10 flex items-center justify-between">
        <a href="/dashboard" class="text-2xl font-bold">
            Freelance<span class="text-indigo-400">Pro</span>
        </a>

        <button type="button"
                onclick="closeMobileMenu()"
                class="bg-slate-800 hover:bg-slate-700 px-3 py-2 rounded-xl">
            ✕
        </button>
    </div>

    <nav class="p-5 space-y-2">

        <a href="/dashboard"
           class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
            Dashboard
        </a>

        @if(auth()->user()->role === 'admin')

            <div class="pt-4 pb-2 px-4 text-xs uppercase tracking-widest text-slate-500">
                Admin
            </div>

            <a href="/admin/users"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Manage Users
            </a>

            <a href="/admin/complaints"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Complaints
            </a>

        @endif

        @if(auth()->user()->role === 'freelancer')

            <div class="pt-4 pb-2 px-4 text-xs uppercase tracking-widest text-slate-500">
                Freelancer
            </div>

            <a href="/freelancer/profile"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Freelancer Profile
            </a>

            <a href="/freelancer/hired-clients"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Hired Clients
            </a>

            <a href="/freelancer/projects"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Projects
            </a>

            <a href="/freelancer/invoices"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Invoices
            </a>

            <a href="/freelancer/requests"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Browse Work Requests
            </a>

        @endif

        @if(auth()->user()->role === 'client')

            <div class="pt-4 pb-2 px-4 text-xs uppercase tracking-widest text-slate-500">
                Client
            </div>

            <a href="/client/dashboard"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Client Dashboard
            </a>

            <a href="/client/requests"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                My Work Requests
            </a>

            <a href="/client/requests/create"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Post New Request
            </a>

            <a href="/client/freelancers"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Browse Freelancers
            </a>

            <a href="/client/saved-freelancers"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Saved Freelancers
            </a>

            <a href="/client/hired-freelancers"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Hired Freelancers
            </a>

            <a href="/client/projects"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                My Projects
            </a>

            <a href="/client/invoices"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                My Invoices
            </a>

        @endif

        @if(auth()->user()->role === 'client' || auth()->user()->role === 'freelancer')

            <div class="pt-4 pb-2 px-4 text-xs uppercase tracking-widest text-slate-500">
                Communication
            </div>

            <a href="/chat"
               class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-white/10 transition">
                <span>Messages</span>

                @if($unreadMessages > 0)
                    <span class="bg-indigo-600 text-white text-xs px-2 py-1 rounded-full">
                        {{ $unreadMessages }}
                    </span>
                @endif
            </a>

            <a href="{{ $notificationUrl }}"
               class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-white/10 transition">
                <span>Notifications</span>

                @if($unreadNotifications > 0)
                    <span class="bg-red-600 text-white text-xs px-2 py-1 rounded-full">
                        {{ $unreadNotifications }}
                    </span>
                @endif
            </a>

            <a href="/complaints"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Complaints
            </a>

        @endif

    </nav>
</div>

<div class="flex min-h-screen">

    <aside class="hidden md:flex w-72 bg-slate-900/80 border-r border-white/10 flex-col p-6 overflow-y-auto no-scrollbar">

        <a href="/dashboard" class="text-2xl font-bold mb-10">
            Freelance<span class="text-indigo-400">Pro</span>
        </a>

        <nav class="space-y-2">

            <a href="/dashboard"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                Dashboard
            </a>

            @if(auth()->user()->role === 'admin')

                <div class="pt-4 pb-2 px-4 text-xs uppercase tracking-widest text-slate-500">
                    Admin
                </div>

                <a href="/admin/users"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Manage Users
                </a>

                <a href="/admin/complaints"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Complaints
                </a>

            @endif

            @if(auth()->user()->role === 'freelancer')

                <div class="pt-4 pb-2 px-4 text-xs uppercase tracking-widest text-slate-500">
                    Freelancer
                </div>

                <a href="/freelancer/profile"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Freelancer Profile
                </a>

                <a href="/freelancer/hired-clients"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Hired Clients
                </a>

                <a href="/freelancer/projects"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Projects
                </a>

                <a href="/freelancer/invoices"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Invoices
                </a>

                <a href="/freelancer/requests"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Browse Work Requests
                </a>

            @endif

            @if(auth()->user()->role === 'client')

                <div class="pt-4 pb-2 px-4 text-xs uppercase tracking-widest text-slate-500">
                    Client
                </div>

                <a href="/client/dashboard"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Client Dashboard
                </a>

                <a href="/client/requests"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    My Work Requests
                </a>

                <a href="/client/requests/create"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Post New Request
                </a>

                <a href="/client/freelancers"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Browse Freelancers
                </a>

                <a href="/client/saved-freelancers"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Saved Freelancers
                </a>

                <a href="/client/hired-freelancers"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    Hired Freelancers
                </a>

                <a href="/client/projects"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    My Projects
                </a>

                <a href="/client/invoices"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                    My Invoices
                </a>

            @endif

        </nav>

    </aside>

    <main class="flex-1 min-w-0">

        <header class="bg-slate-900/60 backdrop-blur-xl border-b border-white/10 px-4 py-4 md:px-6 md:py-6 flex justify-between items-center sticky top-0 z-30">

            <div class="flex items-center gap-3 min-w-0">

                <button type="button"
                        onclick="openMobileMenu()"
                        class="md:hidden bg-slate-800 hover:bg-slate-700 px-3 py-2 rounded-xl shrink-0">
                    ☰
                </button>

                <div class="min-w-0">
                    <h1 class="text-lg md:text-2xl font-bold truncate">
                        {{ $title ?? 'Dashboard' }}
                    </h1>

                    <p class="hidden sm:block text-sm text-slate-400 truncate">
                        Welcome back, {{ auth()->user()->name }}
                    </p>
                </div>

            </div>

            <div class="flex items-center gap-2 md:gap-3 shrink-0">

                @if(auth()->user()->role === 'client' || auth()->user()->role === 'freelancer')

                    <a href="/chat"
                       class="relative bg-slate-800 hover:bg-slate-700 px-3 md:px-4 py-2 rounded-xl text-xs md:text-sm transition">

                        <span class="hidden sm:inline">Messages</span>
                        <span class="sm:hidden">💬</span>

                        @if($unreadMessages > 0)
                            <span class="absolute -top-2 -right-2 bg-indigo-600 text-white text-[10px] md:text-xs px-2 py-1 rounded-full">
                                {{ $unreadMessages }}
                            </span>
                        @endif

                    </a>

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

                @endif

                <div class="relative">

                    <button type="button"
                            onclick="toggleProfileMenu(event)"
                            class="flex items-center gap-2 md:gap-3 bg-slate-800 hover:bg-slate-700 px-2 md:px-4 py-2 rounded-xl transition">

                        <span class="w-9 h-9 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold">
                            {{ $initial }}
                        </span>

                        <span class="hidden lg:block text-left">
                            <span class="block text-sm font-semibold max-w-36 truncate">
                                {{ auth()->user()->name }}
                            </span>

                            <span class="block text-xs text-indigo-400 capitalize">
                                {{ auth()->user()->role }}
                            </span>
                        </span>

                        <span class="hidden sm:inline text-xs">▼</span>
                    </button>

                    <div id="profileDropdown"
                         class="hidden fixed sm:absolute right-4 sm:right-0 top-20 sm:top-auto sm:mt-3 w-[calc(100vw-2rem)] sm:w-80 bg-slate-900 border border-white/10 rounded-2xl shadow-2xl p-3 z-50">

                        <div class="px-4 py-4 border-b border-white/10">

                            <div class="flex items-center gap-3">

                                <div class="w-12 h-12 rounded-full bg-indigo-600 text-white flex items-center justify-center text-xl font-bold shrink-0">
                                    {{ $initial }}
                                </div>

                                <div class="min-w-0">
                                    <p class="font-bold truncate">
                                        {{ auth()->user()->name }}
                                    </p>

                                    <p class="text-sm text-slate-400 truncate">
                                        {{ auth()->user()->email }}
                                    </p>

                                    <p class="text-xs text-indigo-400 capitalize mt-1">
                                        {{ auth()->user()->role }}
                                    </p>
                                </div>

                            </div>

                        </div>

                        <a href="{{ $profileUrl }}"
                           class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                            My Profile
                        </a>

                        <a href="/profile"
                           class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                            Account Details
                        </a>

                        @if(auth()->user()->role === 'client' || auth()->user()->role === 'freelancer')
                            <a href="/complaints"
                               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                                My Complaints
                            </a>
                        @endif

                        <a href="/login"
                           class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                            Add Another Account
                        </a>

                        <form method="POST" action="/logout" class="mt-2 border-t border-white/10 pt-2">
                            @csrf

                            <button type="submit"
                                    class="w-full text-left px-4 py-3 rounded-xl hover:bg-red-600/20 text-red-400 transition">
                                Logout
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        </header>

        <script>
            function openMobileMenu() {
                document.getElementById('mobileSidebar').classList.remove('-translate-x-full');
                document.getElementById('mobileOverlay').classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeMobileMenu() {
                document.getElementById('mobileSidebar').classList.add('-translate-x-full');
                document.getElementById('mobileOverlay').classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            function toggleProfileMenu(event) {
                if (event) {
                    event.stopPropagation();
                }

                document.getElementById('profileDropdown').classList.toggle('hidden');

                const notificationDropdown = document.getElementById('notificationDropdown');

                if (notificationDropdown && !notificationDropdown.classList.contains('hidden')) {
                    notificationDropdown.classList.add('hidden');
                }
            }

            function toggleNotificationMenu(event) {
                if (event) {
                    event.stopPropagation();
                }

                document.getElementById('notificationDropdown').classList.toggle('hidden');

                const profileDropdown = document.getElementById('profileDropdown');

                if (profileDropdown && !profileDropdown.classList.contains('hidden')) {
                    profileDropdown.classList.add('hidden');
                }
            }

            function closeDropdowns(event) {
                const profileDropdown = document.getElementById('profileDropdown');
                const notificationDropdown = document.getElementById('notificationDropdown');

                const clickedInsideProfile = event.target.closest('#profileDropdown');
                const clickedProfileButton = event.target.closest('[onclick^="toggleProfileMenu"]');

                const clickedInsideNotification = event.target.closest('#notificationDropdown');
                const clickedNotificationButton = event.target.closest('[onclick^="toggleNotificationMenu"]');

                if (
                    profileDropdown &&
                    !clickedInsideProfile &&
                    !clickedProfileButton &&
                    !profileDropdown.classList.contains('hidden')
                ) {
                    profileDropdown.classList.add('hidden');
                }

                if (
                    notificationDropdown &&
                    !clickedInsideNotification &&
                    !clickedNotificationButton &&
                    !notificationDropdown.classList.contains('hidden')
                ) {
                    notificationDropdown.classList.add('hidden');
                }
            }

            document.addEventListener('click', closeDropdowns);

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 768) {
                    closeMobileMenu();
                }
            });
        </script>

        <section class="p-4 md:p-8">