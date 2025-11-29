{{-- resources/views/student/courses/show.blade.php --}}
<x-app-layout>
    <div class="py-4 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- ============ TOP BAR ============ --}}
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

                    {{-- LOGO TEXT --}}
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP
                    </div>
                </div>

                {{-- Search bar -> Help center student --}}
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
                            placeholder="Cari bantuan, contoh: masalah course..."
                        >
                    </form>

                    <a href="{{ route('student.help.index') }}"
                       class="text-xs md:text-sm text-blue-600 hover:underline">
                        Help Center
                    </a>
                </div>
            </div>

            {{-- OVERLAY (MOBILE) --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR STUDENT --}}
                @include('student.partials.sidebar')

                {{-- MAIN CONTENT --}}
                <main class="flex-1 ml-0 lg:ml-0 space-y-6">
                    {{-- FLASH MESSAGE --}}
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-2xl px-4 py-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- HEADER --}}
                    <section class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div>
                            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                                {{ $course->title }}
                            </h1>
                            <p class="text-sm text-gray-500">
                                @if($course->mentor)
                                    Diajarkan oleh
                                    <span class="font-semibold">
                                        {{ $course->mentor->name }}
                                    </span>
                                @else
                                    Course tanpa mentor
                                @endif
                            </p>
                        </div>

                        <div class="flex flex-col items-end gap-2">
                            <a href="{{ route('student.courses.index') }}"
                               class="text-xs md:text-sm text-blue-600 hover:underline">
                                ← Kembali ke daftar course
                            </a>

                            {{-- Tombol enroll / status --}}
                            @if($isEnrolled)
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                    ✓ Kamu sudah terdaftar ({{ $pivotStatus ?? 'enrolled' }})
                                </span>
                            @else
                                <form method="POST" action="{{ route('student.courses.enroll', $course->id) }}">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold shadow hover:bg-blue-600">
                                        Daftar / Enroll course ini
                                    </button>
                                </form>
                            @endif
                        </div>
                    </section>

                    {{-- KARTU DETAIL COURSE --}}
                    <section class="bg-white rounded-3xl shadow-md p-6 md:p-8">
                        <h2 class="text-lg font-semibold mb-3">
                            Deskripsi Course
                        </h2>

                        <p class="text-sm text-gray-700 leading-relaxed">
                            {{ $course->description ?? 'Belum ada deskripsi.' }}
                        </p>

                        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                            <div class="bg-gray-50 rounded-2xl p-4">
                                <p class="text-gray-500 text-xs mb-1">Status kamu</p>
                                <p class="font-semibold">
                                    @if($isEnrolled)
                                        {{ $pivotStatus ?? 'enrolled' }}
                                    @else
                                        belum terdaftar
                                    @endif
                                </p>
                            </div>

                            <div class="bg-gray-50 rounded-2xl p-4">
                                <p class="text-gray-500 text-xs mb-1">Dibuat pada</p>
                                <p class="font-semibold">
                                    {{ $course->created_at?->format('d M Y') ?? '-' }}
                                </p>
                            </div>

                            <div class="bg-gray-50 rounded-2xl p-4">
                                <p class="text-gray-500 text-xs mb-1">Terakhir update</p>
                                <p class="font-semibold">
                                    {{ $course->updated_at?->format('d M Y') ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- MODUL PEMBELAJARAN --}}
                    @if($isEnrolled)
                        <section class="bg-white rounded-3xl shadow-md p-6 md:p-7">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900">
                                        Modul Pembelajaran
                                    </h2>
                                    <p class="text-xs text-gray-500">
                                        Ikuti modul secara berurutan untuk menyelesaikan course ini.
                                    </p>
                                </div>

                                <a href="{{ route('student.courses.learn.index', $course) }}"
                                   class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500 text-white text-xs font-semibold shadow hover:bg-blue-600">
                                    Mulai belajar
                                </a>
                            </div>

                            @if(isset($modules) && $modules->count())
                                @php
                                    $doneIds = $completedModuleIds ?? [];
                                @endphp

                                <div class="space-y-2">
                                    @foreach($modules as $index => $module)
                                        @php
                                            $isDone = in_array($module->id, $doneIds);
                                        @endphp

                                        <div class="flex items-center justify-between px-3 py-2 rounded-2xl border {{ $isDone ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-gray-50' }}">
                                            <div class="flex items-center gap-3">
                                                <div class="w-7 h-7 flex items-center justify-center rounded-full {{ $isDone ? 'bg-green-500 text-white' : 'bg-blue-100 text-blue-700' }} text-xs font-bold">
                                                    {{ $index + 1 }}
                                                </div>
                                                <div>
                                                    <p class="text-sm font-semibold text-gray-800">
                                                        {{ $module->title }}
                                                    </p>
                                                    <p class="text-[11px] text-gray-500">
                                                        {{ $module->content_type === 'video' ? 'Video / Link' : 'Materi teks' }}
                                                        @if(!empty($module->duration_minutes))
                                                            • ± {{ $module->duration_minutes }} menit
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="text-right">
                                                @if($isDone)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-100 text-green-700 text-[11px] font-semibold">
                                                        ✓ Selesai
                                                    </span>
                                                @else
                                                    <a href="{{ route('student.courses.learn.show', [$course, $module]) }}"
                                                       class="inline-flex items-center px-3 py-1 rounded-full border border-blue-500 text-blue-600 text-[11px] font-semibold hover:bg-blue-50">
                                                        Buka modul
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500 italic">
                                    Belum ada modul yang dibuat untuk course ini.
                                </p>
                            @endif
                        </section>
                    @else
                        {{-- Info kalau belum daftar --}}
                        <section class="bg-blue-50 border border-blue-200 rounded-2xl p-4 text-sm text-blue-800">
                            Daftar terlebih dahulu untuk mengakses modul pembelajaran course ini.
                        </section>
                    @endif
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
