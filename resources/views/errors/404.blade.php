<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center px-4 overflow-hidden">

    <div class="absolute inset-0">
        <div class="absolute top-20 left-20 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-purple-600/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-3xl text-center">

        <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-indigo-600/20 border border-indigo-400/20 text-7xl mb-8">
            404
        </div>

        <h1 class="text-5xl md:text-7xl font-black leading-tight">
            Page Not Found
        </h1>

        <p class="text-slate-400 text-lg leading-8 mt-6 max-w-2xl mx-auto">
            The page you are looking for does not exist, may have been removed or the URL is incorrect.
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

        <div class="mt-14 grid grid-cols-1 sm:grid-cols-3 gap-4">

            <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
                <h3 class="text-2xl font-black text-indigo-300">
                    Secure
                </h3>

                <p class="text-slate-400 text-sm mt-2">
                    Protected platform routes
                </p>
            </div>

            <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
                <h3 class="text-2xl font-black text-purple-300">
                    Responsive
                </h3>

                <p class="text-slate-400 text-sm mt-2">
                    Mobile-first design
                </p>
            </div>

            <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
                <h3 class="text-2xl font-black text-green-300">
                    Modern
                </h3>

                <p class="text-slate-400 text-sm mt-2">
                    Laravel SaaS architecture
                </p>
            </div>

        </div>

    </div>

</body>
</html>