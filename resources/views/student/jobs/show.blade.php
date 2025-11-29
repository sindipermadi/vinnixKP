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
                    @if(session('success') || session('error'))
                        @php
                            $msg = session('success') ?? session('error');
                            $isError = session()->has('error');
                        @endphp
                        <div
                            x-data="{ show: true }"
                            x-init="setTimeout(() => show = false, 3000)"
                            x-show="show"
                            x-transition.opacity.duration.200ms
                            class="fixed top-4 right-4 z-50"
                        >
                            <div class="px-4 py-3 rounded-2xl shadow-lg text-sm
                                {{ $isError ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-green-50 text-green-700 border border-green-200' }}">
                                {{ $msg }}
                            </div>
                        </div>
                    @endif

                    {{-- HEADER --}}
                    <section class="mb-3">
                        <a href="{{ route('student.jobs.index') }}" class="text-xs text-blue-600 hover:underline">
                            ← Kembali ke Jobs
                        </a>

                        <h1 class="mt-2 text-2xl md:text-3xl font-bold text-gray-900">
                            {{ $job->title }}
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $job->company }} • {{ $job->location ?? 'Lokasi tidak dicantumkan' }}
                        </p>
                    </section>

                    {{-- KARTU DETAIL --}}
                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-5 md:p-6">
                        <div class="flex flex-col lg:flex-row gap-6">
                            {{-- KIRI: INFO UTAMA --}}
                            <div class="flex-1 space-y-4">
                                <div class="inline-flex items-center gap-3 px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                                    <span>{{ ucfirst($job->level ?? 'Level tidak ditentukan') }}</span>
                                    <span class="w-px h-3 bg-blue-200"></span>
                                    <span>{{ $job->job_type ?? 'Tipe tidak ditentukan' }}</span>
                                </div>

                                <div class="text-sm text-gray-700 leading-relaxed">
                                    <h2 class="font-semibold mb-1">Deskripsi Pekerjaan</h2>
                                    <p class="whitespace-pre-line">
                                        {{ $job->description }}
                                    </p>
                                </div>

                                @if($job->requirements)
                                    <div class="text-sm text-gray-700 leading-relaxed">
                                        <h2 class="font-semibold mb-1">Requirements</h2>
                                        <p class="whitespace-pre-line">
                                            {{ $job->requirements }}
                                        </p>
                                    </div>
                                @endif
                            </div>

                            {{-- KANAN: RINGKASAN + APPLY --}}
                            <div class="w-full lg:w-72 space-y-4">
                                <div class="rounded-2xl border border-blue-100 bg-blue-50/60 px-4 py-4 text-sm text-gray-800">
                                    <p class="font-semibold text-gray-900 mb-1">Ringkasan Job</p>

                                    @php
                                        $min = $job->salary_min;
                                        $max = $job->salary_max;
                                    @endphp

                                    <p class="mt-1 text-[13px]">
                                        <span class="font-semibold">Gaji:</span><br>
                                        @if($min && $max)
                                            Rp {{ number_format($min, 0, ',', '.') }} – Rp {{ number_format($max, 0, ',', '.') }}
                                        @elseif($min)
                                            Mulai Rp {{ number_format($min, 0, ',', '.') }}
                                        @else
                                            Tidak dicantumkan
                                        @endif
                                    </p>

                                    <p class="mt-2 text-[13px]">
                                        <span class="font-semibold">Deadline:</span><br>
                                        {{ $job->deadline ? $job->deadline->format('d M Y') : 'Tidak dicantumkan' }}
                                    </p>

                                    <p class="mt-2 text-[13px]">
                                        <span class="font-semibold">Status:</span><br>
                                        {{ ucfirst($job->status) }}
                                    </p>
                                </div>

                                {{-- APPLY / STATUS LAMARAN --}}
                                <div class="rounded-2xl border border-gray-200 bg-gray-50 px-4 py-4 text-sm">
                                    @if($applied)
                                        <p class="font-semibold mb-1">Status Lamaran Kamu</p>
                                        <p class="text-[13px] mb-1">
                                            <span class="font-semibold">Status:</span>
                                            <span class="capitalize">{{ $appStatus }}</span>
                                        </p>

                                        @if($application?->admin_note)
                                            <p class="mt-2 text-[13px]">
                                                <span class="font-semibold">Catatan dari Admin / Mentor:</span><br>
                                                {{ $application->admin_note }}
                                            </p>
                                        @else
                                            @if($appStatus === 'pending')
                                                <p class="mt-2 text-[13px] text-gray-600">
                                                    Lamaran kamu sudah masuk dan sedang menunggu review. Mohon cek berkala.
                                                </p>
                                            @elseif($appStatus === 'reviewed')
                                                <p class="mt-2 text-[13px] text-gray-600">
                                                    Lamaran kamu sudah ditinjau. Tunggu catatan atau instruksi lanjutan dari admin.
                                                </p>
                                            @elseif($appStatus === 'accepted')
                                                <p class="mt-2 text-[13px] text-gray-600">
                                                    Lamaran kamu diterima. Cek email / grup resmi kalau ada info tambahan.
                                                </p>
                                            @elseif($appStatus === 'rejected')
                                                <p class="mt-2 text-[13px] text-gray-600">
                                                    Lamaran kamu tidak diteruskan. Admin belum memberikan catatan tambahan.
                                                </p>
                                            @endif
                                        @endif

                                        <div class="mt-3">
                                            <a
                                                href="{{ route('student.jobs.applications') }}"
                                                class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500 text-white text-xs font-semibold hover:bg-blue-600"
                                            >
                                                Lihat semua lamaran
                                            </a>
                                        </div>
                                    @else
                                        <p class="font-semibold mb-2">Tertarik dengan job ini?</p>
                                        <p class="text-[13px] text-gray-600 mb-3">
                                            Kirim lamaranmu dengan menambahkan cover letter singkat kenapa kamu cocok.
                                        </p>

                                        <form method="POST" action="{{ route('student.jobs.apply', $job) }}" class="space-y-3">
                                            @csrf
                                            <div>
                                                <textarea
                                                    name="cover_letter"
                                                    rows="4"
                                                    class="w-full rounded-2xl border-gray-200 text-xs md:text-sm focus:ring-blue-300 focus:border-blue-400"
                                                    placeholder="Tuliskan cover letter (opsional)..."
                                                >{{ old('cover_letter') }}</textarea>
                                            </div>
                                            <button
                                                type="submit"
                                                class="w-full px-4 py-2.5 rounded-full bg-blue-500 text-white text-xs md:text-sm font-semibold shadow hover:bg-blue-600"
                                            >
                                                Kirim Lamaran
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
