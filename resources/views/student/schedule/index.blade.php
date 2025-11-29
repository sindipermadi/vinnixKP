@php
    use Illuminate\Support\Carbon;

    $days = [];
    for ($i = 0; $i < 7; $i++) {
        $date = (clone $weekStart)->addDays($i);
        $key  = $date->toDateString();

        $days[] = [
            'date'           => $date,
            'is_today'       => $date->isSameDay($today),
            'has_session'    => isset($sessionsByDate[$key]) && $sessionsByDate[$key]->count() > 0,
            'has_available'  => isset($availableByDate[$key]) && $availableByDate[$key]->count() > 0,
            'sessions'       => $sessionsByDate[$key] ?? collect(),
            'availableSlots' => $availableByDate[$key] ?? collect(),
        ];
    }
@endphp

<x-app-layout>
    <div class="py-4 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false, selectedDate: '{{ $selectedDate->toDateString() }}' }"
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

                {{-- Search bar global (menuju help center) --}}
                <div class="hidden md:flex items-center gap-3">
                    <form
                        method="GET"
                        action="{{ route('student.help.index') }}"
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
                            class="w-full pl-10 pr-4 py-2 rounded-full bg-white shadow-sm text-xs md:text-sm border border-transparent focus:border-blue-300 focus:ring-1 focus:ring-blue-300 outline-none"
                            placeholder="Cari bantuan, contoh: tidak bisa login..."
                        >
                    </form>

                    <a href="{{ route('student.help.index') }}"
                       class="text-xs md:text-sm text-blue-600 hover:underline">
                        Help Center
                    </a>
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
                @include('student.partials.sidebar')

                {{-- MAIN --}}
                <main class="flex-1 ml-0 lg:ml-0">
                    {{-- HEADER --}}
                    <section class="mb-4">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Schedule</h1>
                        <p class="text-sm text-gray-500">
                            Ayo lihat jadwal mentoring-mu di sini.
                        </p>
                    </section>

                    {{-- KARTU UTAMA: MIRIP FIGMA --}}
                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-5 md:p-6 flex flex-col h-[calc(100vh-180px)]">
                        <div class="flex flex-col lg:flex-row gap-4 lg:gap-6 flex-1 overflow-hidden">
                            {{-- KIRI: info mentor & upcoming --}}
                            <div class="flex-1 bg-blue-50/80 rounded-3xl p-4 md:p-5 flex flex-col">
                                <h2 class="text-base md:text-lg font-semibold text-blue-700 mb-3">
                                    Available Mentors
                                </h2>

                                @if($upcomingSession)
                                    <div class="bg-white/70 rounded-2xl p-3 mb-3 shadow-sm">
                                        <p class="text-xs text-gray-500 mb-1">Upcoming Session</p>
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $upcomingSession->mentor?->name ?? 'Mentor' }}
                                        </p>
                                        <p class="text-xs text-gray-600">
                                            {{ $upcomingSession->scheduled_at?->format('d M Y, H:i') ?? '-' }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500 line-clamp-2">
                                            {{ $upcomingSession->topic }}
                                        </p>
                                        <a href="{{ route('student.mentoring.show', $upcomingSession->id) }}"
                                           class="mt-2 inline-flex items-center px-3 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold hover:bg-blue-600">
                                            View details
                                        </a>
                                    </div>
                                @else
                                    <p class="text-xs text-gray-600 mb-3">
                                        Belum ada sesi terjadwal. Pilih slot yang available di kalender untuk booking mentoring.
                                    </p>
                                @endif

                                <div class="mt-auto text-[11px] text-gray-500">
                                    Jadwal ditampilkan untuk minggu:
                                    <span class="font-semibold">
                                        {{ $weekStart->format('d M') }} - {{ $weekEnd->format('d M Y') }}
                                    </span>
                                </div>
                            </div>

                            {{-- KANAN: kalender minggu + isi hari --}}
                            <div class="flex-[1.3] rounded-3xl border border-blue-100 p-4 md:p-5 flex flex-col">
                                <h2 class="text-base md:text-lg font-semibold text-blue-700 mb-3">
                                    My Schedule (Weekly)
                                </h2>

                                {{-- ROW HARI SENIN–MINGGU --}}
                                <div class="flex gap-2 mb-4 overflow-x-auto pb-1">
                                    @foreach($days as $day)
                                        @php
                                            $dateStr = $day['date']->toDateString();
                                        @endphp
                                        <button
                                            type="button"
                                            @click="selectedDate = '{{ $dateStr }}'"
                                            class="flex flex-col items-center justify-center px-3 py-2 rounded-2xl border text-xs min-w-[56px]
                                                {{ $day['is_today'] ? 'bg-blue-500 text-white border-blue-500' : 'bg-blue-50 text-blue-700 border-blue-100' }}
                                                "
                                        >
                                            <span class="font-semibold">
                                                {{ $day['date']->format('D') }}
                                            </span>
                                            <span class="{{ $day['is_today'] ? 'text-white/80' : 'text-blue-500/70' }}">
                                                {{ $day['date']->format('d') }}
                                            </span>

                                            @if($day['has_session'])
                                                <span class="mt-1 text-[10px] px-2 py-0.5 rounded-full bg-white/80 text-blue-600 font-semibold">
                                                    Booked
                                                </span>
                                            @elseif($day['has_available'])
                                                <span class="mt-1 text-[10px] px-2 py-0.5 rounded-full bg-white/70 text-blue-500">
                                                    Available
                                                </span>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>

                                {{-- ISI HARI YANG DIPILIH --}}
                                <div class="flex-1 overflow-y-auto pr-1 space-y-3">
                                    @foreach($days as $day)
                                        @php $dateStr = $day['date']->toDateString(); @endphp
                                        <div x-show="selectedDate === '{{ $dateStr }}'" x-cloak>
                                            <p class="text-xs text-gray-500 mb-2">
                                                Jadwal untuk <span class="font-semibold">{{ $day['date']->format('l, d M Y') }}</span>
                                            </p>

                                            {{-- Sesi student --}}
                                            @forelse($day['sessions'] as $session)
                                                <div class="mb-2 rounded-2xl border border-blue-100 bg-blue-50/60 px-4 py-3">
                                                    <p class="text-sm font-semibold text-gray-900 mb-1">
                                                        {{ $session->mentor?->name ?? 'Mentor' }}
                                                    </p>
                                                    <p class="text-xs text-gray-600">
                                                        {{ $session->scheduled_at?->format('H:i') ?? '-' }}
                                                        · {{ $session->topic }}
                                                    </p>
                                                    <p class="mt-1 text-[11px] text-gray-500">
                                                        Status:
                                                        <span class="font-semibold capitalize">{{ $session->status }}</span>
                                                    </p>

                                                    <a href="{{ route('student.mentoring.show', $session->id) }}"
                                                       class="mt-2 inline-flex items-center px-3 py-1.5 rounded-full bg-blue-500 text-white text-[11px] font-semibold hover:bg-blue-600">
                                                        Lihat detail
                                                    </a>
                                                </div>
                                            @empty
                                                {{-- Tidak ada sesi student di hari ini --}}
                                            @endforelse

                                            {{-- Slot available --}}
                                            @forelse($day['availableSlots'] as $slot)
                                                <div class="mb-2 rounded-2xl border border-dashed border-blue-200 bg-blue-50/40 px-4 py-3">
                                                    <p class="text-sm font-semibold text-gray-900 mb-1">
                                                        {{ $slot->mentor?->name ?? 'Mentor' }}
                                                    </p>
                                                    <p class="text-xs text-gray-600 mb-2">
                                                        {{ $slot->start_at?->format('H:i') }} - {{ $slot->end_at?->format('H:i') }}
                                                        · Available
                                                    </p>
                                                    <a href="{{ route('student.schedule.book.form', $slot->id) }}"
                                                       class="inline-flex items-center px-3 py-1.5 rounded-full bg-blue-500 text-white text-[11px] font-semibold hover:bg-blue-600">
                                                        Book sesi ini
                                                    </a>
                                                </div>
                                            @empty
                                                @if(!$day['has_session'])
                                                    <p class="text-xs text-gray-500">
                                                        Tidak ada sesi atau slot available di hari ini.
                                                    </p>
                                                @endif
                                            @endforelse
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
