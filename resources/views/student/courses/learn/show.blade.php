{{-- resources/views/student/courses/learn/show.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{
                scrolledBottom: {{ $currentProgress->completed_at ? 'true' : 'false' }},
                checkScroll(e) {
                    const el = e.target;
                    if (el.scrollTop + el.clientHeight >= el.scrollHeight - 10) {
                        this.scrolledBottom = true;
                    }
                },
                sidebarOpen: false
            }"
            class="w-full px-4 sm:px-6 lg:px-10 space-y-4"
        >
            {{-- TOP BAR --}}
            <div class="mb-4 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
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

                    {{-- LOGO --}}
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP
                    </div>
                </div>

                <div class="flex items-center gap-4 md:flex-1">
                    {{-- SEARCH ke Help --}}
                    <form
                        method="GET"
                        action="{{ route('student.help.index') }}"
                        class="flex-1"
                    >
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
                                placeholder="Cari materi, mentoring, atau bantuan..."
                            >
                        </div>
                    </form>

                    {{-- HELP LINK --}}
                    <div class="whitespace-nowrap hidden sm:block">
                        @if (Route::has('student.help.index'))
                            <a href="{{ route('student.help.index') }}"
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

            {{-- OVERLAY MOBILE --}}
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
                <main class="flex-1 ml-0 lg:ml-0 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Course</p>
                            <h1 class="text-xl md:text-2xl font-semibold text-gray-900">
                                {{ $course->title }}
                            </h1>
                        </div>

                        <a href="{{ route('student.courses.learn.index', $course) }}"
                           class="text-xs text-blue-600 hover:underline">
                            ← Kembali ke daftar module
                        </a>
                    </div>

                    @if(session('status'))
                        <div class="rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="bg-white rounded-3xl shadow-md p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-900">
                                {{ $module->position }}. {{ $module->title }}
                            </h2>

                            @if($currentProgress->completed_at)
                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                    Sudah selesai
                                </span>
                            @endif
                        </div>

                        {{-- VIDEO (jika ada) --}}
                        @if($module->content_type === 'video' && $module->video_url)
                            @php
                                $videoUrl = $module->video_url;

                                if (str_contains($videoUrl, 'watch?v=')) {
                                    $videoUrl = preg_replace('~watch\?v=~', 'embed/', $videoUrl);
                                } elseif (str_contains($videoUrl, 'youtu.be/')) {
                                    $videoUrl = preg_replace('~https?://youtu\.be/~', 'https://www.youtube.com/embed/', $videoUrl);
                                }
                            @endphp

                            {{-- MODIF: klik area video sekali → anggap user sudah mulai menonton --}}
                            <div
                                class="aspect-video w-full rounded-2xl overflow-hidden bg-black/5 cursor-pointer"
                                @click.once="scrolledBottom = true"
                                title="Klik untuk mulai menonton video"
                            >
                                <iframe
                                    src="{{ $videoUrl }}"
                                    class="w-full h-full"
                                    frameborder="0"
                                    allowfullscreen
                                ></iframe>
                            </div>
                        @endif

                        {{-- KONTEN TEKS – AREA SCROLL --}}
                        <div
                            x-ref="contentBox"
                            x-init="
                                $nextTick(() => {
                                    const el = $refs.contentBox;
                                    if (!el) return;

                                    // Kalau teks pendek (tidak bisa di-scroll), anggap sudah sampai bawah
                                    if (el.scrollHeight <= el.clientHeight + 5 && !scrolledBottom) {
                                        scrolledBottom = true;
                                    }
                                })
                            "
                            class="border border-gray-100 rounded-2xl px-4 py-3 max-h-[350px] overflow-y-auto text-sm
                                   leading-relaxed text-gray-700 bg-gray-50"
                            @scroll="checkScroll"
                        >
                            {!! nl2br(e($module->content)) !!}
                        </div>

                        <form
                            method="POST"
                            action="{{ route('student.courses.learn.complete', [$course, $module]) }}"
                            class="flex justify-end gap-3 pt-2"
                        >
                            @csrf
                            <a href="{{ route('student.courses.learn.index', $course) }}"
                               class="px-4 py-2 rounded-full border text-gray-600 bg-gray-50 hover:bg-gray-100 text-sm">
                                Kembali
                            </a>
                            <button
                                type="submit"
                                class="px-5 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold
                                       hover:bg-blue-600 disabled:opacity-40 disabled:cursor-not-allowed"
                                :disabled="!scrolledBottom"
                            >
                                {{ $currentProgress->completed_at ? 'Tandai Selesai Lagi' : 'Tandai Selesai' }}
                            </button>
                        </form>

                        <p class="text-[11px] text-gray-400">
                            * Untuk materi teks: scroll sampai bawah (kalau ada scroll).  
                            * Untuk materi video: klik area video terlebih dahulu agar tombol selesai aktif.
                        </p>
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
