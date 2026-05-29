@include('layouts.dashboard-start', ['title' => 'Submit Complaint'])

<div class="max-w-5xl mx-auto space-y-8">

    <div>
        <h1 class="text-4xl font-bold">
            Submit Complaint
        </h1>

        <p class="text-slate-400 mt-2">
            Report an issue privately to the admin team. Your complaint will not be visible publicly.
        </p>
    </div>

    @if($errors->any())
        <div class="bg-red-600 border border-red-500 rounded-2xl p-5 shadow-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 bg-slate-900 border border-white/10 rounded-3xl p-8 shadow-xl">

            <form method="POST" action="/complaints/store" class="space-y-6">
                @csrf

                <div>
                    <label class="block mb-2 text-slate-300">
                        Complaint Category
                    </label>

                    <select name="category"
                            required
                            class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">

                        <option value="">Select Issue Type</option>
                        <option value="Payment Issue">Payment Issue</option>
                        <option value="Project Dispute">Project Dispute</option>
                        <option value="Chat Misuse">Chat Misuse</option>
                        <option value="Fake Profile">Fake Profile</option>
                        <option value="Delay / Missed Deadline">Delay / Missed Deadline</option>
                        <option value="Unprofessional Behaviour">Unprofessional Behaviour</option>
                        <option value="Technical Issue">Technical Issue</option>
                        <option value="Other">Other</option>

                    </select>
                </div>

                <div>
                    <label class="block mb-2 text-slate-300">
                        Related User Optional
                    </label>

                    <select name="against_user_id"
                            class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">

                        <option value="">No specific user</option>

                        @foreach($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }} — {{ ucfirst($user->role) }} — {{ $user->email }}
                            </option>
                        @endforeach

                    </select>

                    <p class="text-xs text-slate-500 mt-2">
                        Select a freelancer/client only if this complaint is about a specific person.
                    </p>
                </div>

                <div>
                    <label class="block mb-2 text-slate-300">
                        Subject
                    </label>

                    <input type="text"
                           name="subject"
                           value="{{ old('subject') }}"
                           required
                           maxlength="255"
                           placeholder="Short title for your complaint"
                           class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">
                </div>

                <div>
                    <label class="block mb-2 text-slate-300">
                        Complaint Details
                    </label>

                    <textarea name="message"
                              rows="8"
                              required
                              maxlength="5000"
                              placeholder="Explain the issue clearly..."
                              class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-white">{{ old('message') }}</textarea>

                    <p class="text-xs text-slate-500 mt-2">
                        Minimum 10 characters. Include project, invoice, payment, or chat details if relevant.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 px-8 py-4 rounded-2xl font-bold shadow-xl transition">
                        Submit Complaint
                    </button>

                    <a href="/complaints"
                       class="text-center bg-slate-800 hover:bg-slate-700 px-8 py-4 rounded-2xl font-bold transition">
                        View My Complaints
                    </a>
                </div>

            </form>

        </div>

        <div class="space-y-6">

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">
                <h2 class="text-2xl font-bold mb-4">
                    Private Support
                </h2>

                <p class="text-slate-400 leading-7">
                    Complaints are visible only to you and admin. Admin can review and update the status.
                </p>
            </div>

            <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 shadow-xl">
                <h2 class="text-2xl font-bold mb-4">
                    Status Types
                </h2>

                <div class="space-y-3 text-sm">
                    <p><span class="text-yellow-400 font-bold">Open</span> — Submitted</p>
                    <p><span class="text-indigo-400 font-bold">Reviewing</span> — Admin checking</p>
                    <p><span class="text-green-400 font-bold">Resolved</span> — Solved</p>
                    <p><span class="text-slate-400 font-bold">Closed</span> — Finished</p>
                </div>
            </div>

        </div>

    </div>

</div>

@include('layouts.dashboard-end')