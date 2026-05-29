@include('layouts.dashboard-start', ['title' => 'Post Work Request'])

<div class="max-w-4xl mx-auto space-y-8">

    @if($errors->any())
        <div class="bg-red-600 text-white p-4 rounded-2xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">

        <h1 class="text-4xl font-bold mb-2">
            Post a New Work Request
        </h1>

        <p class="text-slate-400 mb-8">
            Describe your project clearly so freelancers can send accurate proposals.
        </p>

        <form method="POST" action="/client/requests/store" class="space-y-6">
            @csrf

            <div>
                <label class="block mb-2 text-slate-300">
                    Project Title
                </label>

                <input type="text"
                       name="title"
                       required
                       maxlength="255"
                       value="{{ old('title') }}"
                       placeholder="Example: Build a modern Laravel portfolio website"
                       class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-2">

                    <label class="text-slate-300">
                        Project Description
                    </label>

                    <button type="button"
                            id="aiEnhanceBtn"
                            class="bg-purple-600 hover:bg-purple-700 px-4 py-2 rounded-xl text-sm font-semibold">
                        ✨ Humanize With AI
                    </button>

                </div>

                <textarea id="description"
                          name="description"
                          rows="8"
                          maxlength="1000"
                          placeholder="Explain your requirements, pages, features, design style, timeline, and expected output..."
                          class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">{{ old('description') }}</textarea>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mt-2">
                    <p class="text-xs text-slate-500">
                        Tip: Write a rough idea first, then click AI to make it natural and professional.
                    </p>

                    <p id="descCounter" class="text-xs text-slate-500">
                        0 / 1000
                    </p>
                </div>

                <div id="aiLoading"
                     class="hidden mt-3 text-purple-400 text-sm">
                    AI is improving your project description...
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block mb-2 text-slate-300">
                        Budget
                    </label>

                    <input type="number"
                           name="budget"
                           required
                           min="1"
                           max="500000"
                           value="{{ old('budget') }}"
                           placeholder="Maximum ₹5,00,000"
                           class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">

                    <p class="text-xs text-slate-500 mt-2">
                        Budget must be between ₹1 and ₹5,00,000.
                    </p>
                </div>

                <div>
                    <label class="block mb-2 text-slate-300">
                        Deadline
                    </label>

                    <input type="date"
                           name="deadline"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('deadline') }}"
                           class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">

                    <p class="text-xs text-slate-500 mt-2">
                        Select today or a future date only.
                    </p>
                </div>

            </div>

            <div class="bg-slate-950 border border-white/10 rounded-2xl p-5">
                <h3 class="font-bold mb-2">
                    Tip for better proposals
                </h3>

                <p class="text-slate-400 leading-7">
                    Add clear requirements, preferred technology, examples, deadline expectations, and your budget range.
                </p>
            </div>

            <div class="flex items-center justify-between gap-4">

                <a href="/client/requests"
                   class="bg-slate-800 hover:bg-slate-700 px-6 py-3 rounded-xl font-semibold">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 px-8 py-3 rounded-xl font-semibold">
                    Post Request
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    const aiButton = document.getElementById('aiEnhanceBtn');
    const descriptionBox = document.getElementById('description');
    const aiLoading = document.getElementById('aiLoading');
    const descCounter = document.getElementById('descCounter');

    function updateDescCounter() {
        if (descriptionBox && descCounter) {
            descCounter.innerText = descriptionBox.value.length + ' / 1000';
        }
    }

    if (descriptionBox) {
        updateDescCounter();

        descriptionBox.addEventListener('input', () => {
            if (descriptionBox.value.length > 1000) {
                descriptionBox.value = descriptionBox.value.substring(0, 1000);
            }

            updateDescCounter();
        });
    }

    if (aiButton) {
        aiButton.addEventListener('click', async () => {
            const description = descriptionBox.value;

            if (!description.trim()) {
                alert('Please enter a project description first.');
                return;
            }

            aiButton.disabled = true;
            aiButton.innerText = 'Improving...';
            aiLoading.classList.remove('hidden');

            try {
                const response = await fetch('/ai/enhance', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        prompt: description
                    })
                });

                const result = await response.json();

                if (result.success) {
                    descriptionBox.value = result.result.substring(0, 1000);
                    updateDescCounter();
                } else {
                    alert('AI failed: ' + result.result);
                }

            } catch (error) {
                alert('AI connection error. Make sure Flask and Ollama are running.');
            }

            aiButton.disabled = false;
            aiButton.innerText = '✨ Humanize With AI';
            aiLoading.classList.add('hidden');
        });
    }
</script>

@include('layouts.dashboard-end')