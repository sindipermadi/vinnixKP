{{-- resources/views/admin/jobs/edit.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- TOP BAR --}}
            <div class="mb-8 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
                <div class="flex items-center gap-3">
                    {{-- HAMBURGER (MOBILE) --}}
                    <button
                        type="button"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-blue-500 text-white shadow md:hidden"
                        @click="sidebarOpen = true"
                    >
                        <span class="sr-only">Open menu</span>
                        <span class="flex flex-col gap-0.5">
                            <span class="block w-5 h-0.5 bg-white rounded"></span>
                            <span class="block w-4 h-0.5 bg-white rounded"></span>
                            <span class="block w-5 h-0.5 bg-white rounded"></span>
                        </span>
                    </button>

                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP <span class="text-gray-500">– Admin</span>
                    </div>
                </div>

                <div class="flex items-center gap-4 md:flex-1">
                    {{-- SEARCH ke dashboard --}}
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="flex-1">
                        <div
                            class="flex items-center bg-white rounded-full px-5 py-2 shadow
                                   transition-all duration-200
                                   focus-within:ring-2 focus-within:ring-blue-300"
                        >
                            <svg class="w-4 h-4 text-gray-400 mr-3" xmlns="http://www.w3.org/2000/svg"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                            </svg>
                            <input
                                type="text"
                                name="q"
                                class="flex-1 bg-transparent border-none focus:ring-0 text-sm placeholder-gray-400"
                                placeholder="Cari data, job, atau bantuan admin..."
                            >
                        </div>
                    </form>

                    {{-- HELP LINK --}}
                    <div class="whitespace-nowrap hidden sm:block">
                        @if (Route::has('admin.help.index'))
                            <a href="{{ route('admin.help.index') }}"
                               class="text-xs md:text-sm font-semibold text-gray-800 hover:text-blue-600">
                                Help
                            </a>
                        @else
                            <span class="text-xs md:text-sm font-semibold text-gray-400">
                                Help
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- OVERLAY --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR --}}
                @include('admin.partials.sidebar')

                {{-- KONTEN --}}
                <main class="flex-1 space-y-5">
                    {{-- HEADER --}}
                    <section class="flex items-center justify-between gap-3">
                        <div>
                            <h1 class="text-xl md:text-2xl font-bold text-gray-900">
                                Edit Job #{{ $job->id }}
                            </h1>
                            <p class="text-xs md:text-sm text-gray-500">
                                Perbarui informasi lowongan kerja.
                            </p>
                        </div>
                        <a href="{{ route('admin.jobs.index') }}"
                           class="text-xs md:text-sm text-blue-600 hover:underline">
                            ← Kembali ke daftar Jobs
                        </a>
                    </section>

                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-800 text-sm rounded-2xl px-4 py-3">
                            <ul class="list-disc ml-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- FORM UPDATE JOB --}}
                    <section class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 md:p-6">
                        {{-- FORM UTAMA UNTUK UPDATE --}}
                        <form id="job-update-form" method="POST" action="{{ route('admin.jobs.update', $job) }}" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Title</label>
                                    <input
                                        type="text"
                                        name="title"
                                        value="{{ old('title', $job->title) }}"
                                        class="w-full border-gray-200 rounded-2xl text-sm focus:ring-blue-300 focus:border-blue-400"
                                        required
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Company</label>
                                    <input
                                        type="text"
                                        name="company"
                                        value="{{ old('company', $job->company) }}"
                                        class="w-full border-gray-200 rounded-2xl text-sm focus:ring-blue-300 focus:border-blue-400"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Location</label>
                                    <input
                                        type="text"
                                        name="location"
                                        value="{{ old('location', $job->location) }}"
                                        class="w-full border-gray-200 rounded-2xl text-sm focus:ring-blue-300 focus:border-blue-400"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Job Type</label>
                                    <select
                                        name="job_type"
                                        class="w-full border-gray-200 rounded-2xl text-sm focus:ring-blue-300 focus:border-blue-400"
                                        required
                                    >
                                        <option value="full_time" @selected(old('job_type', $job->job_type) === 'full_time')>Full Time</option>
                                        <option value="part_time" @selected(old('job_type', $job->job_type) === 'part_time')>Part Time</option>
                                        <option value="internship" @selected(old('job_type', $job->job_type) === 'internship')>Internship</option>
                                        <option value="freelance" @selected(old('job_type', $job->job_type) === 'freelance')>Freelance</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Level</label>
                                    <select
                                        name="level"
                                        class="w-full border-gray-200 rounded-2xl text-sm focus:ring-blue-300 focus:border-blue-400"
                                        required
                                    >
                                        <option value="junior" @selected(old('level', $job->level) === 'junior')>Junior</option>
                                        <option value="mid" @selected(old('level', $job->level) === 'mid')>Mid</option>
                                        <option value="senior" @selected(old('level', $job->level) === 'senior')>Senior</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Deadline</label>
                                    <input
                                        type="date"
                                        name="deadline"
                                        value="{{ old('deadline', optional($job->deadline)->format('Y-m-d')) }}"
                                        class="w-full border-gray-200 rounded-2xl text-sm focus:ring-blue-300 focus:border-blue-400"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Salary Min</label>
                                    <input
                                        type="number"
                                        name="salary_min"
                                        value="{{ old('salary_min', $job->salary_min) }}"
                                        class="w-full border-gray-200 rounded-2xl text-sm focus:ring-blue-300 focus:border-blue-400"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Salary Max</label>
                                    <input
                                        type="number"
                                        name="salary_max"
                                        value="{{ old('salary_max', $job->salary_max) }}"
                                        class="w-full border-gray-200 rounded-2xl text-sm focus:ring-blue-300 focus:border-blue-400"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status</label>
                                    <select
                                        name="status"
                                        class="w-full border-gray-200 rounded-2xl text-sm focus:ring-blue-300 focus:border-blue-400"
                                        required
                                    >
                                        <option value="active" @selected(old('status', $job->status) === 'active')>Active</option>
                                        <option value="closed" @selected(old('status', $job->status) === 'closed')>Closed</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Description</label>
                                <textarea
                                    name="description"
                                    rows="4"
                                    class="w-full border-gray-200 rounded-2xl text-sm focus:ring-blue-300 focus:border-blue-400 resize-y"
                                    required
                                >{{ old('description', $job->description) }}</textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Requirements</label>
                                <textarea
                                    name="requirements"
                                    rows="4"
                                    class="w-full border-gray-200 rounded-2xl text-sm focus:ring-blue-300 focus:border-blue-400 resize-y"
                                >{{ old('requirements', $job->requirements) }}</textarea>
                            </div>
                        </form>

                        {{-- BAR BAWAH: HAPUS + BATAL + UPDATE --}}
                        <div class="flex items-center justify-between gap-3 pt-4">
                            {{-- FORM HAPUS (TERPISAH) --}}
                            <form
                                action="{{ route('admin.jobs.destroy', $job) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus job ini?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="text-xs md:text-sm text-red-600 hover:underline"
                                >
                                    Hapus Job
                                </button>
                            </form>

                            <div class="flex items-center gap-3">
                                <a
                                    href="{{ route('admin.jobs.index') }}"
                                    class="text-xs md:text-sm text-gray-600 hover:underline"
                                >
                                    Batal
                                </a>
                                {{-- Tombol ini submit form UPDATE di atas --}}
                                <button
                                    type="submit"
                                    form="job-update-form"
                                    class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500 text-white text-xs md:text-sm font-semibold shadow hover:bg-blue-600"
                                >
                                    Update Job
                                </button>
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
