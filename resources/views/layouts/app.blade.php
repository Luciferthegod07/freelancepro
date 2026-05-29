<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Freelance SaaS') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-950 text-slate-100">
    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-72 hidden md:flex flex-col bg-slate-900/80 border-r border-white/10 backdrop-blur-xl">
            <div class="h-20 flex items-center px-6 border-b border-white/10">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Freelance<span class="text-indigo-400">Pro</span></h1>
                    <p class="text-xs text-slate-400">Premium Client Management</p>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-indigo-500/15 text-indigo-300 border border-indigo-400/20">
                    <span>🏠</span>
                    <span>Dashboard</span>
                </a>

                @if(Auth::user()->role === 'admin')
                    <a href="/admin/users" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-slate-300">
                        <span>👥</span>
                        <span>Manage Users</span>
                    </a>
                @endif

                @if(Auth::user()->role === 'freelancer')
                    <a href="/freelancer/clients" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-slate-300">
                        <span>🧑‍💻</span>
                        <span>Clients</span>
                    </a>

                    <a href="/freelancer/projects" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-slate-300">
                        <span>📁</span>
                        <span>Projects</span>
                    </a>

                    <a href="/freelancer/invoices" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-slate-300">
                        <span>🧾</span>
                        <span>Invoices</span>
                    </a>
                @endif

                @if(Auth::user()->role === 'client')
                    <a href="/client/projects" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-slate-300">
                        <span>📁</span>
                        <span>My Projects</span>
                    </a>

                    <a href="/client/invoices" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 text-slate-300">
                        <span>🧾</span>
                        <span>Invoices</span>
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-white/10">
                <div class="bg-white/5 rounded-2xl p-4">
                    <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-400">{{ ucfirst(Auth::user()->role) }}</p>

                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button class="w-full py-2 rounded-xl bg-red-500/10 text-red-300 hover:bg-red-500/20">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main -->
        <main class="flex-1">
            <!-- Topbar -->
            <header class="h-20 flex items-center justify-between px-6 border-b border-white/10 bg-slate-950/80 backdrop-blur-xl">
                <div>
                    @isset($header)
                        {{ $header }}
                    @else
                        <h2 class="text-xl font-bold">Dashboard</h2>
                    @endisset
                </div>

                <div class="hidden sm:flex items-center gap-4">
                    <span class="text-sm text-slate-400">{{ Auth::user()->email }}</span>
                    <span class="px-3 py-1 text-xs rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-400/20">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>
            </header>

            <section class="p-6">
                {{ $slot }}
            </section>
        </main>
    </div>
</body>
</html>