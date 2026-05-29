@include('layouts.dashboard-start', ['title' => 'Create Project'])

<div class="max-w-4xl bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">

    <div class="mb-8">
        <h2 class="text-3xl font-bold text-white">
            Create Project
        </h2>

        <p class="text-sm text-slate-400 mt-2">
            Assign project to a client.
        </p>
    </div>

    <form method="POST" action="/freelancer/projects/store" class="space-y-5">
        @csrf

        <!-- Client -->
        <div>
            <label class="block mb-2 text-slate-300">
                Select Client
            </label>

            <select name="client_id"
                class="w-full rounded-xl bg-slate-950 border border-white/10 text-white px-4 py-3"
                required>

                <option value="">Select Client</option>

                @foreach($clients as $client)
                    <option value="{{ $client->id }}">
                        {{ $client->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Title -->
        <div>
            <label class="block mb-2 text-slate-300">
                Project Title
            </label>

            <input name="title"
                   placeholder="Project Title"
                   required
                   class="w-full rounded-xl bg-slate-950 border border-white/10 text-white px-4 py-3">
        </div>

        <!-- Description -->
        <div>
            <label class="block mb-2 text-slate-300">
                Description
            </label>

            <textarea name="description"
                placeholder="Project Description"
                class="w-full rounded-xl bg-slate-950 border border-white/10 text-white px-4 py-3 min-h-32"></textarea>
        </div>

        <!-- Status -->
        <div>
            <label class="block mb-2 text-slate-300">
                Status
            </label>

            <select name="status"
                class="w-full rounded-xl bg-slate-950 border border-white/10 text-white px-4 py-3">

                <option value="pending">Pending</option>
                <option value="ongoing">Ongoing</option>
                <option value="completed">Completed</option>

            </select>
        </div>

        <!-- Budget -->
        <div>
            <label class="block mb-2 text-slate-300">
                Budget
            </label>

            <input name="budget"
       type="number"
       min="1"
       max="500000"
       placeholder="Budget (Max ₹5,00,000)"
       class="w-full rounded-xl bg-slate-900 border-white/10 text-white">
    </div>

        <!-- Deadline -->
        <div>
            <label class="block mb-2 text-slate-300">
                Deadline
            </label>

            <input name="deadline"
                   type="date"
                   min="{{ date('Y-m-d') }}"
                   class="w-full rounded-xl bg-slate-950 border border-white/10 text-white px-4 py-3">
        </div>

        <button class="px-6 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-600 font-bold">
            Create Project
        </button>

    </form>

</div>

@include('layouts.dashboard-end')