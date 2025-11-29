@php
    use Illuminate\Support\Carbon;
@endphp

<x-app-layout>
    <div class="py-4 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- TOP BAR --}}
            <div class="mb-4 flex items-center justify-between gap-4">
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

                    {{-- LOGO TEKS --}}
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP
                    </div>
                </div>

                {{-- Search bar global (menuju help center) --}}
                <div class="hidden md:flex items-center gap-3">
                    <form
                        method="GET"
                        action="{{ route('mentor.help.index') }}"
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
                            placeholder="Cari bantuan, contoh: cara atur jadwal..."
                        >
                    </form>

                    <a href="{{ route('mentor.help.index') }}"
                       class="text-xs md:text-sm text-blue-600 hover:underline">
                        Help Center
                    </a>
                </div>
            </div>

            {{-- OVERLAY SIDEBAR (MOBILE) --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR --}}
                @include('mentor.partials.sidebar')

                {{-- MAIN CONTENT --}}
                <main class="flex-1 ml-0 lg:ml-0 space-y-4">
                    {{-- FLASH MESSAGE --}}
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-2xl">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-2xl">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- HEADER --}}
                    <section class="space-y-1">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                            My Schedule
                        </h1>
                        <p class="text-sm text-gray-500">
                            Kelola slot jadwal mentoring-mu di sini. Student akan melihat slot yang berstatus
                            <span class="font-semibold text-green-600">Available</span>.
                        </p>
                    </section>

                    {{-- CARD DAFTAR JADWAL --}}
                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-4 md:p-5">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <h2 class="text-sm md:text-base font-semibold text-gray-900">
                                Daftar Slot Jadwal
                            </h2>

                            <a href="{{ route('mentor.schedule.create') }}"
                               class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500 text-white text-xs md:text-sm font-semibold hover:bg-blue-600 shadow">
                                + Tambah Slot Jadwal
                            </a>
                        </div>

                        @if($schedules->count())
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-xs md:text-sm">
                                    <thead>
                                    <tr class="text-left text-[11px] md:text-xs text-gray-500 border-b">
                                        <th class="py-2 pr-4">No</th>
                                        <th class="py-2 pr-4">Start</th>
                                        <th class="py-2 pr-4">End</th>
                                        <th class="py-2 pr-4">Status</th>
                                        <th class="py-2 pr-4 text-right">Aksi</th>
                                    </tr>
                                    </thead>
                                    <tbody class="divide-y">
                                    @foreach($schedules as $schedule)
                                        <tr class="align-top">
                                            <td class="py-2 pr-4 text-gray-700">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="py-2 pr-4 text-gray-800">
                                                {{ $schedule->start_at?->format('d M Y, H:i') ?? '-' }}
                                            </td>
                                            <td class="py-2 pr-4 text-gray-800">
                                                {{ $schedule->end_at?->format('d M Y, H:i') ?? '-' }}
                                            </td>
                                            <td class="py-2 pr-4">
                                                @php
                                                    $status = $schedule->status;
                                                    $statusClasses = match($status) {
                                                        'available' => 'bg-green-100 text-green-700',
                                                        'booked'    => 'bg-blue-100 text-blue-700',
                                                        'canceled'  => 'bg-red-100 text-red-700',
                                                        default     => 'bg-gray-100 text-gray-700',
                                                    };
                                                @endphp
                                                <span class="inline-flex px-3 py-1 rounded-full text-[11px] font-semibold capitalize {{ $statusClasses }}">
                                                    {{ $status }}
                                                </span>
                                            </td>
                                            <td class="py-2 pr-0 text-right">
                                                <div class="inline-flex items-center gap-2">
                                                    <a href="{{ route('mentor.schedule.edit', $schedule) }}"
                                                       class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                                                        Edit
                                                    </a>

                                                    <form
                                                        method="POST"
                                                        action="{{ route('mentor.schedule.destroy', $schedule) }}"
                                                        onsubmit="return confirm('Hapus slot ini?')"
                                                    >
                                                        @csrf
                                                        @method('DELETE')
                                                        <button
                                                            type="submit"
                                                            class="text-xs font-semibold text-red-600 hover:text-red-700"
                                                        >
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-xs md:text-sm text-gray-500">
                                Belum ada jadwal. Klik <span class="font-semibold">Tambah Slot Jadwal</span> untuk membuat jadwal baru.
                            </p>
                        @endif
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
