{{-- resources/views/profile/edit.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false, showEdit: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            @php
                /** @var \App\Models\User $user */
                $user = auth()->user();
                $role = $user->role ?? 'student';
            @endphp

            {{-- ================= TOP BAR ================= --}}
            @if ($role === 'admin')
                {{-- Top bar versi ADMIN (sama style dengan halaman admin lain) --}}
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
                        {{-- Search global admin (ke dashboard) --}}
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

                        {{-- Help admin --}}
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
            @else
                {{-- Top bar versi STUDENT / MENTOR (seperti sebelumnya) --}}
                <div class="mb-4 flex items-center justify-between gap-4">
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP
                    </div>

                    @php
                        $helpIndexRoute = $role === 'student'
                            ? 'student.help.index'
                            : ($role === 'mentor'
                                ? 'mentor.help.index'
                                : 'student.help.index');
                    @endphp

                    {{-- Search bar global (menuju help center) --}}
                    <div class="hidden md:flex items-center gap-3">
                        <form
                            method="GET"
                            action="{{ route($helpIndexRoute) }}"
                            class="relative w-72 lg:w-96"
                        >
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2"
                                     class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                                </svg>
                            </span>
                            <input
                                type="text"
                                name="q"
                                class="w-full rounded-full bg-white shadow-sm border border-gray-100 pl-10 pr-4 py-2 text-xs text-gray-700 focus:ring-2 focus:ring-blue-400 focus:border-blue-400"
                                placeholder="Cari bantuan, contoh: tidak bisa login..."
                            >
                        </form>

                        <a href="{{ route($helpIndexRoute) }}" class="text-xs md:text-sm text-blue-600 hover:underline">
                            Help Center
                        </a>
                    </div>

                    {{-- Tombol menu mobile (sidebar) --}}
                    <button
                        type="button"
                        class="inline-flex md:hidden items-center justify-center w-9 h-9 rounded-full bg-blue-500 text-white shadow"
                        @click="sidebarOpen = true"
                    >
                        <span class="sr-only">Open menu</span>
                        <span class="flex flex-col gap-0.5">
                            <span class="block w-5 h-0.5 bg-white rounded"></span>
                            <span class="block w-4 h-0.5 bg-white rounded"></span>
                            <span class="block w-5 h-0.5 bg-white rounded"></span>
                        </span>
                    </button>
                </div>
            @endif

            {{-- OVERLAY untuk sidebar di mobile --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- ================= SIDEBAR SESUAI ROLE ================= --}}
                @if ($role === 'admin')
                    @include('admin.partials.sidebar')
                @elseif ($role === 'student')
                    @include('student.partials.sidebar')
                @elseif ($role === 'mentor')
                    @include('mentor.partials.sidebar')
                @endif

                {{-- ================= MAIN CONTENT ================= --}}
                <main class="flex-1 ml-0 lg:ml-0">
                    {{-- JUDUL HALAMAN --}}
                    <section class="mb-3">
                        <h1 class="text-2xl font-bold text-gray-900">
                            Profile
                        </h1>
                        <p class="text-sm text-gray-500">
                            Lihat dan perbarui informasi akunmu di sini.
                        </p>
                    </section>

                    {{-- KARTU UTAMA --}}
                    <section
                        class="bg-white rounded-3xl shadow-md border border-blue-100 p-4 md:p-6 h-[calc(100vh-150px)] flex flex-col"
                    >
                        {{-- AREA SCROLLABLE DI DALAM KARTU --}}
                        <div class="flex-1 overflow-y-auto pr-1 space-y-5">

                            {{-- PROFILE CARD --}}
                            <div class="bg-[#e3f0ff] rounded-3xl px-5 py-4 md:px-7 md:py-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                {{-- kiri: avatar + nama --}}
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-full bg-blue-500 text-white flex items-center justify-center text-lg font-semibold">
                                        {{ \Illuminate\Support\Str::of($user->name)->split('/\s+/')->map(fn($p) => mb_substr($p,0,1))->implode('') }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm md:text-base">
                                            {{ $user->name }}
                                        </p>
                                        <p class="text-xs text-gray-600">
                                            {{ $user->email }}
                                        </p>
                                    </div>
                                </div>

                                {{-- kanan: info singkat --}}
                                <div class="flex-1 grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-3 text-[11px] md:text-xs">
                                    <div class="bg-white rounded-xl px-3 py-2">
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wide">Role</p>
                                        <p class="font-semibold text-gray-800">{{ ucfirst($user->role) }}</p>
                                    </div>
                                    <div class="bg-white rounded-xl px-3 py-2">
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wide">Status</p>
                                        <p class="font-semibold text-gray-800">{{ $user->status ?? '-' }}</p>
                                    </div>
                                    <div class="bg-white rounded-xl px-3 py-2">
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wide">Kota</p>
                                        <p class="font-semibold text-gray-800">{{ $user->city ?? '-' }}</p>
                                    </div>
                                    <div class="bg-white rounded-xl px-3 py-2">
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wide">Provinsi</p>
                                        <p class="font-semibold text-gray-800">{{ $user->province ?? '-' }}</p>
                                    </div>
                                    <div class="bg-white rounded-xl px-3 py-2">
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wide">Phone</p>
                                        <p class="font-semibold text-gray-800">{{ $user->phone ?? '-' }}</p>
                                    </div>
                                    <div class="bg-white rounded-xl px-3 py-2">
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wide">Bio Singkat</p>
                                        <p class="font-semibold text-gray-800 line-clamp-2">
                                            {{ $user->headline ?: '-' }}
                                        </p>
                                    </div>
                                </div>

                                {{-- tombol edit --}}
                                <div class="flex md:block">
                                    <button
                                        type="button"
                                        class="ml-auto md:ml-0 px-4 py-2 rounded-full bg-blue-500 text-white text-xs font-semibold shadow hover:bg-blue-600"
                                        @click="
                                            showEdit = true;
                                            $nextTick(() => {
                                                const el = document.getElementById('edit-profile-form');
                                                if (el) {
                                                    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                                }
                                            });
                                        "
                                    >
                                        Edit
                                    </button>
                                </div>
                            </div>

                            {{-- GRID: ABOUT & MENTORING --}}
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                {{-- ABOUT ME & SKILLS --}}
                                <div class="bg-white border border-blue-100 rounded-3xl px-5 py-4 shadow-sm">
                                    <h2 class="text-sm md:text-base font-semibold text-blue-700 mb-1">
                                        About Me &amp; Skills
                                    </h2>
                                    <p class="text-[11px] md:text-xs text-gray-500 mb-3">
                                        Tulis sedikit tentang dirimu, minat, dan skill yang kamu miliki di bagian Bio pada form Edit Profile.
                                    </p>

                                    @if($user->bio)
                                        <p class="text-xs text-gray-700 leading-relaxed whitespace-pre-line">
                                            {{ $user->bio }}
                                        </p>
                                    @else
                                        <p class="text-xs text-gray-400 italic">
                                            Belum ada bio. Klik tombol Edit untuk mengisi bio kamu.
                                        </p>
                                    @endif
                                </div>

                                {{-- MENTORING HISTORY (dummy jika belum ada relasi) --}}
                                <div class="bg-white border border-blue-100 rounded-3xl px-5 py-4 shadow-sm">
                                    <h2 class="text-sm md:text-base font-semibold text-blue-700 mb-1">
                                        Mentoring History
                                    </h2>
                                    <p class="text-[11px] md:text-xs text-gray-500 mb-3">
                                        Ringkasan aktivitas mentoring terbaru kamu.
                                    </p>

                                    @php
                                        $sessions = method_exists($user, 'mentoringSessionsAsStudent')
                                            ? $user->mentoringSessionsAsStudent()->latest()->take(3)->get()
                                            : collect();
                                    @endphp

                                    @if($sessions->count())
                                        <div class="space-y-2">
                                            @foreach($sessions as $session)
                                                <div class="flex items-start justify-between gap-2 text-xs border-b border-gray-100 pb-2 last:border-0 last:pb-0">
                                                    <div>
                                                        <p class="font-semibold text-gray-800">
                                                            {{ $session->topic ?? 'Sesi Mentoring' }}
                                                        </p>
                                                        <p class="text-[11px] text-gray-500">
                                                            with {{ $session->mentor?->name ?? 'Mentor' }}
                                                        </p>
                                                    </div>
                                                    <p class="text-[10px] text-gray-400 whitespace-nowrap">
                                                        {{ optional($session->scheduled_at ?? $session->created_at)->format('d M Y') }}
                                                    </p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-xs text-gray-400 italic">
                                            Belum ada riwayat mentoring yang tercatat.
                                        </p>
                                    @endif
                                </div>
                            </div>

                            {{-- FORM EDIT (PROFILE + PASSWORD) --}}
                            <div
                                id="edit-profile-form"
                                x-show="showEdit"
                                x-transition
                                class="mt-2 border-t border-gray-100 pt-4"
                            >
                                <div class="flex items-center justify-between mb-3">
                                    <h2 class="text-sm md:text-base font-semibold text-gray-900">
                                        Edit Profile &amp; Password
                                    </h2>
                                    <button
                                        type="button"
                                        class="text-xs text-gray-500 hover:text-gray-700"
                                        @click="showEdit = false"
                                    >
                                        Tutup
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                                    {{-- Update Profile (2 kolom kiri) --}}
                                    <div class="lg:col-span-2 bg-gray-50 rounded-2xl p-4 border border-gray-100">
                                        @include('profile.partials.update-profile-information-form')
                                    </div>

                                    {{-- Update Password (1 kolom kanan) --}}
                                    <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                                        @include('profile.partials.update-password-form')
                                    </div>
                                </div>
                            </div>

                            {{-- DELETE ACCOUNT --}}
                            <div class="bg-white border border-red-100 rounded-3xl px-5 py-4 shadow-sm">
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
