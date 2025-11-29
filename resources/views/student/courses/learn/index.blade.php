{{-- resources/views/student/courses/learn/index.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- TOP BAR --}}
            <div class="mb-8 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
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
                            <h1 class="text-2xl font-semibold text-gray-900">
                                {{ $course->title }}
                            </h1>
                            <p class="text-sm text-gray-500">
                                Pilih module dan mulai belajar.
                            </p>
                        </div>

                        <a href="{{ route('student.courses.show', $course) }}"
                           class="text-xs md:text-sm text-blue-600 hover:underline">
                            ← Kembali ke detail course
                        </a>
                    </div>

                    @if(session('status'))
                        <div class="rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="bg-white rounded-3xl shadow-md p-5">
                        @if($modules->count())
                            <ol class="space-y-3">
                                @foreach($modules as $module)
                                    @php
                                        $p = $progress[$module->id] ?? null;
                                    @endphp
                                    <li class="flex items-center justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">
                                                {{ $module->position }}. {{ $module->title }}
                                            </p>
                                            <p class="text-[11px] text-gray-500">
                                                Tipe:
                                                {{ $module->content_type === 'video' ? 'Video' : 'Teks' }}
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            @if($p && $p->completed_at)
                                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                                    Selesai
                                                </span>
                                            @endif

                                            <a href="{{ route('student.courses.learn.show', [$course, $module]) }}"
                                               class="px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold">
                                                Mulai / Lanjut
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <p class="text-sm text-gray-500">
                                Belum ada modul yang dibuat untuk course ini.
                            </p>
                        @endif
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
