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
                            placeholder="Cari bantuan jadwal..."
                        >
                    </form>

                    <a href="{{ route('mentor.help.index') }}"
                       class="text-xs md:text-sm text-blue-600 hover:underline">
                        Help Center
                    </a>
                </div>
            </div>

            {{-- OVERLAY SIDEBAR --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR --}}
                @include('mentor.partials.sidebar')

                {{-- MAIN --}}
                <main class="flex-1 ml-0 lg:ml-0">
                    <section class="max-w-2xl">
                        <a href="{{ route('mentor.schedule.index') }}"
                           class="inline-flex items-center text-xs md:text-sm text-blue-600 hover:underline mb-3">
                            ← Kembali ke Schedule
                        </a>

                        <div class="bg-white rounded-3xl shadow-md border border-blue-100 p-5 md:p-6">
                            <h1 class="text-xl md:text-2xl font-bold text-gray-900 mb-2">
                                Edit Slot Jadwal
                            </h1>
                            <p class="text-sm text-gray-500 mb-4">
                                Perbarui waktu dan status slot jadwal ini. Jika sudah dibooking student, hati‑hati saat
                                mengubah <span class="font-semibold">status</span>.
                            </p>

                            {{-- ERROR MESSAGE --}}
                            @if ($errors->any())
                                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-xs md:text-sm px-4 py-3 rounded-2xl">
                                    <ul class="list-disc list-inside space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('mentor.schedule.update', $schedule) }}" class="space-y-4">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Start At
                                    </label>
                                    <input
                                        type="datetime-local"
                                        name="start_at"
                                        value="{{ old('start_at', $schedule->start_at?->format('Y-m-d\TH:i')) }}"
                                        required
                                        class="w-full h-9 rounded-xl border-gray-200 text-xs md:text-sm px-3
                                               focus:ring-blue-300 focus:border-blue-400"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        End At
                                    </label>
                                    <input
                                        type="datetime-local"
                                        name="end_at"
                                        value="{{ old('end_at', $schedule->end_at?->format('Y-m-d\TH:i')) }}"
                                        required
                                        class="w-full h-9 rounded-xl border-gray-200 text-xs md:text-sm px-3
                                               focus:ring-blue-300 focus:border-blue-400"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Status
                                    </label>
                                    <select
                                        name="status"
                                        required
                                        class="w-full h-9 rounded-xl border-gray-200 text-xs md:text-sm px-3
                                               focus:ring-blue-300 focus:border-blue-400"
                                    >
                                        <option value="available" @selected(old('status', $schedule->status) === 'available')>
                                            Available
                                        </option>
                                        <option value="booked" @selected(old('status', $schedule->status) === 'booked')>
                                            Booked
                                        </option>
                                        <option value="canceled" @selected(old('status', $schedule->status) === 'canceled')>
                                            Canceled
                                        </option>
                                    </select>
                                </div>

                                <div class="pt-2 flex items-center gap-3">
                                    <button
                                        type="submit"
                                        class="px-5 py-2 rounded-full bg-blue-500 text-white text-xs md:text-sm font-semibold hover:bg-blue-600 shadow"
                                    >
                                        Update Slot
                                    </button>

                                    <a href="{{ route('mentor.schedule.index') }}"
                                       class="text-xs md:text-sm text-gray-500 hover:text-gray-700">
                                        Batal
                                    </a>
                                </div>
                            </form>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
