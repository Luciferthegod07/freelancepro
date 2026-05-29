<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Denied</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center px-4 overflow-hidden">

    <div class="absolute inset-0">
        <div class="absolute top-20 left-20 w-96 h-96 bg-red-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-3xl text-center">

        <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-red-600/20 border border-red-400/20 text-6xl mb-8">
            🔒
        </div>

        <h1 class="text-5xl md:text-7xl font-black leading-tight">
            Access Denied
        </h1>

        <p class="text-slate-400 text-lg leading-8 mt-6 max-w-2xl mx-auto">
            You do not have permission to access this page or resource.
        </p>

        <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">

            <a href="/"
               class="px-8 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 font-bold transition shadow-xl">
                Go Home
            </a>

            @auth
                <a href="/dashboard"
                   class="px-8 py-4 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/10 font-bold transition">
                    Dashboard
                </a>
            @endauth

        </div>

        <div class="mt-14 bg-white/5 border border-white/10 rounded-3xl p-8">

            <h3 class="text-2xl font-bold mb-4">
                Possible Reasons
            </h3>

            <div class="grid sm:grid-cols-3 gap-4 text-left">

                <div class="bg-slate-900 rounded-2xl p-5 border border-white/10">
                    <h4 class="font-bold text-indigo-300">
                        Role Restricted
                    </h4>

                    <p class="text-slate-400 text-sm mt-2">
                        This page is limited to a specific user role.
                    </p>
                </div>

                <div class="bg-slate-900 rounded-2xl p-5 border border-white/10">
                    <h4 class="font-bold text-red-300">
                        Private Resource
                    </h4>

                    <p class="text-slate-400 text-sm mt-2">
                        The content belongs to another user.
                    </p>
                </div>

                <div class="bg-slate-900 rounded-2xl p-5 border border-white/10">
                    <h4 class="font-bold text-green-300">
                        Security Protected
                    </h4>

                    <p class="text-slate-400 text-sm mt-2">
                        The system blocked unauthorized access.
                    </p>
                </div>

            </div>

        </div>

    </div>

</body>
</html>