{{-- resources/views/student/courses/index.blade.php --}}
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
                            placeholder="Cari panduan atau bantuan..."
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
                <main class="flex-1 ml-0 lg:ml-0 space-y-4">
                    {{-- HEADER --}}
                    <section class="flex items-center justify-between mb-2">
                        <div>
                            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                                Courses
                            </h1>
                            <p class="text-sm text-gray-500">
                                Daftar course yang tersedia di Vinix7.
                            </p>
                        </div>

                        <a href="{{ route('student.dashboard') }}"
                           class="text-xs md:text-sm text-blue-600 hover:underline">
                            ← Kembali ke dashboard
                        </a>
                    </section>

                    {{-- FLASH MESSAGE --}}
                    @if(session('success'))
                        <div class="rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- LIST COURSES --}}
                    @if($courses->count())
                        <section class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
                            @foreach($courses as $course)
                                @php
                                    $isEnrolled = in_array($course->id, $enrolledIds ?? []);
                                @endphp
                                <article class="bg-white rounded-3xl shadow-md border border-blue-50 p-5 flex flex-col justify-between">
                                    <div>
                                        <p class="text-[11px] text-gray-400 mb-1">
                                            {{ $isEnrolled ? 'Enrolled Course' : 'Available Course' }}
                                        </p>
                                        <h2 class="text-lg font-bold text-blue-600 leading-snug mb-1">
                                            {{ $course->title }}
                                        </h2>
                                        <p class="text-xs text-gray-500 mb-2 line-clamp-3">
                                            {{ \Illuminate\Support\Str::limit($course->description, 120) }}
                                        </p>
                                        <p class="text-[11px] text-gray-500">
                                            Mentor:
                                            <span class="font-semibold">
                                                {{ $course->mentor->name ?? '-' }}
                                            </span>
                                        </p>
                                    </div>

                                    <div class="mt-4 flex items-center justify-between">
                                        <a href="{{ route('student.courses.show', $course->id) }}"
                                           class="inline-flex items-center px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold shadow hover:bg-blue-600">
                                            View detail
                                        </a>

                                        @if($isEnrolled)
                                            <span class="text-[11px] font-semibold text-green-600 flex items-center gap-1">
                                                ✓ Enrolled
                                            </span>
                                        @else
                                            <form method="POST" action="{{ route('student.courses.enroll', $course->id) }}">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center px-3 py-1 rounded-full border border-blue-500 text-blue-600 text-[11px] font-semibold hover:bg-blue-50">
                                                    Enroll course
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </section>

                        <div class="mt-4">
                            {{ $courses->links() }}
                        </div>
                    @else
                        <section class="bg-white rounded-3xl shadow-md border border-dashed border-gray-300 p-6 text-center">
                            <p class="text-sm text-gray-600 font-semibold mb-1">
                                Belum ada course yang tersedia.
                            </p>
                            <p class="text-xs text-gray-500">
                                Coba lagi nanti ya. Course baru akan muncul di sini kalau sudah dibuat admin.
                            </p>
                        </section>
                    @endif
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
