<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreelancePro - Smart Freelance Marketplace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .shuffle-card {
    animation: shuffleFloat 6s ease-in-out infinite;
    transform-style: preserve-3d;
}

@keyframes shuffleFloat {
    0%, 100% {
        transform: translateY(0px) rotateX(0deg);
    }

    50% {
        transform: translateY(-12px) rotateX(4deg);
    }
}
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-16px); }
        }

        @keyframes glow {
            0%, 100% { opacity: .35; transform: scale(1); }
            50% { opacity: .8; transform: scale(1.08); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(26px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .float-card {
            animation: float 5s ease-in-out infinite;
        }

        .glow-orb {
            animation: glow 6s ease-in-out infinite;
        }

        .reveal {
            animation: slideUp .8s ease-out both;
        }

        .glass {
            background: rgba(15, 23, 42, .78);
            backdrop-filter: blur(18px);
        }

    </style>
</head>

<body class="bg-slate-950 text-white font-sans overflow-x-hidden">

    <div class="fixed inset-0 -z-10">
        <div class="absolute top-20 left-4 md:left-20 w-72 h-72 md:w-96 md:h-96 bg-indigo-600/20 rounded-full blur-3xl glow-orb"></div>
        <div class="absolute top-[520px] right-4 md:right-20 w-72 h-72 md:w-96 md:h-96 bg-purple-600/20 rounded-full blur-3xl glow-orb"></div>
        <div class="absolute bottom-20 left-1/3 w-72 h-72 bg-cyan-500/10 rounded-full blur-3xl glow-orb"></div>
    </div>

    <nav class="fixed top-0 w-full z-50 glass border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <a href="/" class="text-2xl font-black tracking-tight">
                Freelance<span class="text-indigo-400">Pro</span>
            </a>

            <div class="hidden lg:flex items-center gap-8 text-sm text-slate-300">
                <a href="#features" class="hover:text-white transition">Features</a>
                <a href="#workflow" class="hover:text-white transition">Workflow</a>
                <a href="#python" class="hover:text-white transition">Python AI</a>
                <a href="#security" class="hover:text-white transition">Security</a>
                <a href="#faq" class="hover:text-white transition">FAQ</a>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 font-semibold transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline text-slate-300 hover:text-white transition">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 font-semibold transition shadow-lg shadow-indigo-500/20">
                        Get Started
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="min-h-screen flex items-center pt-28 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <div class="reveal">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-500/10 border border-indigo-400/20 text-indigo-300 text-sm mb-6">
                    <span class="w-2 h-2 rounded-full bg-green-400"></span>
                    Smart freelance marketplace with Python AI-ready future
                </div>

                <h1 class="text-4xl sm:text-5xl md:text-7xl font-black leading-tight tracking-tight">
                    Hire talent. Manage projects. Grow faster.
                </h1>

                <p class="mt-6 text-base sm:text-lg text-slate-400 max-w-xl leading-8">
                    FreelancePro is a modern Laravel-based freelance marketplace where clients post work, freelancers apply, projects are managed, chat is unlocked after approval, and invoices are generated automatically.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="text-center px-8 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 font-bold shadow-xl shadow-indigo-500/20 transition">
                            Open Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="text-center px-8 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 font-bold shadow-xl shadow-indigo-500/20 transition">
                            Start Free
                        </a>
                    @endauth

                    <a href="#workflow"
                       class="text-center px-8 py-4 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/10 font-bold transition">
                        See Workflow
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-3 gap-3 sm:gap-5 max-w-xl">
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4">
                        <h3 class="text-2xl sm:text-3xl font-black">3</h3>
                        <p class="text-slate-400 text-xs sm:text-sm">User Roles</p>
                    </div>

                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4">
                        <h3 class="text-2xl sm:text-3xl font-black">100%</h3>
                        <p class="text-slate-400 text-xs sm:text-sm">Free Stack</p>
                    </div>

                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4">
                        <h3 class="text-2xl sm:text-3xl font-black">AI</h3>
                        <p class="text-slate-400 text-xs sm:text-sm">Python Ready</p>
                    </div>
                </div>
            </div>

            <div class="relative float-card">
                <div class="absolute -inset-8 bg-indigo-500/20 blur-3xl rounded-full"></div>

                <div class="relative bg-white/10 border border-white/10 rounded-[2rem] p-5 sm:p-6 shadow-2xl backdrop-blur-xl">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <p class="text-slate-400 text-sm">Live Platform Preview</p>
                            <h3 class="text-xl sm:text-2xl font-bold">FreelancePro Dashboard</h3>
                        </div>

                        <span class="px-3 py-1 rounded-full bg-green-500/20 text-green-300 text-sm">
                            Online
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-slate-900/80 rounded-2xl p-5 border border-white/5">
                            <p class="text-slate-400 text-sm">Projects</p>
                            <h3 class="text-3xl sm:text-4xl font-bold mt-3">42</h3>
                        </div>

                        <div class="bg-slate-900/80 rounded-2xl p-5 border border-white/5">
                            <p class="text-slate-400 text-sm">Invoices</p>
                            <h3 class="text-3xl sm:text-4xl font-bold mt-3">18</h3>
                        </div>

                        <div class="bg-slate-900/80 rounded-2xl p-5 col-span-2 border border-white/5">
                            <div class="flex justify-between">
                                <p class="text-slate-400 text-sm">Project Completion</p>
                                <p class="text-indigo-300 text-sm">82%</p>
                            </div>

                            <div class="mt-4 h-3 bg-slate-700 rounded-full overflow-hidden">
                                <div class="h-full w-4/5 bg-indigo-500 rounded-full"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 space-y-3">
                        <div class="bg-slate-900/80 rounded-2xl p-4 flex items-center justify-between border border-white/5">
                            <div>
                                <p class="font-semibold">Laravel SaaS Developer</p>
                                <p class="text-sm text-slate-400">Web Development • ₹8,000+</p>
                            </div>

                            <div class="flex items-center gap-2 text-green-300 text-sm">
                                <span class="w-3 h-3 bg-green-400 rounded-full"></span>
                                Active
                            </div>
                        </div>

                        <div class="bg-slate-900/80 rounded-2xl p-4 flex items-center justify-between border border-white/5">
                            <div>
                                <p class="font-semibold">UI/UX Designer</p>
                                <p class="text-sm text-slate-400">App Design • ₹5,000+</p>
                            </div>

                            <div class="flex items-center gap-2 text-yellow-300 text-sm">
                                <span class="w-3 h-3 bg-yellow-400 rounded-full"></span>
                                Busy
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="py-10 border-y border-white/10 bg-white/[0.02]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <p class="text-center text-slate-500 text-sm mb-6">
                Built with free and open-source technologies
            </p>

            <div class="grid grid-cols-2 md:grid-cols-6 gap-4 text-center text-slate-300">
                <div class="bg-white/5 rounded-2xl py-4 border border-white/10">Laravel</div>
                <div class="bg-white/5 rounded-2xl py-4 border border-white/10">PHP</div>
                <div class="bg-white/5 rounded-2xl py-4 border border-white/10">Tailwind</div>
                <div class="bg-white/5 rounded-2xl py-4 border border-white/10">SQLite/MySQL</div>
                <div class="bg-white/5 rounded-2xl py-4 border border-white/10">Python</div>
                <div class="bg-white/5 rounded-2xl py-4 border border-white/10">Ollama Ready</div>
            </div>
        </div>
    </section>

    <section id="features" class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-black">
                    Everything needed for freelance work
                </h2>

                <p class="text-slate-400 mt-4 max-w-2xl mx-auto">
                    A complete marketplace workflow for clients, freelancers and admins.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['👤', 'Role-Based Dashboards', 'Separate panels for admin, freelancer and client users.'],
                    ['📢', 'Work Requests', 'Clients post project requirements with budget and deadline.'],
                    ['📝', 'Proposal System', 'Freelancers apply with message and proposed budget.'],
                    ['💬', 'Messaging', 'Chat unlocks only after proposal approval and hiring.'],
                    ['📁', 'Projects & Milestones', 'Track project status, deadline, progress and milestones.'],
                    ['🧾', 'Auto Invoices', 'Completed projects generate invoices with PDF download.'],
                    ['⭐', 'Reviews & Ratings', 'Clients can review freelancers after completed work.'],
                    ['🛡️', 'Complaint System', 'Users can privately report issues to admin.'],
                    ['📱', 'Mobile Ready', 'Responsive UI for phone, tablet and desktop screens.'],
                ] as $feature)
                    <div class="group bg-white/10 border border-white/10 rounded-3xl p-6 hover:bg-indigo-500/10 hover:border-indigo-400/40 hover:-translate-y-2 transition duration-300">
                        <div class="text-4xl group-hover:scale-110 transition">{{ $feature[0] }}</div>
                        <h3 class="text-xl font-bold mt-5">{{ $feature[1] }}</h3>
                        <p class="text-slate-400 mt-3 leading-7">{{ $feature[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="workflow" class="py-24 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-14 items-center">
            <div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-black">
                    A complete marketplace workflow.
                </h2>

                <p class="text-slate-400 mt-6 leading-8">
                    FreelancePro handles the full lifecycle: client posts work, freelancer applies, client approves, project starts, chat unlocks, milestones are tracked, and invoice is generated after completion.
                </p>

                <div class="mt-8 space-y-5">
                    @foreach([
                        ['1', 'Client posts a work request with title, budget and deadline.'],
                        ['2', 'Freelancers browse open requests and submit proposals.'],
                        ['3', 'Client approves one freelancer and project is created.'],
                        ['4', 'Chat unlocks between client and hired freelancer.'],
                        ['5', 'Project completion automatically creates invoice and notification.'],
                    ] as $step)
                        <div class="flex gap-4">
                            <span class="w-9 h-9 rounded-full bg-indigo-600 flex items-center justify-center font-bold shrink-0">
                                {{ $step[0] }}
                            </span>

                            <p class="text-slate-300 pt-1">
                                {{ $step[1] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-5">
                @foreach([
                    ['Client', 'Post work, approve proposal, chat, pay invoice.'],
                    ['Freelancer', 'Create profile, apply, complete work, generate invoice.'],
                    ['Admin', 'Manage users, complaints, platform activity and reports.'],
                ] as $card)
                    <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 hover:-translate-y-1 hover:border-indigo-400/40 transition">
                        <h3 class="text-2xl font-bold">{{ $card[0] }}</h3>
                        <p class="text-slate-400 mt-3 leading-7">{{ $card[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="python" class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="bg-gradient-to-br from-indigo-500/20 to-purple-500/10 border border-indigo-400/20 rounded-[2rem] p-8 md:p-12">
                <div class="grid lg:grid-cols-2 gap-10 items-center">
                    <div>
                        <div class="inline-flex px-4 py-2 rounded-full bg-green-500/10 border border-green-400/20 text-green-300 text-sm mb-6">
                            Future Scope: Python AI Integration
                        </div>

                        <h2 class="text-3xl sm:text-4xl md:text-5xl font-black">
                            Python AI-ready architecture.
                        </h2>

                        <p class="text-slate-300 mt-5 leading-8">
                            The platform can be extended with a free Python FastAPI service and local Ollama AI models for smart freelancer matching, proposal generation and project description cleanup.
                        </p>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach([
                            ['Smart Matching', 'Recommend freelancers based on skills and project needs.'],
                            ['Proposal AI', 'Generate professional proposal drafts for freelancers.'],
                            ['Project Cleanup', 'Improve client project titles and descriptions.'],
                            ['Admin Analytics', 'Python-powered reports and insights.'],
                        ] as $item)
                            <div class="bg-slate-950/60 rounded-2xl p-5 border border-white/10">
                                <h3 class="text-xl font-bold">{{ $item[0] }}</h3>
                                <p class="text-slate-400 mt-2 leading-7">{{ $item[1] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="categories" class="py-24 border-t border-white/10 overflow-hidden">

    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        <div class="text-center mb-14">
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-black">
                Trending Services & Skills
            </h2>

            <p class="text-slate-400 mt-4">
                Live auto-shuffling marketplace categories and freelancer skills.
            </p>
        </div>

        <div class="relative">

            <div class="absolute inset-0 bg-indigo-500/10 blur-3xl rounded-full"></div>

            <div id="shuffleGrid"
                 class="relative grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            </div>

        </div>

    </div>

</section>

    <section id="security" class="py-24 border-y border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <div>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black">
                        Secure and organized by design.
                    </h2>

                    <p class="text-slate-400 mt-5 leading-8">
                        The system uses authentication, role middleware, protected dashboards, server-side validation and separated permissions for client, freelancer and admin users.
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach([
                        ['Admin Control', 'Manage users and complaints.'],
                        ['Role Protection', 'Separate client and freelancer workflows.'],
                        ['Validated Forms', 'Safer inputs and business rules.'],
                        ['Private Reports', 'Complaint system stays private.'],
                    ] as $item)
                        <div class="bg-slate-900 rounded-2xl p-5 border border-white/10">
                            <h3 class="text-2xl font-bold">{{ $item[0] }}</h3>
                            <p class="text-slate-400 mt-2">{{ $item[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-black">
                    Submission-ready project modules
                </h2>

                <p class="text-slate-400 mt-4">
                    Built as a full-stack Laravel freelance marketplace project.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach([
                    ['Marketplace', 'Work requests, proposals, approval and hired freelancer workflow.'],
                    ['Communication', 'Notification system and chat for accepted client-freelancer pairs.'],
                    ['Business Logic', 'Project completion, invoices, PDF downloads and payment status tracking.'],
                ] as $quote)
                    <div class="bg-white/10 border border-white/10 rounded-3xl p-6">
                        <h3 class="text-2xl font-bold text-indigo-300">{{ $quote[0] }}</h3>
                        <p class="text-slate-300 leading-7 mt-4">{{ $quote[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="faq" class="py-24 border-t border-white/10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-black">
                    Frequently asked questions
                </h2>
            </div>

            <div class="space-y-4">
                @foreach([
                    ['Is FreelancePro free to build?', 'Yes. It uses Laravel, PHP, Tailwind CSS, local database, dompdf and optional Python/Ollama integration.'],
                    ['Does it work on mobile?', 'Yes. The UI is responsive for mobile browsers, tablets and desktop screens.'],
                    ['Can Python be added?', 'Yes. Python FastAPI and local Ollama AI can be connected later for smart matching and proposal generation.'],
                    ['Is this suitable for internship submission?', 'Yes. It demonstrates authentication, roles, database relationships, workflows, dashboards, invoices and admin features.'],
                ] as $faq)
                    <div class="bg-white/10 border border-white/10 rounded-2xl p-6">
                        <h3 class="font-bold text-lg">{{ $faq[0] }}</h3>
                        <p class="text-slate-400 mt-2 leading-7">{{ $faq[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
            <h2 class="text-4xl md:text-6xl font-black">
                Ready to manage freelance work professionally?
            </h2>

            <p class="text-slate-400 mt-5 leading-8">
                Join as a freelancer to promote your skills or as a client to hire talent, manage work, chat and track invoices.
            </p>

            <div class="mt-10 bg-white/10 border border-white/10 rounded-3xl p-8">
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="px-8 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 font-bold transition">
                            Open Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="px-8 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 font-bold transition">
                            Create Account
                        </a>

                        <a href="{{ route('login') }}"
                           class="px-8 py-4 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/10 font-bold transition">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <footer class="py-8 border-t border-white/10 text-center text-slate-500 px-4">
        © {{ date('Y') }} FreelancePro. Built for modern freelance collaboration.
    </footer>
<script>
    const services = [
        ['💻', 'Laravel Development', 'Modern Laravel web applications'],
        ['🎨', 'UI/UX Design', 'Beautiful mobile-first interfaces'],
        ['📱', 'Mobile Apps', 'Android & iOS application development'],
        ['🤖', 'Python AI Tools', 'FastAPI, Ollama and AI systems'],
        ['📢', 'Digital Marketing', 'SEO and social growth strategies'],
        ['🎬', 'Video Editing', 'Professional reels and motion graphics'],
        ['✍️', 'Content Writing', 'SEO blogs and copywriting'],
        ['🛡️', 'Cyber Security', 'Security testing and audits'],
        ['📊', 'Admin Analytics', 'Business intelligence dashboards'],
        ['💬', 'Chat Systems', 'Messaging and notifications'],
        ['🧾', 'Invoice Systems', 'Billing and payment workflows'],
        ['⭐', 'Review Platforms', 'Ratings and trust systems'],
        ['☁️', 'Cloud Hosting', 'Server deployment and DevOps'],
        ['🛒', 'E-Commerce', 'Online stores and marketplaces'],
        ['🎮', 'Game Development', '2D and 3D game systems'],
        ['📷', 'Photography', 'Product and event editing']
    ];

    const shuffleGrid = document.getElementById('shuffleGrid');

    function shuffleArray(array) {
        return [...array].sort(() => Math.random() - 0.5);
    }

    function renderCards() {

        const randomized = shuffleArray(services);

        shuffleGrid.innerHTML = randomized.map((service, index) => `
            <div class="shuffle-card bg-white/10 border border-white/10 rounded-3xl p-6 hover:bg-indigo-500/10 hover:border-indigo-400/40 hover:-translate-y-2 transition duration-500 backdrop-blur-xl"
                 style="animation-delay:${index * 0.12}s;">

                <div class="flex items-center justify-between mb-6">
                    <div class="text-5xl">
                        ${service[0]}
                    </div>

                    <span class="px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-xs font-bold">
                        LIVE
                    </span>
                </div>

                <h3 class="text-xl font-black">
                    ${service[1]}
                </h3>

                <p class="text-slate-400 mt-3 leading-7">
                    ${service[2]}
                </p>

                <div class="mt-6 flex items-center justify-between">

                    <span class="text-green-400 text-sm">
                        Available
                    </span>

                    <button class="text-indigo-300 text-sm font-bold hover:text-indigo-200 transition">
                        Explore →
                    </button>

                </div>

            </div>
        `).join('');
    }

    renderCards();

    setInterval(() => {
        renderCards();
    }, 3000);
</script>

</body>
</html>