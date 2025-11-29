{{-- resources/views/admin/mentoring/index.blade.php --}}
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
                    {{-- Search global admin (boleh pakai untuk filter cepat) --}}
                    <form method="GET" action="{{ route('admin.mentoring.index') }}" class="flex-1">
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
                                value="{{ request('q') }}"
                                class="flex-1 bg-transparent border-none focus:ring-0 text-sm placeholder-gray-400"
                                placeholder="Cari berdasarkan student, mentor, atau topic..."
                            >
                        </div>
                    </form>

                    {{-- Help --}}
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
                {{-- ================= SIDEBAR KIRI (PARTIAL) ================= --}}
                @include('admin.partials.sidebar')

                {{-- ================= KONTEN KANAN ================= --}}
                <main class="flex-1 space-y-6">
                    {{-- HEADER / TITLE HALAMAN --}}
                    <section class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h1 class="text-xl md:text-2xl font-semibold text-gray-900">
                                Mentoring Sessions
                            </h1>
                            <p class="text-xs md:text-sm text-gray-500">
                                Rekap semua sesi mentoring antara student dan mentor. Dapat di‑download sebagai PDF atau dicetak.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('admin.mentoring.print') }}" target="_blank"
                               class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-blue-200 bg-white text-xs font-semibold text-blue-600 hover:bg-blue-50">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                     fill="currentColor" class="w-4 h-4">
                                    <path d="M6 3a2 2 0 0 0-2 2v3h2V5h12v3h2V5a2 2 0 0 0-2-2H6Zm0 8a2 2 0 0 0-2 2v5h4v3h8v-3h4v-5a2 2 0 0 0-2-2H6Zm4 7v3h4v-3h-4Z"/>
                                </svg>
                                Print (HTML)
                            </a>

                            <a href="{{ route('admin.mentoring.pdf') }}"
                               class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold hover:bg-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                     fill="currentColor" class="w-4 h-4">
                                    <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h7.172A4 4 0 0 0 17 21.172L21.172 17A4 4 0 0 0 22 14.828V4a2 2 0 0 0-2-2H6Zm0 2h12v9h-3a3 3 0 0 0-3 3v3H6V4Zm9 11h2v2h2v2h-2v2h-2v-2h-2v-2h2v-2Z"/>
                                </svg>
                                Download PDF
                            </a>
                        </div>
                    </section>

                    {{-- CARD TABEL MENTORING --}}
                    <section class="bg-white rounded-3xl shadow-md border border-gray-100 p-5">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-3">
                            <div class="text-xs text-gray-500">
                                Total sesi: <span class="font-semibold text-gray-800">{{ $sessions->count() }}</span>
                            </div>
                            {{-- kalau nanti mau tambah filter status/tanggal, bisa taruh di sini --}}
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-xs md:text-sm">
                                <thead>
                                    <tr class="border-b text-[11px] md:text-xs text-gray-500 uppercase tracking-wide">
                                        <th class="py-2 pr-4 text-left">ID</th>
                                        <th class="py-2 pr-4 text-left">Student</th>
                                        <th class="py-2 pr-4 text-left">Mentor</th>
                                        <th class="py-2 pr-4 text-left">Goal</th>
                                        <th class="py-2 pr-4 text-left">Topic</th>
                                        <th class="py-2 pr-4 text-left">Scheduled At</th>
                                        <th class="py-2 pr-4 text-left">Status</th>
                                        <th class="py-2 pr-4 text-left">Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($sessions as $session)
                                        <tr class="border-b last:border-0 hover:bg-gray-50">
                                            <td class="py-2 pr-4 align-top text-gray-700">
                                                {{ $session->id }}
                                            </td>
                                            <td class="py-2 pr-4 align-top">
                                                <div class="font-semibold text-gray-800">
                                                    {{ $session->student?->name ?? '-' }}
                                                </div>
                                                <div class="text-[11px] text-gray-400">
                                                    {{ $session->student?->email ?? '' }}
                                                </div>
                                            </td>
                                            <td class="py-2 pr-4 align-top">
                                                <div class="font-semibold text-gray-800">
                                                    {{ $session->mentor?->name ?? '-' }}
                                                </div>
                                                <div class="text-[11px] text-gray-400">
                                                    {{ $session->mentor?->email ?? '' }}
                                                </div>
                                            </td>
                                            <td class="py-2 pr-4 align-top text-gray-700">
                                                {{ $session->goal }}
                                            </td>
                                            <td class="py-2 pr-4 align-top text-gray-700">
                                                {{ $session->topic }}
                                            </td>
                                            <td class="py-2 pr-4 align-top text-gray-700">
                                                {{ optional($session->scheduled_at)->format('d-m-Y H:i') }}
                                            </td>
                                            <td class="py-2 pr-4 align-top">
                                                @php
                                                    $status = $session->status;
                                                @endphp
                                                <span class="inline-flex px-3 py-0.5 rounded-full text-[11px] font-semibold
                                                    @if($status === 'completed')
                                                        bg-green-50 text-green-700
                                                    @elseif($status === 'canceled')
                                                        bg-red-50 text-red-700
                                                    @elseif($status === 'approved')
                                                        bg-blue-50 text-blue-700
                                                    @else
                                                        bg-gray-100 text-gray-600
                                                    @endif
                                                ">
                                                    {{ ucfirst($status) }}
                                                </span>
                                            </td>
                                            <td class="py-2 pr-4 align-top text-gray-600 text-[11px] md:text-xs">
                                                {{ $session->notes ?: '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="py-4 text-center text-xs text-gray-500">
                                                Belum ada sesi mentoring.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
