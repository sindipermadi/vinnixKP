{{-- resources/views/student/schedule/book.blade.php --}}
<x-app-layout>
    <div class="py-4 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- TOP BAR --}}
            <div class="mb-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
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
                        V WORKSHOP
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-3">
                    <form
                        method="GET"
                        action="{{ route('student.help.index') }}"
                        class="relative w-64 lg:w-96"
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
                            class="w-full pl-10 pr-4 py-2 rounded-full bg-white shadow-sm border border-gray-100 text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400"
                            placeholder="Cari bantuan, contoh: tidak bisa login..."
                        >
                    </form>

                    <a
                        href="{{ route('student.help.index') }}"
                        class="text-xs md:text-sm text-blue-600 hover:underline"
                    >
                        Help Center
                    </a>
                </div>
            </div>

            {{-- OVERLAY MOBILE --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR --}}
                @include('student.partials.sidebar')

                {{-- MAIN --}}
                <main class="flex-1 ml-0 lg:ml-0">
                    {{-- Breadcrumb kecil --}}
                    <button onclick="history.back()"
                            class="text-xs text-blue-600 hover:underline mb-2">
                        ← Kembali ke Schedule
                    </button>

                    {{-- HEADER --}}
                    <section class="mb-3">
                        <h1 class="text-xl md:text-2xl font-bold text-gray-900">
                            Booking Mentoring
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">
                            Lengkapi tujuan dan topik mentoring sebelum konfirmasi booking.
                        </p>
                    </section>

                    {{-- KARTU BOOKING --}}
                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-5 md:p-6 max-w-3xl">
                        {{-- Info mentor & waktu --}}
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
                            <div class="flex items-center gap-3">
                                @php
                                    $mentor = $schedule->mentor;
                                    $initials = \Illuminate\Support\Str::of($mentor->name ?? 'Mentor')
                                        ->split('/\s+/')
                                        ->map(fn($p) => mb_substr($p,0,1))
                                        ->implode('');
                                @endphp
                                <div class="w-11 h-11 rounded-full bg-blue-500 text-white flex items-center justify-center text-sm font-semibold">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ $mentor->name ?? 'Mentor' }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $mentor->headline ?? 'Mentor Vinix7' }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-xs md:text-sm text-gray-700">
                                <p class="font-semibold text-blue-600 mb-1">
                                    Jadwal Dipilih
                                </p>
                                <p>
                                    {{ optional($schedule->start_at)->translatedFormat('l, d M Y') }}
                                </p>
                                <p class="text-gray-500">
                                    {{ optional($schedule->start_at)->format('H:i') }}
                                    - {{ optional($schedule->end_at)->format('H:i') }} WIB
                                </p>
                            </div>
                        </div>

                        {{-- Error --}}
                        @if ($errors->any())
                            <div class="mb-4 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-700">
                                <ul class="list-disc ml-4 space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- FORM BOOKING --}}
                        <form
                            method="POST"
                            action="{{ route('student.schedule.book', $schedule) }}"
                            class="space-y-4"
                        >
                            @csrf

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">
                                    Goal (tujuan mentoring)
                                </label>
                                <input
                                    type="text"
                                    name="goal"
                                    value="{{ old('goal') }}"
                                    required
                                    class="w-full rounded-2xl border-gray-200 text-sm focus:ring-blue-400 focus:border-blue-400"
                                    placeholder="Contoh: Menyusun portfolio UI/UX untuk magang"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">
                                    Topic (topik spesifik)
                                </label>
                                <input
                                    type="text"
                                    name="topic"
                                    value="{{ old('topic') }}"
                                    required
                                    class="w-full rounded-2xl border-gray-200 text-sm focus:ring-blue-400 focus:border-blue-400"
                                    placeholder="Contoh: Review case study desain mobile app"
                                >
                            </div>

                            <div class="pt-2 flex items-center justify-between gap-3">
                                <button
                                    type="button"
                                    onclick="history.back()"
                                    class="px-4 py-2 rounded-full border border-gray-200 text-xs md:text-sm text-gray-700 bg-white hover:bg-gray-50"
                                >
                                    Batal
                                </button>

                                <button
                                    type="submit"
                                    class="px-5 py-2 rounded-full bg-blue-500 text-white text-xs md:text-sm font-semibold shadow hover:bg-blue-600 active:scale-[0.98] transition"
                                >
                                    Konfirmasi Booking
                                </button>
                            </div>
                        </form>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
