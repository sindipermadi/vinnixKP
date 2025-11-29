<x-app-layout>
    {{-- TIDAK PAKAI <x-slot name="header"> --}}

    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- ================= TOP BAR: LOGO + SEARCH + HELP ================= --}}
            <div class="mb-8 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
                {{-- KIRI: HAMBURGER (MOBILE) + LOGO TEKS --}}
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

                    {{-- V WORKSHOP – Admin --}}
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP <span class="text-gray-500">– Admin</span>
                    </div>
                </div>

                {{-- TENGAH + KANAN: SEARCH + HELP --}}
                <div class="flex items-center gap-4 md:flex-1">
                    {{-- Search global admin --}}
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

                    {{-- Help (boleh arahkan ke halaman help admin) --}}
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

            @php
                /** @var \App\Models\User|null $admin */
                $admin = auth()->user();
                $today = \Carbon\Carbon::now()->translatedFormat('d F Y');
            @endphp

            {{-- OVERLAY MOBILE SAAT SIDEBAR BUKA --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- ================= SIDEBAR KIRI ================= --}}
                <aside
                    class="fixed inset-y-0 left-0 z-40 w-64 bg-blue-500 text-white
                           py-8 px-6 flex flex-col justify-between shadow-xl
                           rounded-r-3xl transform transition-transform duration-200
                           -translate-x-full
                           lg:static lg:translate-x-0 lg:rounded-3xl lg:h-auto"
                    :class="{ 'translate-x-0': sidebarOpen }"
                >
                    <div>
                        {{-- Logo --}}
                        <div class="flex items-center gap-2 mb-10">
                            <span class="text-2xl font-extrabold tracking-tight">
                                <span class="text-white">VINIX</span><span class="text-yellow-300">7</span>
                            </span>
                        </div>

                        {{-- Menu --}}
                        <nav class="space-y-3 text-sm">
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-full bg-white/20 font-semibold">
                                <span class="w-5 h-5">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                         fill="currentColor" class="w-5 h-5">
                                        <path d="M4 10a1 1 0 0 1 .4-.8l7-5a1 1 0 0 1 1.2 0l7 5a1 1 0 0 1 .4.8V19a1 1 0 0 1-1 1h-5v-5H10v5H5a1 1 0 0 1-1-1Z"/>
                                    </svg>
                                </span>
                                <span>Dashboard</span>
                            </a>

                            {{-- Mentoring admin --}}
                            <a href="{{ route('admin.mentoring.index') }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-full hover:bg-white/15">
                                <span class="w-5 h-5">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                         fill="currentColor" class="w-5 h-5">
                                        <path d="M5 5h14a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1h-4l-3 3-3-3H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
                                    </svg>
                                </span>
                                <span>Mentoring</span>
                            </a>

                            {{-- Jobs --}}
                            <a href="{{ route('admin.jobs.index') }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-full hover:bg-white/15">
                                <span class="w-5 h-5">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                         fill="currentColor" class="w-5 h-5">
                                        <path d="M9 4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1h3a2 2 0 0 1 2 2v3H2V7a2 2 0 0 1 2-2h3V4Zm2 1h2V4h-2v1Zm-9 7h20v6a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-6Z"/>
                                    </svg>
                                </span>
                                <span>Jobs</span>
                            </a>

                                        {{-- User Management --}}
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full hover:bg-white/15">
                <span class="w-5 h-5">
                    {{-- icon users --}}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M7 7a3 3 0 1 1 6 0 3 3 0 0 1-6 0Zm7.5 3a2.5 2.5 0 1 1 5 0 2.5 2.5 0 0 1-5 0ZM4 14a3 3 0 0 1 3-3h2a3 3 0 0 1 3 3v1H4v-1Zm9 1a3 3 0 0 1 3-3h1a3 3 0 0 1 3 3v1h-7v-1Z"/>
                    </svg>
                </span>
                <span>Users</span>
            </a>


                            {{-- Courses --}}
                            <a href="{{ route('admin.courses.index') }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-full hover:bg-white/15">
                                <span class="w-5 h-5">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                         fill="currentColor" class="w-5 h-5">
                                        <path d="M4 6a2 2 0 0 1 2-2h12v2H6v8h12v2H6a2 2 0 0 1-2-2V6Zm6 3h8v2h-8V9Z"/>
                                    </svg>
                                </span>
                                <span>Courses</span>
                            </a>

                            {{-- Forum Categories --}}
                            <a href="{{ route('admin.forum-categories.index') }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-full hover:bg-white/15">
                                <span class="w-5 h-5">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                         fill="currentColor" class="w-5 h-5">
                                        <path d="M4 4h16v4H4V4Zm0 6h10v4H4v-4Zm0 6h16v4H4v-4Z"/>
                                    </svg>
                                </span>
                                <span>Forum Categories</span>
                            </a>

                                        {{-- Profile --}}
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full hover:bg-white/15">
                <span class="w-5 h-5">
                    {{-- icon profile --}}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M12 3a4 4 0 1 1 0 8 4 4 0 0 1 0-8Zm0 10c4.418 0 8 2.239 8 5v1H4v-1c0-2.761 3.582-5 8-5Z"/>
                    </svg>
                </span>
                <span>Profile</span>
            </a>


                            {{-- Help Management --}}
                            @if (Route::has('admin.help.index'))
                                <a href="{{ route('admin.help.index') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-full hover:bg-white/15">
                                    <span class="w-5 h-5">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                             fill="currentColor" class="w-5 h-5">
                                            <path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2Zm1 15h-2v-2h2Zm1.07-5.25-.9.92A1.49 1.49 0 0 0 13 14h-2v-.5a3.07 3.07 0 0 1 .88-2.17l1.24-1.26A1.5 1.5 0 1 0 11 8H9a3 3 0 1 1 5.07 2.75Z"/>
                                        </svg>
                                    </span>
                                    <span>Help Management</span>
                                </a>
                            @endif
                        </nav>
                    </div>

                    {{-- Logout --}}
                    <div class="mt-8">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full flex items-center gap-3 px-3 py-2 rounded-full hover:bg-white/15 text-sm"
                            >
                                <span class="w-5 h-5">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                         fill="currentColor" class="w-5 h-5">
                                        <path d="M10 4a1 1 0 0 1 1 1v3h-2V6H5v12h4v-2h2v3a1 1 0 0 1-1 1H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h6Zm5.293 3.293L18.586 10H11v2h7.586l-3.293 2.707L16 16l5-4-5-4-.707.293Z"/>
                                    </svg>
                                </span>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </aside>

                {{-- ================= KONTEN KANAN ================= --}}
                <main class="flex-1 space-y-6">
                    {{-- HERO BANNER --}}
                    <section
                        class="w-full bg-gradient-to-r from-blue-500 to-blue-400 rounded-3xl text-white
                               p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg"
                    >
                        <div class="max-w-md">
                            <p class="text-xs opacity-80 mb-1">{{ $today }}</p>
                            <h2 class="text-xl md:text-2xl font-semibold mb-1">
                                Selamat datang kembali, Admin {{ $admin->name ?? 'Vinix7' }}!
                            </h2>
                            <p class="text-xs md:text-sm opacity-90">
                                Pantau aktivitas users, jobs, forum, dan bantuan dari dashboard admin.
                            </p>
                        </div>

                        <div class="flex items-center gap-4 bg-white/15 rounded-2xl px-4 py-3">
                            <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-xl text-blue-500">
                                🛠️
                            </div>
                            <div class="text-xs md:text-sm">
                                <p class="font-semibold">{{ $admin->email ?? 'admin@vinix7.test' }}</p>
                                <p class="text-xs opacity-80">Role: Admin</p>
                            </div>
                        </div>
                    </section>

{{-- ROW: STATISTIK --}}
<div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-6 gap-4">
    {{-- Total Users --}}
    <div class="bg-white rounded-3xl shadow-md p-5 flex flex-col justify-between">
        <div>
            <p class="text-xs text-gray-500 mb-1">Total Users</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</p>
            <p class="text-xs text-gray-400 mt-1">
                Admin: {{ $totalAdmins }} • Mentor: {{ $totalMentors }} • Student: {{ $totalStudents }}
            </p>
        </div>
        <a href="{{ route('admin.users.index') }}"
           class="mt-4 inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold self-start">
            View users
        </a>
    </div>

    {{-- Jobs --}}
    <div class="bg-white rounded-3xl shadow-md p-5 flex flex-col justify-between">
        <div>
            <p class="text-xs text-gray-500 mb-1">Jobs</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalJobs }}</p>
            <p class="text-xs text-gray-400 mt-1">
                Active: {{ $activeJobs }} • Closed: {{ $closedJobs }}
            </p>
        </div>
        <a href="{{ route('admin.jobs.index') }}"
           class="mt-4 inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold self-start">
            View jobs
        </a>
    </div>

    {{-- Courses --}}
    <div class="bg-white rounded-3xl shadow-md p-5 flex flex-col justify-between">
        <div>
            <p class="text-xs text-gray-500 mb-1">Courses</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalCourses }}</p>
            <p class="text-xs text-gray-400 mt-1">
                Active: {{ $activeCourses }} • Other: {{ $inactiveCourses }}
            </p>
        </div>
        <a href="{{ route('admin.courses.index') }}"
           class="mt-4 inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold self-start">
            Manage courses
        </a>
    </div>

    {{-- Lamaran Pending --}}
    <div class="bg-white rounded-3xl shadow-md p-5 flex flex-col justify-between">
        <div>
            <p class="text-xs text-gray-500 mb-1">Lamaran Pending</p>
            <p class="text-2xl font-bold text-gray-900">{{ $pendingApps }}</p>
            <p class="text-xs text-gray-400 mt-1">
                Reviewed: {{ $reviewedApps }} • Accepted: {{ $acceptedApps }} • Rejected: {{ $rejectedApps }}
            </p>
        </div>
        <a href="{{ route('admin.jobs.index') }}"
           class="mt-4 inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold self-start">
            Kelola lamaran
        </a>
    </div>

    {{-- Mentoring (BARU) --}}
    <div class="bg-white rounded-3xl shadow-md p-5 flex flex-col justify-between">
        <div>
            <p class="text-xs text-gray-500 mb-1">Mentoring</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalMentoringSessions }}</p>
            <p class="text-xs text-gray-400 mt-1">
                Today: {{ $todayMentoringSessions }} • Upcoming: {{ $upcomingMentoringSessions }}
            </p>
        </div>
        <a href="{{ route('admin.mentoring.index') }}"
           class="mt-4 inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold self-start">
            View mentoring
        </a>
    </div>

    {{-- Forum & Help --}}
    <div class="bg-white rounded-3xl shadow-md p-5 flex flex-col justify-between">
        <div>
            <p class="text-xs text-gray-500 mb-1">Forum & Help</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalThreads }}</p>
            <p class="text-xs text-gray-400 mt-1">
                Help articles: {{ $helpArticles }}
            </p>
        </div>
        <div class="mt-4 flex gap-2">
            <a href="{{ route('admin.forum-categories.index') }}"
               class="inline-flex px-3 py-1.5 rounded-full bg-blue-500 text-white text-[11px] font-semibold">
                Forum
            </a>
            <a href="{{ route('admin.help.index') }}"
               class="inline-flex px-3 py-1.5 rounded-full bg-white text-blue-600 border border-blue-200 text-[11px] font-semibold">
                Help
            </a>
        </div>
    </div>
</div>


                    {{-- ================= ROW 2: LATEST JOBS & APPLICATIONS ================= --}}
                    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Job Terbaru --}}
                        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
                            <div class="p-4 border-b">
                                <h3 class="font-semibold text-lg">Job Terbaru</h3>
                            </div>
                            <div class="p-4">
                                @forelse($latestJobs as $job)
                                    <div class="mb-3 pb-3 border-b last:border-b-0 last:pb-0">
                                        <div class="font-semibold text-sm">
                                            {{ $job->title }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $job->company ?? 'Perusahaan tidak diisi' }} •
                                            Status:
                                            <span class="font-medium">{{ ucfirst($job->status) }}</span>
                                        </div>
                                        <div class="text-xs text-gray-400 mt-1">
                                            Dibuat: {{ $job->created_at?->format('d M Y H:i') }}
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500">Belum ada job.</p>
                                @endforelse
                            </div>
                        </div>

                        {{-- Lamaran Terbaru --}}
                        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
                            <div class="p-4 border-b">
                                <h3 class="font-semibold text-lg">Lamaran Terbaru</h3>
                            </div>
                            <div class="p-4">
                                @forelse($latestApplications as $app)
                                    <div class="mb-3 pb-3 border-b last:border-b-0 last:pb-0">
                                        <div class="font-semibold text-sm">
                                            {{ $app->student->name ?? 'Student' }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Job: {{ $app->job->title ?? '-' }} •
                                            Status:
                                            <span class="font-medium">{{ ucfirst($app->status) }}</span>
                                        </div>
                                        <div class="text-xs text-gray-400 mt-1">
                                            {{ $app->created_at?->format('d M Y H:i') }}
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500">Belum ada lamaran.</p>
                                @endforelse
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
