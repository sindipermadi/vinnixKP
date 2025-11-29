<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- TOP BAR --}}
            <div class="mb-6 flex items-center justify-between gap-4">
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

                <a
                    href="{{ route('student.help.index') }}"
                    class="text-xs md:text-sm font-semibold text-gray-800 hover:text-blue-600 whitespace-nowrap"
                >
                    Help Center
                </a>
            </div>

            {{-- OVERLAY --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                @include('student.partials.sidebar')

                <main class="flex-1 ml-0 lg:ml-0 relative">
                    {{-- TOAST --}}
                    @if(session('success'))
                        <div
                            x-data="{ show: true }"
                            x-init="setTimeout(() => show = false, 3000)"
                            x-show="show"
                            x-transition.opacity.duration.200ms
                            class="fixed top-4 right-4 z-50"
                        >
                            <div class="px-4 py-3 rounded-2xl shadow-lg text-sm bg-green-50 text-green-700 border border-green-200">
                                {{ session('success') }}
                            </div>
                        </div>
                    @endif

                    {{-- HEADER --}}
                    <section class="mb-3">
                        <a href="{{ route('student.jobs.index') }}" class="text-xs text-blue-600 hover:underline">
                            ← Kembali ke Jobs
                        </a>

                        <h1 class="mt-2 text-2xl md:text-3xl font-bold text-gray-900">
                            Lamaran Saya
                        </h1>
                        <p class="text-sm text-gray-500">
                            Lihat status semua lamaran pekerjaan yang pernah kamu kirim.
                        </p>
                    </section>

                    {{-- KARTU LAMARAN --}}
                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-5 md:p-6 h-[calc(100vh-210px)] flex flex-col">
                        <div class="flex-1 overflow-y-auto">
                            @if($apps->count())
                                <div class="space-y-3">
                                    @foreach($apps as $app)
                                        <div class="rounded-2xl border border-gray-200 px-4 py-3 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900">
                                                    {{ $app->job?->title ?? 'Job tidak tersedia' }}
                                                </p>
                                                <p class="text-xs text-gray-500">
                                                    {{ $app->job?->company }} • {{ $app->created_at?->format('d M Y H:i') }}
                                                </p>

                                                <p class="mt-2 text-[12px] text-gray-600 max-w-xl">
                                                    @if($app->admin_note)
                                                        {{ $app->admin_note }}
                                                    @else
                                                        @if($app->status === 'pending')
                                                            <em>Menunggu review admin.</em>
                                                        @elseif($app->status === 'reviewed')
                                                            <em>Sudah ditinjau. Tunggu instruksi lanjutan.</em>
                                                        @elseif($app->status === 'accepted')
                                                            <em>Diterima. Cek detail job atau chat resmi untuk info lebih lanjut.</em>
                                                        @elseif($app->status === 'rejected')
                                                            <em>Lamaran ditolak. Belum ada catatan tambahan.</em>
                                                        @endif
                                                    @endif
                                                </p>
                                            </div>

                                            <div class="text-right space-y-2">
                                                <span class="inline-flex px-3 py-1 rounded-full text-[11px] font-semibold
                                                    @switch($app->status)
                                                        @case('accepted')
                                                            bg-green-50 text-green-700 border border-green-200
                                                            @break
                                                        @case('rejected')
                                                            bg-red-50 text-red-700 border border-red-200
                                                            @break
                                                        @case('reviewed')
                                                            bg-yellow-50 text-yellow-700 border border-yellow-200
                                                            @break
                                                        @default
                                                            bg-gray-50 text-gray-700 border border-gray-200
                                                    @endswitch">
                                                    {{ ucfirst($app->status) }}
                                                </span>

                                                @if($app->job)
                                                    <div>
                                                        <a
                                                            href="{{ route('student.jobs.show', $app->job) }}"
                                                            class="inline-flex text-[11px] text-blue-600 hover:underline"
                                                        >
                                                            Lihat detail job
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">
                                    Kamu belum melamar job apa pun.
                                </p>
                            @endif
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
