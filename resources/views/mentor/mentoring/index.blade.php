{{-- resources/views/mentor/mentoring/index.blade.php --}}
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

                {{-- Search bar → Help center mentor --}}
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
                            placeholder="Cari bantuan, contoh: cara approve mentoring..."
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
                <main class="flex-1 ml-0 lg:ml-0 space-y-5">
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
                            Mentoring Sessions
                        </h1>
                        <p class="text-sm text-gray-500">
                            Kelola permintaan mentoring dari student: ubah status, tambahkan catatan, dan atur jadwal.
                        </p>
                    </section>

                    {{-- RINGKASAN STATISTIK KECIL --}}
                    @php
                        $total     = $sessions->count();
                        $pending   = $sessions->where('status', 'pending')->count();
                        $approved  = $sessions->where('status', 'approved')->count();
                        $completed = $sessions->where('status', 'completed')->count();
                    @endphp

                    <section class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div class="bg-white rounded-2xl shadow-sm p-3 border border-blue-100">
                            <p class="text-[11px] text-gray-500">Total Sessions</p>
                            <p class="text-xl font-bold text-gray-900">{{ $total }}</p>
                        </div>
                        <div class="bg-white rounded-2xl shadow-sm p-3 border border-yellow-100">
                            <p class="text-[11px] text-gray-500">Pending</p>
                            <p class="text-xl font-bold text-yellow-600">{{ $pending }}</p>
                        </div>
                        <div class="bg-white rounded-2xl shadow-sm p-3 border border-blue-100">
                            <p class="text-[11px] text-gray-500">Approved</p>
                            <p class="text-xl font-bold text-blue-600">{{ $approved }}</p>
                        </div>
                        <div class="bg-white rounded-2xl shadow-sm p-3 border border-emerald-100">
                            <p class="text-[11px] text-gray-500">Completed</p>
                            <p class="text-xl font-bold text-emerald-600">{{ $completed }}</p>
                        </div>
                    </section>

                    {{-- LIST SESSIONS --}}
                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-4 md:p-5">
                        <div class="flex items-center justify-between mb-3 gap-3">
                            <h2 class="text-sm md:text-base font-semibold text-gray-900">
                                Daftar Sesi Mentoring
                            </h2>

                            {{-- kecil: filter status (optional, simple) --}}
                            <form method="GET" class="flex items-center gap-2 text-[11px]">
                                <span class="text-gray-500 hidden md:inline">Filter status:</span>
                                <select name="status"
                                        class="rounded-full border-gray-200 text-[11px] md:text-xs h-8 px-3
                                               focus:ring-blue-300 focus:border-blue-400">
                                    <option value="">Semua</option>
                                    <option value="pending"   {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved"  {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                                <button
                                    type="submit"
                                    class="hidden md:inline-flex items-center px-3 py-1.5 rounded-full bg-blue-500 text-white text-[11px] font-semibold hover:bg-blue-600">
                                    Terapkan
                                </button>
                            </form>
                        </div>

                        {{-- TABEL DESKTOP --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="min-w-full text-xs md:text-sm">
                                <thead>
                                <tr class="text-left text-gray-500 border-b">
                                    <th class="py-2 pr-3 font-semibold">ID</th>
                                    <th class="py-2 pr-3 font-semibold">Student</th>
                                    <th class="py-2 pr-3 font-semibold">Goal</th>
                                    <th class="py-2 pr-3 font-semibold">Topic</th>
                                    <th class="py-2 pr-3 font-semibold">Scheduled At</th>
                                    <th class="py-2 pr-3 font-semibold">Status</th>
                                    <th class="py-2 pr-3 font-semibold text-right">Aksi</th>
                                </tr>
                                </thead>
                                <tbody class="divide-y">
                                @forelse($sessions as $session)
                                    <tr class="align-top">
                                        <td class="py-2 pr-3 text-gray-700">{{ $session->id }}</td>
                                        <td class="py-2 pr-3 text-gray-800">
                                            {{ $session->student?->name ?? '-' }}
                                        </td>
                                        <td class="py-2 pr-3 text-gray-700">{{ $session->goal }}</td>
                                        <td class="py-2 pr-3 text-gray-700">{{ $session->topic }}</td>
                                        <td class="py-2 pr-3 text-gray-700">
                                            {{ $session->scheduled_at?->format('d M Y H:i') ?? '-' }}
                                        </td>
                                        <td class="py-2 pr-3">
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] capitalize
                                                @class([
                                                    'bg-yellow-50 text-yellow-700 border border-yellow-200' => $session->status === 'pending',
                                                    'bg-blue-50 text-blue-700 border border-blue-200'       => $session->status === 'approved',
                                                    'bg-emerald-50 text-emerald-700 border border-emerald-200' => $session->status === 'completed',
                                                    'bg-gray-50 text-gray-700 border border-gray-200'       => !in_array($session->status, ['pending','approved','completed']),
                                                ])">
                                                {{ $session->status }}
                                            </span>
                                        </td>
                                        <td class="py-2 pr-3 text-right">
                                            <a href="{{ route('mentor.mentoring.edit', $session->id) }}"
                                               class="inline-flex px-3 py-1.5 rounded-full bg-blue-500 text-white text-[11px] font-semibold hover:bg-blue-600">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-4 text-center text-gray-500 text-sm">
                                            Belum ada sesi mentoring.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- LIST MOBILE --}}
                        <div class="md:hidden space-y-3">
                            @forelse($sessions as $session)
                                <div class="rounded-2xl border border-blue-100 bg-blue-50/60 px-4 py-3">
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ $session->student?->name ?? '-' }}
                                    </p>
                                    <p class="text-[11px] text-gray-600 mt-0.5">
                                        Goal: {{ $session->goal }}
                                    </p>
                                    <p class="text-[11px] text-gray-600">
                                        Topic: {{ $session->topic }}
                                    </p>
                                    <p class="text-[11px] text-gray-600 mt-1">
                                        {{ $session->scheduled_at?->format('d M Y, H:i') ?? '-' }}
                                    </p>
                                    <p class="text-[11px] text-gray-600 mt-1">
                                        Status:
                                        <span class="font-semibold capitalize">{{ $session->status }}</span>
                                    </p>
                                    <div class="mt-2 flex justify-end">
                                        <a href="{{ route('mentor.mentoring.edit', $session->id) }}"
                                           class="inline-flex px-3 py-1.5 rounded-full bg-blue-500 text-white text-[11px] font-semibold hover:bg-blue-600">
                                            Edit
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-gray-500">
                                    Belum ada sesi mentoring.
                                </p>
                            @endforelse
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
