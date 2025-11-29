{{-- resources/views/student/dashboard.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- ================= TOP BAR ================= --}}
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

                    {{-- V WORKSHOP --}}
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP
                    </div>
                </div>

                {{-- TENGAH + KANAN: SEARCH (flex-1) + HELP --}}
                <div class="flex items-center gap-4 md:flex-1">
                    {{-- Search global (ngarah ke Help) --}}
                    <form
                        method="GET"
                        action="{{ route('student.help.index') }}"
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
                                placeholder="Cari materi, mentoring, atau bantuan..."
                            >
                        </div>
                    </form>

                    {{-- Help link --}}
                    <div class="whitespace-nowrap hidden sm:block">
                        @if (Route::has('student.help.index'))
                            <a href="{{ route('student.help.index') }}"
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
                /** @var \App\Models\User $user */
                $today = \Carbon\Carbon::now()->translatedFormat('d F Y');
            @endphp

            {{-- OVERLAY KETIKA SIDEBAR DIBUKA DI MOBILE --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- ================= SIDEBAR: PAKAI PARTIAL ================= --}}
                @include('student.partials.sidebar')

                {{-- ================= KONTEN KANAN ================= --}}
                <main class="flex-1 space-y-6 ml-0 lg:ml-0">
                    {{-- HERO BANNER --}}
                    <section
                        class="w-full bg-gradient-to-r from-blue-500 to-blue-400 rounded-3xl text-white
                               p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg"
                    >
                        <div class="max-w-md">
                            <p class="text-xs opacity-80 mb-1">{{ $today }}</p>
                            <h2 class="text-xl md:text-2xl font-semibold mb-1">
                                Selamat datang kembali, {{ $user->name }}!
                            </h2>
                            <p class="text-xs md:text-sm opacity-90">
                                Always stay updated in your student portal.
                            </p>
                        </div>

                        {{-- kartu profil mini di banner --}}
                        <div class="flex items-center gap-4 bg-white/15 rounded-2xl px-4 py-3">
                            <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-2xl text-blue-500">
                                🎓
                            </div>
                            <div class="text-xs md:text-sm">
                                <p class="font-semibold">{{ $user->name }}</p>
                                <p class="text-xs opacity-80">
                                    @if($user->city || $user->province)
                                        {{ $user->city }}{{ $user->city && $user->province ? ', ' : '' }}{{ $user->province }}
                                    @else
                                        Asal kota & provinsi belum diisi
                                    @endif
                                </p>

                                <div class="mt-2 flex gap-2">
                                    <a href="{{ route('profile.edit') }}"
                                       class="px-3 py-1 rounded-full bg-white/80 text-blue-600 text-[11px] font-semibold">
                                        Profile
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="px-3 py-1 rounded-full bg-blue-600 text-white text-[11px] font-semibold"
                                        >
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                        {{-- ========== KOLOM KIRI (Enrolled Courses / Mentoring) ========== --}}
                        <section class="xl:col-span-2 space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold">Enrolled Courses / Mentoring</h3>
                                <a href="{{ route('student.courses.index') }}" class="text-xs text-blue-600 hover:underline">
                                    See all
                                </a>
                            </div>

                            <div class="grid md:grid-cols-2 gap-4">
                                @forelse($enrolledCourses as $course)
                                    <div class="bg-white rounded-3xl shadow-md p-5 border border-blue-100 flex flex-col justify-between relative overflow-hidden">
                                        <div>
                                            <p class="text-xs text-gray-500 mb-1">Enrolled Course</p>
                                            <p class="text-lg font-bold text-blue-500 leading-snug">
                                                {{ $course->title }}
                                            </p>
                                            <p class="text-[11px] text-gray-500 mt-2 line-clamp-3">
                                                {{ \Illuminate\Support\Str::limit($course->description, 120) }}
                                            </p>
                                        </div>

                                        <div class="mt-4 flex items-center justify-between">
                                            <a href="{{ route('student.courses.show', $course->id) }}"
                                               class="inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold">
                                                View
                                            </a>
                                            @if($course->mentor)
                                                <div class="text-right text-[11px] text-gray-500">
                                                    <p class="font-semibold text-gray-700">
                                                        {{ $course->mentor->name }}
                                                    </p>
                                                    <p>Course instructor</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    {{-- Fallback kalau belum ada course: tampilkan total mentoring --}}
                                    <div class="bg-white rounded-3xl shadow-md p-5 border border-blue-100 flex flex-col justify-between">
                                        <div>
                                            <p class="text-xs text-gray-500 mb-1">Total Mentoring</p>
                                            <p class="text-3xl font-bold text-blue-500">
                                                {{ $totalMentoring ?? 0 }}
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                Jumlah sesi mentoring yang pernah kamu ikuti.
                                            </p>
                                        </div>
                                        <a href="{{ route('student.mentoring.index') }}"
                                           class="mt-4 inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold self-start">
                                            View detail
                                        </a>
                                    </div>
                                @endforelse

                                {{-- Kartu Lamaran Terbaru --}}
                                <div class="bg-white rounded-3xl shadow-md p-5 border border-blue-100 flex flex-col justify-between">
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Lamaran Terbaru</p>

                                        @if(isset($latestApplication) && $latestApplication)
                                            <p class="font-semibold text-sm">
                                                {{ $latestApplication->job->title ?? 'Job' }}
                                            </p>
                                            <p class="text-xs mt-1">
                                                Status:
                                                <span class="font-semibold capitalize">
                                                    {{ $latestApplication->status }}
                                                </span>
                                            </p>
                                        @else
                                            <p class="text-xs text-gray-500">
                                                Belum ada lamaran pekerjaan.
                                            </p>
                                        @endif
                                    </div>

                                    <a href="{{ route('student.jobs.applications') }}"
                                       class="mt-4 inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold self-start">
                                        Lihat lamaran
                                    </a>
                                </div>
                            </div>

                            {{-- Mentoring Terdekat --}}
                            <div class="bg-white rounded-3xl shadow-md p-5 flex flex-col md:flex-row md:items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold mb-1">Mentoring Terdekat</p>

                                    @if(isset($nextSchedule) && $nextSchedule)
                                        <p class="text-xs text-gray-600">
                                            {{ \Carbon\Carbon::parse($nextSchedule->schedule_time)->translatedFormat('l, d F Y - H:i') }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Mentor: {{ $nextSchedule->mentor->name ?? '-' }}
                                        </p>
                                    @else
                                        <p class="text-xs text-gray-500">
                                            Tidak ada jadwal mentoring terdekat.
                                        </p>
                                    @endif
                                </div>

                                <a href="{{ route('student.schedule.index') }}"
                                   class="inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold">
                                    Lihat jadwal
                                </a>
                            </div>
                        </section>

                        {{-- ========== KOLOM KANAN ========== --}}
                        <section class="space-y-4">
                            {{-- Course instructors --}}
                            <div class="bg-white rounded-3xl shadow-md p-5">
                                <h3 class="text-sm font-semibold mb-3">Course instructors</h3>

                                @if($courseInstructors->count())
                                    <div class="flex -space-x-3">
                                        @foreach($courseInstructors->take(3) as $instructor)
                                            <div class="w-12 h-12 rounded-full border-2 border-white bg-blue-100 flex items-center justify-center text-xs font-semibold text-blue-700">
                                                {{ \Illuminate\Support\Str::of($instructor->name)->split('/\s+/')->map(fn($p) => mb_substr($p,0,1))->implode('') }}
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-gray-500">
                                        Belum ada instructor karena kamu belum mengikuti course apapun.
                                    </p>
                                @endif
                            </div>

                            {{-- Daily notice (riwayat mentoring) --}}
                            <div class="bg-white rounded-3xl shadow-md p-5">
                                <h3 class="text-sm font-semibold mb-3">Daily notice</h3>

                                @if(isset($recentMentoring) && $recentMentoring)
                                    <p class="text-xs font-semibold mb-1">
                                        {{ $recentMentoring->topic ?? 'Mentoring terbaru' }}
                                    </p>
                                    <p class="text-[11px] text-gray-500 mb-2">
                                        {{ \Carbon\Carbon::parse($recentMentoring->schedule_time ?? $recentMentoring->created_at)->translatedFormat('d F Y, H:i') }}
                                    </p>
                                    <p class="text-[11px] text-gray-500">
                                        {{ \Illuminate\Support\Str::limit($recentMentoring->notes ?? 'Sesi mentoring terbaru telah selesai.', 120) }}
                                    </p>
                                @else
                                    <p class="text-xs text-gray-500">
                                        Belum ada riwayat mentoring.
                                    </p>
                                @endif
                            </div>

                            {{-- Artikel bantuan terbaru --}}
                            <div class="bg-white rounded-3xl shadow-md p-5">
                                <h3 class="text-sm font-semibold mb-3">Artikel Bantuan Terbaru</h3>

                                @if(isset($latestHelpArticle) && $latestHelpArticle)
                                    <p class="text-xs font-semibold mb-1">
                                        {{ $latestHelpArticle->title }}
                                    </p>
                                    <p class="text-[11px] text-gray-500 line-clamp-3 mb-2">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($latestHelpArticle->content), 120) }}
                                    </p>
                                    <a href="{{ route('student.help.show', $latestHelpArticle->id) }}"
                                       class="text-[11px] text-blue-600 hover:underline">
                                        Lihat selengkapnya
                                    </a>
                                @else
                                    <p class="text-xs text-gray-500">
                                        Belum ada artikel bantuan.
                                    </p>
                                @endif
                            </div>
                        </section>
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
