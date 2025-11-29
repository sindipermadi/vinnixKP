{{-- resources/views/mentor/courses/index.blade.php --}}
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
                        V WORKSHOP <span class="text-gray-500">– Mentor</span>
                    </div>
                </div>

                {{-- Search bar -> Help center mentor --}}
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
                            placeholder="Cari panduan untuk mentor..."
                        >
                    </form>

                    <a href="{{ route('mentor.help.index') }}"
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
                {{-- SIDEBAR MENTOR --}}
                @include('mentor.partials.sidebar')

                {{-- MAIN CONTENT --}}
                <main class="flex-1 ml-0 lg:ml-0">
                    {{-- HEADER --}}
                    <section class="mb-4">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                            My Courses
                        </h1>
                        <p class="text-sm text-gray-500">
                            Daftar course yang kamu ajar sebagai mentor.
                        </p>
                    </section>

                    {{-- LIST COURSES --}}
                    @if($courses->count())
                        <section class="grid md:grid-cols-2 gap-4">
                            @foreach($courses as $course)
                                <article class="bg-white rounded-3xl shadow-md border border-blue-50 p-5 flex flex-col justify-between">
                                    <div>
                                        <p class="text-[11px] text-gray-400 mb-1">
                                            Course yang kamu ajar
                                        </p>
                                        <h2 class="text-lg font-bold text-blue-600 leading-snug mb-2">
                                            {{ $course->title }}
                                        </h2>
                                        <p class="text-xs text-gray-500 mb-3 line-clamp-3">
                                            {{ \Illuminate\Support\Str::limit($course->description, 140) }}
                                        </p>
                                    </div>

<div class="flex items-center justify-between text-xs text-gray-500 mt-2">
    <div>
        <p class="font-semibold text-gray-700">
            {{ $course->students_count }} siswa terdaftar
        </p>
        <p>
            Dibuat: {{ $course->created_at?->format('d M Y') }}
        </p>
    </div>

    <div class="flex flex-col items-end gap-1">
        <a href="{{ route('mentor.courses.show', $course->id) }}"
           class="inline-flex px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold hover:bg-blue-600">
            Lihat detail
        </a>
        <a href="{{ route('mentor.courses.modules.index', $course) }}"
           class="inline-flex px-4 py-1.5 rounded-full border border-blue-500 text-blue-600 text-[11px] font-semibold hover:bg-blue-50">
            Kelola modul
        </a>
    </div>
</div>
                                </article>
                            @endforeach
                        </section>
                    @else
                        <section class="bg-white rounded-3xl shadow-md border border-dashed border-gray-300 p-6 text-center">
                            <p class="text-sm text-gray-600 font-semibold mb-1">
                                Belum ada course.
                            </p>
                            <p class="text-xs text-gray-500">
                                Minta admin untuk menambahkan course dan meng‑assign kamu sebagai mentornya.
                            </p>
                        </section>
                    @endif
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
