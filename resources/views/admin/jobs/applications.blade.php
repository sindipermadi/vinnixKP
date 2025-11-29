{{-- resources/views/admin/jobs/applications.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- TOP BAR --}}
            <div class="mb-8 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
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

                <div class="flex items-center gap-4 md:flex-1">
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

            {{-- OVERLAY --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR --}}
                @include('admin.partials.sidebar')

                {{-- KONTEN --}}
                <main class="flex-1 space-y-5">
                    {{-- HEADER --}}
                    <section class="flex items-center justify-between gap-3">
                        <div>
                            <h1 class="text-xl md:text-2xl font-bold text-gray-900">
                                Pelamar – {{ $job->title }}
                            </h1>
                            <p class="text-xs md:text-sm text-gray-500">
                                Kelola status pelamar dan catatan admin untuk job ini.
                            </p>
                        </div>

                        <a href="{{ route('admin.jobs.index') }}"
                           class="text-xs md:text-sm text-blue-600 hover:underline">
                            ← Kembali ke daftar Jobs
                        </a>
                    </section>

                    {{-- FLASH --}}
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-2xl px-4 py-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- TABEL PELAMAR --}}
                    <section class="bg-white rounded-3xl shadow-sm border border-gray-100 p-4 md:p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-xs md:text-sm align-top">
                                <thead>
                                    <tr class="border-b text-gray-500 text-[11px] uppercase">
                                        <th class="py-2 pr-4 text-left">ID</th>
                                        <th class="py-2 pr-4 text-left">Student</th>
                                        <th class="py-2 pr-4 text-left">Email</th>
                                        <th class="py-2 pr-4 text-left">Dilamar pada</th>
                                        <th class="py-2 pr-4 text-left">Cover Letter</th>
                                        <th class="py-2 pr-4 text-left">Status</th>
                                        <th class="py-2 pr-4 text-left">Catatan Admin</th>
                                        <th class="py-2 pr-4 text-left">Update</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                @forelse($applications as $app)
                                    <tr class="hover:bg-gray-50 align-top">
                                        <td class="py-2 pr-4 text-gray-600">
                                            {{ $app->id }}
                                        </td>
                                        <td class="py-2 pr-4">
                                            <div class="font-semibold text-gray-900">
                                                {{ $app->student?->name ?? '-' }}
                                            </div>
                                        </td>
                                        <td class="py-2 pr-4 text-gray-700">
                                            {{ $app->student?->email ?? '-' }}
                                        </td>
                                        <td class="py-2 pr-4 text-gray-600">
                                            {{ $app->created_at?->format('d M Y H:i') }}
                                        </td>
                                        <td class="py-2 pr-4 text-gray-700 max-w-xs">
                                            <div class="text-xs whitespace-pre-line">
                                                {{ $app->cover_letter }}
                                            </div>
                                        </td>
                                        <td class="py-2 pr-4">
                                            <form method="POST" action="{{ route('admin.jobs.applications.update', [$job, $app]) }}">
                                                @csrf
                                                @method('PUT')

                                                <select name="status"
                                                        class="border-gray-200 rounded-2xl text-xs focus:ring-blue-300 focus:border-blue-400">
                                                    <option value="pending"   @selected($app->status === 'pending')>Pending</option>
                                                    <option value="reviewed"  @selected($app->status === 'reviewed')>Reviewed</option>
                                                    <option value="accepted"  @selected($app->status === 'accepted')>Accepted</option>
                                                    <option value="rejected"  @selected($app->status === 'rejected')>Rejected</option>
                                                </select>
                                        </td>
                                        <td class="py-2 pr-4">
                                                <textarea name="admin_note" rows="2"
                                                          class="w-48 md:w-56 border-gray-200 rounded-2xl text-xs focus:ring-blue-300 focus:border-blue-400 resize-y">{{ $app->admin_note }}</textarea>
                                        </td>
                                        <td class="py-2 pr-4">
                                                <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 rounded-full bg-blue-500 text-white text-[11px] font-semibold shadow hover:bg-blue-600">
                                                    Simpan
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-4 text-center text-xs text-gray-500">
                                            Belum ada pelamar untuk job ini.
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
