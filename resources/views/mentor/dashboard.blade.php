<x-app-layout>
    {{-- TIDAK ADA <x-slot name="header"> DI SINI --}}

    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- ================= TOP BAR: LOGO + SEARCH (TENGAH) + HELP (KANAN) ================= --}}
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

                    {{-- V WORKSHOP – Mentor --}}
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP – Mentor
                    </div>
                </div>

                {{-- TENGAH + KANAN: SEARCH (flex-1, di tengah) + HELP DI UJUNG KANAN --}}
                <div class="flex items-center gap-4 md:flex-1">
                    {{-- Search global --}}
                    <form
                        method="GET"
                        action="{{ Route::has('mentor.help.index') ? route('mentor.help.index') : '#' }}"
                        class="flex-1"
                    >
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
                                placeholder="Cari data mentoring, jadwal, atau bantuan mentor..."
                            >
                        </div>
                    </form>

                    {{-- Help link --}}
                    <div class="whitespace-nowrap hidden sm:block">
                        @if (Route::has('mentor.help.index'))
                            <a href="{{ route('mentor.help.index') }}"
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
                /** @var \App\Models\User|null $mentor */
                $mentor = auth()->user();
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
                {{-- ================= SIDEBAR KIRI (PARTIAL) ================= --}}
                @include('mentor.partials.sidebar')

                {{-- ================= KONTEN KANAN ================= --}}
                <main class="flex-1 ml-0 lg:ml-0 space-y-4">
                    {{-- HERO BANNER --}}
                    <section
                        class="w-full bg-gradient-to-r from-blue-500 to-blue-400 rounded-3xl text-white
                               p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg"
                    >
                        <div class="max-w-md">
                            <p class="text-xs opacity-80 mb-1">{{ $today }}</p>
                            <h2 class="text-xl md:text-2xl font-semibold mb-1">
                                Selamat datang kembali, {{ $mentor->name ?? 'Mentor' }}!
                            </h2>
                            <p class="text-xs md:text-sm opacity-90">
                                Pantau jadwal mentoring, course, dan aktivitas mahasiswa dari dashboard mentor.
                            </p>
                        </div>

                        {{-- kartu profil mini di banner --}}
                        <div class="flex items-center gap-4 bg-white/15 rounded-2xl px-4 py-3">
                            <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-2xl text-blue-500">
                                🎓
                            </div>
                            <div class="text-xs md:text-sm">
                                <p class="font-semibold">{{ $mentor->email ?? '-' }}</p>
                                <p class="text-xs opacity-80">
                                    Role: Mentor
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- ROW STATISTIK ATAS --}}
                    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                        {{-- Total Mentoring --}}
                        <div class="bg-white rounded-3xl shadow-md p-5 flex flex-col justify-between">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Total Mentoring</p>
                                <p class="text-3xl font-bold text-blue-500">
                                    {{ $totalMentoring }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Jumlah sesi mentoring yang pernah kamu jalankan.
                                </p>
                            </div>
                            <a href="{{ Route::has('mentor.mentoring.index') ? route('mentor.mentoring.index') : '#' }}"
                               class="mt-4 inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold self-start">
                                Lihat mentoring
                            </a>
                        </div>

                        {{-- Sesi Mentoring Terdekat --}}
                        <div class="bg-white rounded-3xl shadow-md p-5 flex flex-col justify-between">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Sesi Terdekat</p>
                                @if($upcomingSession)
                                    <p class="text-sm font-semibold text-gray-800">
                                        {{ $upcomingSession->student->name ?? 'Mahasiswa' }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ \Carbon\Carbon::parse($upcomingSession->schedule_time)->translatedFormat('d F Y, H:i') }}
                                    </p>
                                @else
                                    <p class="text-xs text-gray-500">
                                        Belum ada sesi mentoring terdekat.
                                    </p>
                                @endif
                            </div>
                            <a href="{{ Route::has('mentor.schedule.index') ? route('mentor.schedule.index') : (Route::has('mentor.schedules.index') ? route('mentor.schedules.index') : '#') }}"
                               class="mt-4 inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold self-start">
                                Kelola jadwal
                            </a>
                        </div>

                        {{-- Slot Jadwal Mendatang --}}
                        <div class="bg-white rounded-3xl shadow-md p-5 flex flex-col justify-between">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Slot Jadwal Mendatang</p>
                                @if($upcomingSchedules->count())
                                    <p class="text-3xl font-bold text-blue-500">
                                        {{ $upcomingSchedules->count() }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Slot tersisa • Terdekat:
                                        {{ \Carbon\Carbon::parse($upcomingSchedules->first()->start_time)->translatedFormat('d F Y, H:i') }}
                                    </p>
                                @else
                                    <p class="text-xs text-gray-500">
                                        Belum ada slot jadwal yang dibuat.
                                    </p>
                                @endif
                            </div>
                            <a href="{{ Route::has('mentor.schedule.index') ? route('mentor.schedule.index') : (Route::has('mentor.schedules.index') ? route('mentor.schedules.index') : '#') }}"
                               class="mt-4 inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold self-start">
                                Atur slot
                            </a>
                        </div>

                        {{-- Courses & Students --}}
                        <div class="bg-white rounded-3xl shadow-md p-5 flex flex-col justify-between">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Courses & Students</p>
                                <p class="text-xl font-bold text-blue-500">
                                    {{ $totalCourses }} course • {{ $totalCourseStudents }} student
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Rekap course yang kamu ajar dan total student-nya.
                                </p>
                            </div>
                            <a href="{{ route('mentor.courses.index') }}"
                               class="mt-4 inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold self-start">
                                Kelola course
                            </a>
                        </div>
                    </section>

                    {{-- ROW: Sesi Hari Ini & Riwayat --}}
                    <section class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                        {{-- Sesi Mentoring Hari Ini --}}
                        <div class="bg-white rounded-3xl shadow-md p-6">
                            <h3 class="font-bold text-lg mb-3">Sesi Mentoring Hari Ini</h3>

                            @if($todaySessions->count())
                                <ul class="divide-y">
                                    @foreach($todaySessions as $session)
                                        <li class="py-2">
                                            <div class="flex justify-between">
                                                <div>
                                                    <div class="font-semibold">
                                                        {{ $session->student->name ?? 'Mahasiswa' }}
                                                    </div>
                                                    <div class="text-xs text-gray-500">
                                                        {{ \Carbon\Carbon::parse($session->schedule_time)->translatedFormat('H:i') }}
                                                    </div>
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    Status: {{ ucfirst($session->status ?? 'scheduled') }}
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-500 text-sm">Tidak ada sesi mentoring untuk hari ini.</p>
                            @endif
                        </div>

                        {{-- Riwayat Mentoring Terbaru --}}
                        <div class="bg-white rounded-3xl shadow-md p-6">
                            <h3 class="font-bold text-lg mb-3">Riwayat Mentoring Terbaru</h3>

                            @if($recentSessions->count())
                                <ul class="divide-y">
                                    @foreach($recentSessions as $session)
                                        <li class="py-2">
                                            <div class="font-semibold">
                                                {{ $session->student->name ?? 'Mahasiswa' }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ \Carbon\Carbon::parse($session->schedule_time)->translatedFormat('d F Y, H:i') }}
                                                • Status: {{ ucfirst($session->status ?? 'completed') }}
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-500 text-sm">Belum ada riwayat mentoring.</p>
                            @endif
                        </div>
                    </section>

                    {{-- Help Articles --}}
                    <section class="bg-white rounded-3xl shadow-md p-5">
                        <h3 class="text-sm font-semibold mb-3">Artikel Bantuan untuk Mentor</h3>

                        <ul class="list-disc ml-4 space-y-1">
                            @forelse($helpArticles as $article)
                                <li>
                                    <a href="{{ route('mentor.help.show', $article->id) }}"
                                       class="text-xs text-blue-600 hover:underline">
                                        {{ $article->title }}
                                    </a>
                                </li>
                            @empty
                                <li class="text-xs text-gray-500">
                                    Belum ada artikel bantuan.
                                </li>
                            @endforelse
                        </ul>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
