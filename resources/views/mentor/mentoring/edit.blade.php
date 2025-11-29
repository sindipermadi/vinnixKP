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

                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP
                    </div>
                </div>

                {{-- Search bar ke Help Center (optional, biar senada) --}}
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
                            placeholder="Cari bantuan, contoh: cara gunakan mentoring..."
                        >
                    </form>

                    <a href="{{ route('mentor.help.index') }}"
                       class="text-xs md:text-sm text-blue-600 hover:underline">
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
                {{-- SIDEBAR MENTOR (file yang tadi kamu buat) --}}
                @include('mentor.partials.sidebar')

                {{-- MAIN CONTENT --}}
                <main class="flex-1 ml-0 lg:ml-0 space-y-4">
                    {{-- BREADCRUMB / BACK --}}
                    <div class="flex items-center justify-between">
                        <a href="{{ route('mentor.mentoring.index') }}"
                           class="inline-flex items-center text-xs md:text-sm text-blue-600 hover:underline">
                            ← Kembali ke daftar mentoring
                        </a>
                    </div>

                    {{-- JUDUL HALAMAN --}}
                    <section class="space-y-1">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                            Edit Mentoring Session
                        </h1>
                        <p class="text-sm text-gray-500">
                            Atur status sesi, tambahkan catatan, atau kirimkan link Zoom untuk student.
                        </p>
                    </section>

                    {{-- KARTU FORM --}}
                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-5 md:p-6 max-w-3xl">
                        {{-- INFO SESSION (READONLY) --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5 text-sm">
                            <div>
                                <p class="text-[11px] font-semibold text-gray-500">Student</p>
                                <p class="text-gray-900">
                                    {{ $session->student?->name ?? '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-[11px] font-semibold text-gray-500">Waktu</p>
                                <p class="text-gray-900">
                                    {{ $session->scheduled_at?->format('d M Y, H:i') ?? '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-[11px] font-semibold text-gray-500">Goal</p>
                                <p class="text-gray-900">
                                    {{ $session->goal }}
                                </p>
                            </div>
                            <div>
                                <p class="text-[11px] font-semibold text-gray-500">Topic</p>
                                <p class="text-gray-900">
                                    {{ $session->topic }}
                                </p>
                            </div>
                        </div>

                        {{-- VALIDATION ERROR --}}
                        @if ($errors->any())
                            <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('mentor.mentoring.update', $session) }}" class="space-y-4">
                            @csrf
                            @method('PUT')

                            {{-- STATUS --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">
                                    Status sesi
                                </label>
                                <select
                                    name="status"
                                    required
                                    class="w-full rounded-2xl border-gray-200 text-sm px-3 py-2
                                           focus:ring-blue-300 focus:border-blue-400"
                                >
                                    <option value="pending"   @selected($session->status === 'pending')>Pending</option>
                                    <option value="approved"  @selected($session->status === 'approved')>Approved</option>
                                    <option value="completed" @selected($session->status === 'completed')>Completed</option>
                                    <option value="canceled"  @selected($session->status === 'canceled')>Canceled</option>
                                </select>
                                <p class="mt-1 text-[11px] text-gray-400">
                                    Gunakan <span class="font-semibold">Completed</span> jika sesi sudah selesai, atau
                                    <span class="font-semibold">Canceled</span> jika batal.
                                </p>
                            </div>

                            {{-- NOTES --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">
                                    Catatan / Link Zoom (opsional)
                                </label>
                                <textarea
                                    name="notes"
                                    rows="4"
                                    class="w-full rounded-2xl border-gray-200 text-sm px-3 py-2
                                           focus:ring-blue-300 focus:border-blue-400 resize-y"
                                    placeholder="Contoh: Link Zoom, rangkuman diskusi, atau PR untuk sesi berikutnya..."
                                >{{ old('notes', $session->notes) }}</textarea>
                            </div>

                            {{-- ACTION BUTTONS --}}
                            <div class="pt-2 flex flex-wrap items-center gap-3">
                                <button
                                    type="submit"
                                    class="inline-flex items-center px-5 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold shadow hover:bg-blue-600 transition-colors"
                                >
                                    Simpan perubahan
                                </button>

                                <a href="{{ route('mentor.mentoring.index') }}"
                                   class="inline-flex items-center px-4 py-2 rounded-full border border-gray-200 text-sm text-gray-700 hover:bg-gray-50">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
