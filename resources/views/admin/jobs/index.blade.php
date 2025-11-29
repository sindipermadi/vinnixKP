{{-- resources/views/admin/jobs/index.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- TOP BAR --}}
            <div class="mb-8 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
                {{-- KIRI: HAMBURGER + LOGO --}}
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
                        V WORKSHOP <span class="text-gray-500">– Admin</span>
                    </div>
                </div>

                {{-- TENGAH + KANAN: SEARCH + HELP --}}
                <div class="flex items-center gap-4 md:flex-1">
                    {{-- Search global admin (boleh dipakai, atau diabaikan backend-nya) --}}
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

            {{-- OVERLAY MOBILE SAAT SIDEBAR BUKA --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR --}}
                @include('admin.partials.sidebar')

                {{-- KONTEN KANAN --}}
                <main class="flex-1 space-y-5">
                    {{-- HEADER PAGE --}}
                    <section class="flex items-center justify-between gap-3">
                        <div>
                            <h1 class="text-xl md:text-2xl font-bold text-gray-900">Jobs – Admin</h1>
                            <p class="text-xs md:text-sm text-gray-500">
                                Kelola lowongan kerja, status, serta pelamar.
                            </p>
                        </div>

                        <a href="{{ route('admin.jobs.create') }}"
                           class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500 text-white text-xs md:text-sm font-semibold shadow hover:bg-blue-600">
                            + Tambah Job
                        </a>
                    </section>

                    {{-- FLASH MESSAGE --}}
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-2xl px-4 py-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- TABEL JOBS --}}
                    <section class="bg-white rounded-3xl shadow-sm border border-gray-100 p-4 md:p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-xs md:text-sm">
                                <thead>
                                    <tr class="border-b text-gray-500 text-[11px] uppercase">
                                        <th class="py-2 pr-4 text-left">ID</th>
                                        <th class="py-2 pr-4 text-left">Title</th>
                                        <th class="py-2 pr-4 text-left">Company</th>
                                        <th class="py-2 pr-4 text-left">Location</th>
                                        <th class="py-2 pr-4 text-left">Type</th>
                                        <th class="py-2 pr-4 text-left">Level</th>
                                        <th class="py-2 pr-4 text-left">Status</th>
                                        <th class="py-2 pr-4 text-left">Deadline</th>
                                        <th class="py-2 pr-4 text-left">Posted by</th>
                                        <th class="py-2 pr-4 text-left">Pelamar</th>
                                        <th class="py-2 pr-4 text-left">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                @forelse($jobs as $job)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-2 pr-4 align-top text-gray-600">
                                            {{ $job->id }}
                                        </td>
                                        <td class="py-2 pr-4 align-top">
                                            <div class="font-semibold text-gray-900">
                                                {{ $job->title }}
                                            </div>
                                            <div class="text-[11px] text-gray-400">
                                                {{ \Illuminate\Support\Str::limit($job->description, 60) }}
                                            </div>
                                        </td>
                                        <td class="py-2 pr-4 align-top text-gray-700">
                                            {{ $job->company ?? '-' }}
                                        </td>
                                        <td class="py-2 pr-4 align-top text-gray-700">
                                            {{ $job->location ?? '-' }}
                                        </td>
                                        <td class="py-2 pr-4 align-top text-gray-700 capitalize">
                                            {{ str_replace('_',' ', $job->job_type) }}
                                        </td>
                                        <td class="py-2 pr-4 align-top text-gray-700 capitalize">
                                            {{ $job->level }}
                                        </td>
                                        <td class="py-2 pr-4 align-top">
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold
                                                {{ $job->status === 'active'
                                                    ? 'bg-green-50 text-green-700 border border-green-200'
                                                    : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                                                {{ ucfirst($job->status) }}
                                            </span>
                                        </td>
                                        <td class="py-2 pr-4 align-top text-gray-700">
                                            {{ optional($job->deadline)->format('d M Y') ?? '-' }}
                                        </td>
                                        <td class="py-2 pr-4 align-top text-gray-700">
                                            {{ $job->postedBy?->name ?? '-' }}
                                        </td>
                                        <td class="py-2 pr-4 align-top text-gray-700">
                                            {{ $job->applications_count ?? 0 }}
                                        </td>
                                        <td class="py-2 pr-4 align-top text-[11px]">
                                            <div class="flex flex-col gap-1">
                                                <a href="{{ route('admin.jobs.applications', $job) }}"
                                                   class="text-blue-600 hover:underline">
                                                    Lihat pelamar
                                                </a>
                                                <a href="{{ route('admin.jobs.edit', $job) }}"
                                                   class="text-gray-700 hover:underline">
                                                    Edit
                                                </a>
                                                <form action="{{ route('admin.jobs.destroy', $job) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Hapus job ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="text-red-600 hover:underline">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="py-4 text-center text-xs text-gray-500">
                                            Belum ada job.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $jobs->links() }}
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
