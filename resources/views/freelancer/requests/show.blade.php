@include('layouts.dashboard-start', ['title' => 'Apply to Request'])

<div class="max-w-4xl mx-auto space-y-6">

    @if(session('success'))
        <div class="bg-green-600 p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-600 p-4 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-600 p-4 rounded-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-gradient-to-br from-indigo-600/30 to-purple-600/10 border border-indigo-400/20 rounded-3xl p-6 md:p-8 shadow-xl">

        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">

            <div>
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 px-4 py-2 rounded-full text-sm text-indigo-200 mb-5">
                    <span class="w-2 h-2 rounded-full bg-green-400"></span>
                    Work Request
                </div>

                <h2 class="text-3xl md:text-4xl font-black">
                    {{ $requestItem->title }}
                </h2>

                <p id="requestDescription" class="text-slate-300 mt-5 leading-8 whitespace-pre-wrap">
                    {{ $requestItem->description }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-1 gap-3 md:min-w-[220px]">

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4">
                    <p class="text-slate-500 text-xs">
                        Client Budget
                    </p>

                    <p class="text-2xl font-black mt-1 text-green-400">
                        ₹{{ number_format($requestItem->budget ?? 0, 2) }}
                    </p>
                </div>

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4">
                    <p class="text-slate-500 text-xs">
                        Status
                    </p>

                    <p class="text-xl font-bold mt-1 capitalize text-indigo-300">
                        {{ $requestItem->status }}
                    </p>
                </div>

                <div class="bg-slate-950/70 border border-white/10 rounded-2xl p-4">
                    <p class="text-slate-500 text-xs">
                        Deadline
                    </p>

                    <p class="text-xl font-bold mt-1">
                        {{ $requestItem->deadline ?? 'Flexible' }}
                    </p>
                </div>

            </div>

        </div>

    </div>

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 md:p-8 shadow-xl">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

            <div>
                <h3 class="text-2xl font-bold">
                    Send Proposal
                </h3>

                <p class="text-slate-400 mt-2">
                    Write a clear proposal or generate one using AI.
                </p>
            </div>

            <button type="button"
                    id="aiProposalBtn"
                    class="bg-purple-600 hover:bg-purple-700 px-5 py-3 rounded-xl font-semibold">
                ✨ Generate Proposal With AI
            </button>

        </div>

        <form method="POST" action="/freelancer/requests/{{ $requestItem->id }}/apply" class="space-y-5">
            @csrf

            <div>
                <label class="block mb-2 text-slate-300">
                    Proposal Message
                </label>

                <textarea id="proposalMessage"
                          name="message"
                          rows="8"
                          maxlength="1000"
                          class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500"
                          placeholder="Explain why you are a good fit...">{{ old('message') }}</textarea>

                <div id="aiProposalLoading"
                     class="hidden mt-3 text-purple-400 text-sm">
                    AI is writing a human-style proposal...
                </div>

                <p class="text-xs text-slate-500 mt-2">
                    Maximum 1000 characters.
                </p>
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Your Proposed Budget
                </label>

                <input type="number"
                       name="proposed_budget"
                       min="1"
                       max="500000"
                       required
                       value="{{ old('proposed_budget') }}"
                       class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500"
                       placeholder="Maximum ₹5,00,000">

                <p class="text-xs text-slate-500 mt-2">
                    Allowed range: ₹1 to ₹5,00,000.
                </p>
            </div>

            <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                <h3 class="font-bold mb-2">
                    Proposal Tip
                </h3>

                <p class="text-slate-400 leading-7">
                    Mention your relevant experience, how you will complete the work, expected timeline and why the client should choose you.
                </p>
            </div>

            <div class="flex items-center justify-between gap-4">

                <a href="/freelancer/requests"
                   class="bg-slate-800 hover:bg-slate-700 px-6 py-3 rounded-xl font-semibold">
                    Back
                </a>

                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 px-6 py-3 rounded-xl font-semibold">
                    Submit Proposal
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    const aiProposalBtn = document.getElementById('aiProposalBtn');
    const proposalMessage = document.getElementById('proposalMessage');
    const aiProposalLoading = document.getElementById('aiProposalLoading');
    const requestDescription = document.getElementById('requestDescription');

    if (aiProposalBtn) {
        aiProposalBtn.addEventListener('click', async () => {
            const requestText = requestDescription ? requestDescription.innerText : '';
            const existingText = proposalMessage.value;

            const finalPrompt = `
Client Request:
${requestText}

Freelancer Notes:
${existingText || 'Write a confident proposal for this project.'}
            `;

            aiProposalBtn.disabled = true;
            aiProposalBtn.innerText = 'Generating...';
            aiProposalLoading.classList.remove('hidden');

            try {
                const response = await fetch('/ai/proposal', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        prompt: finalPrompt
                    })
                });

                const result = await response.json();

                if (result.success) {
                    proposalMessage.value = result.result.substring(0, 1000);
                } else {
                    alert('AI failed: ' + result.result);
                }

            } catch (error) {
                alert('AI connection error. Make sure Flask and Ollama are running.');
            }

            aiProposalBtn.disabled = false;
            aiProposalBtn.innerText = '✨ Generate Proposal With AI';
            aiProposalLoading.classList.add('hidden');
        });
    }
</script>

@include('layouts.dashboard-end')