<x-app-layout>
    {{-- Mentoring page ikut keluarga layout dashboard student --}}
    <div class="py-1 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- ================= TOP BAR: LOGO + SEARCH (TENGAH) + HELP (KANAN) ================= --}}
            <div class="mb-3 space-y-2 md:space-y-0 md:flex md:items-center md:justify-between md:gap-4">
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

                {{-- TENGAH + KANAN: SEARCH (flex-1, di tengah) + HELP DI UJUNG KANAN --}}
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
                                placeholder="Cari data mentoring, jadwal, atau bantuan mentor..."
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
                {{-- ================= SIDEBAR KIRI: gunakan partial yang sama seperti Forum ================= --}}
                @include('student.partials.sidebar')

                {{-- ================= KONTEN KANAN ================= --}}
                <main class="flex-1 space-y-6 ml-0 lg:ml-0">
                    {{-- FLASH MESSAGE --}}
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-2xl">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- HEADER MENTORING --}}
                    <section class="space-y-1">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                            Mentoring
                        </h1>
                        <p class="text-sm text-gray-500">
                            Pilih tujuanmu dan temukan mentor yang cocok. Atur goal, topik, dan waktu mentoring di sini.
                        </p>
                    </section>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">
                        {{-- ========== KIRI: FORM SET MENTORING GOAL ========== --}}
                        <section class="lg:col-span-2">
                            <div class="bg-white rounded-3xl shadow-md p-4 md:p-5 border border-blue-100">
                                <h2 class="text-sm md:text-base font-semibold text-gray-900 mb-1">
                                    Set Mentoring Goal
                                </h2>
                                <p class="text-[11px] md:text-xs text-gray-500 mb-3">
                                    Pilih tujuan mentoring, topik yang ingin dibahas, lalu pilih mentor dan waktu yang kamu inginkan.
                                </p>

                                <form method="POST" action="{{ route('student.mentoring.store') }}" class="space-y-4">
                                    @csrf

                                    {{-- Goal --}}
                                    <div>
                                        <p class="text-[11px] font-semibold text-gray-600 mb-1.5">Goal</p>
                                        <div class="grid grid-cols-2 gap-1.5 md:gap-2">
                                            @php
                                                $goals = [
                                                    'Siap Kerja',
                                                    'Skripsi / Tugas Akhir',
                                                    'Review CV / Portofolio',
                                                    'Pengembangan Skill Teknis',
                                                ];
                                            @endphp

                                            @foreach($goals as $goal)
                                                <label class="relative">
                                                    <input
                                                        type="radio"
                                                        name="goal"
                                                        value="{{ $goal }}"
                                                        class="peer sr-only"
                                                        @checked(old('goal') === $goal)
                                                    >
                                                    <div
                                                        class="w-full text-xs md:text-sm text-center rounded-full border border-blue-200 px-3 py-1.5 cursor-pointer select-none
                                                               peer-checked:bg-blue-500 peer-checked:text-white
                                                               peer-checked:border-blue-500
                                                               hover:bg-blue-50"
                                                    >
                                                        {{ $goal }}
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('goal')
                                            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Topic --}}
                                    <div>
                                        <p class="text-[11px] font-semibold text-gray-600 mb-1.5">Topic</p>

                                        <div class="grid grid-cols-2 gap-1.5 md:gap-2 mb-2">
                                            @php
                                                $topics = [
                                                    'Front End Development',
                                                    'Data Analyst',
                                                    'UI/UX Design',
                                                    'Product Management',
                                                ];
                                            @endphp

                                            @foreach($topics as $topic)
                                                <label class="relative">
                                                    <input
                                                        type="radio"
                                                        name="topic"
                                                        value="{{ $topic }}"
                                                        class="peer sr-only"
                                                        @checked(old('topic') === $topic)
                                                    >
                                                    <div
                                                        class="w-full text-xs md:text-sm text-center rounded-full border border-blue-200 px-3 py-1.5 cursor-pointer select-none
                                                               flex items-center justify-center gap-1
                                                               peer-checked:bg-blue-500 peer-checked:text-white
                                                               peer-checked:border-blue-500
                                                               hover:bg-blue-50"
                                                    >
                                                        <span class="text-sm leading-none">+</span>
                                                        <span class="truncate">{{ $topic }}</span>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>

                                        {{-- Custom topic --}}
                                        <input
                                            type="text"
                                            name="topic_custom"
                                            class="w-full rounded-full border-gray-200 text-[11px] md:text-xs
                                                   focus:ring-blue-300 focus:border-blue-400 h-8 px-3"
                                            placeholder="Atau tulis topik sendiri (opsional)..."
                                            value="{{ old('topic_custom') }}"
                                        >
                                        <p class="text-[10px] text-gray-400 mt-0.5">
                                            Kalau diisi, sistem akan pakai topik custom ini.
                                        </p>
                                    </div>

                                    {{-- Time Preference --}}
                                    <div>
                                        <p class="text-[11px] font-semibold text-gray-600 mb-1.5">Time Preference</p>
                                        <div class="bg-blue-50 rounded-2xl px-3 py-2.5 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                                            <div>
                                                <p class="text-[10px] text-gray-500 mb-0.5">Tanggal & waktu yang kamu inginkan</p>
                                                <input
                                                    type="datetime-local"
                                                    name="scheduled_at"
                                                    class="rounded-xl border-gray-200 text-[11px] md:text-xs
                                                           focus:ring-blue-300 focus:border-blue-400 h-8 px-2.5"
                                                    value="{{ old('scheduled_at') }}"
                                                >
                                            </div>
                                            <p class="text-[10px] text-gray-400 max-w-[220px] md:text-right">
                                                Jadwal masih bisa disesuaikan lagi dengan mentor.
                                            </p>
                                        </div>
                                        @error('scheduled_at')
                                            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Mentor --}}
                                    <div>
                                        <p class="text-[11px] font-semibold text-gray-600 mb-1.5">Pilih Mentor</p>
                                        <select
                                            name="mentor_id"
                                            class="w-full rounded-full border-gray-200 text-[11px] md:text-xs
                                                   focus:ring-blue-300 focus:border-blue-400 h-8 px-3"
                                        >
                                            <option value="">-- Pilih salah satu mentor --</option>
                                            @foreach($mentors as $mentor)
                                                <option value="{{ $mentor->id }}" @selected(old('mentor_id') == $mentor->id)>
                                                    {{ $mentor->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('mentor_id')
                                            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="pt-1">
                                        <button
                                            type="submit"
                                            class="w-full md:w-auto px-5 py-2 rounded-full bg-blue-500 text-white text-xs font-semibold shadow
                                                   hover:bg-blue-600 transition-colors"
                                        >
                                            Temukan Mentor
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </section>

                        {{-- ========== KANAN: AVAILABLE MENTORS + YOUR SESSIONS + RIWAYAT ========== --}}
                        <section class="space-y-4">
                            {{-- Available Mentors --}}
                            <div class="bg-white rounded-3xl shadow-md p-4 border border-blue-100">
                                <h3 class="text-sm font-semibold text-blue-600 mb-2">Available Mentors</h3>

                                @if($mentors->count())
                                    <div class="space-y-3">
                                        @foreach($mentors->take(3) as $mentor)
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-[11px] font-semibold text-blue-700">
                                                    {{ \Illuminate\Support\Str::of($mentor->name)->split('/\s+/')->map(fn($p) => mb_substr($p,0,1))->implode('') }}
                                                </div>
                                                <div class="flex-1">
                                                    <p class="text-sm font-semibold text-gray-800">
                                                        {{ $mentor->name }}
                                                    </p>
                                                    <p class="text-[11px] text-gray-500">
                                                        Mentor VINIX7 • Siap bantu kamu berkembang.
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="mt-3">
                                        <a href="{{ route('student.schedule.index') }}"
                                           class="inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold">
                                            Lihat jadwal mentor
                                        </a>
                                    </div>
                                @else
                                    <p class="text-xs text-gray-500">
                                        Belum ada mentor yang tersedia.
                                    </p>
                                @endif
                            </div>

                            {{-- Your Sessions --}}
                            <div class="bg-white rounded-3xl shadow-md p-4 border border-blue-100">
                                <h3 class="text-sm font-semibold mb-2">Your Sessions</h3>

                                @if($upcomingSession)
                                    <div class="flex items-start gap-3">
                                        <div class="w-9 h-9 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs">
                                            ▶
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-semibold">
                                                {{ $upcomingSession->mentor?->name ?? 'Mentor' }}
                                                <span class="ml-1 text-[11px] text-blue-600 font-semibold">
                                                    • Upcoming
                                                </span>
                                            </p>
                                            <p class="text-[11px] text-gray-500 mt-1">
                                                Goal: {{ $upcomingSession->goal }} • Topic: {{ $upcomingSession->topic }}
                                            </p>
                                            <p class="text-[11px] text-gray-500 mt-1">
                                                {{ \Carbon\Carbon::parse($upcomingSession->scheduled_at)->translatedFormat('l, d F Y • H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-xs text-gray-500">
                                        Belum ada sesi mentoring yang terjadwal. Buat request baru di sebelah kiri.
                                    </p>
                                @endif

                                <div class="mt-3">
                                    <a href="{{ route('student.schedule.index') }}"
                                       class="inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold">
                                        Lihat semua jadwal
                                    </a>
                                </div>
                            </div>

                            {{-- Riwayat Mentoring Kamu --}}
                            <div class="bg-white rounded-3xl shadow-md p-4 border border-blue-100">
                                <h3 class="text-sm font-semibold mb-2">Riwayat Mentoring Kamu</h3>

                                @if($sessions->count())
                                    <div class="space-y-2 max-h-48 overflow-y-auto">
                                        @foreach($sessions as $session)
                                            <div class="flex items-start justify-between text-[11px] md:text-xs py-1.5 border-b last:border-b-0">
                                                <div class="flex-1 pr-2">
                                                    <p class="font-semibold text-gray-808">
                                                        {{ $session->mentor?->name ?? 'Mentor' }}
                                                        <span class="ml-1 text-[10px] text-gray-400">
                                                            • {{ $session->goal }}
                                                        </span>
                                                    </p>
                                                    <p class="text-[10px] text-gray-500">
                                                        {{ $session->topic }}
                                                    </p>
                                                </div>
                                                <div class="text-right text-[10px] text-gray-500">
                                                    <p>
                                                        {{ $session->scheduled_at
                                                            ? \Carbon\Carbon::parse($session->scheduled_at)->translatedFormat('d M Y, H:i')
                                                            : '-' }}
                                                    </p>
                                                    <p class="mt-1">
                                                        Status:
                                                        <span class="font-semibold capitalize">
                                                            {{ $session->status }}
                                                        </span>
                                                    </p>
                                                    <div class="mt-1 flex justify-end">
                                                        <a
                                                            href="{{ route('student.mentoring.show', $session) }}"
                                                            class="px-3 py-1 rounded-full text-[10px] md:text-xs font-semibold
                                                                   bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors"
                                                        >
                                                            Lihat detail
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-gray-500">
                                        Belum ada sesi mentoring yang pernah kamu ikuti.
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
