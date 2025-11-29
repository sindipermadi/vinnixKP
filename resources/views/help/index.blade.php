{{-- resources/views/help/index.blade.php --}}
<x-app-layout>
    @php
        $isStudent = request()->routeIs('student.*');
        $isMentor  = request()->routeIs('mentor.*');
    @endphp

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

<div class="hidden md:block">
    <a
        href="{{ request()->routeIs('student.*')
                ? route('student.help.index')
                : (request()->routeIs('mentor.*')
                    ? route('mentor.help.index')
                    : route('help.index')) }}"
        class="text-xs md:text-sm font-semibold text-gray-500 hover:text-blue-600"
    >
        Help Center
    </a>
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
                {{-- SIDEBAR: student / mentor --}}
                @if($isStudent)
                    @include('student.partials.sidebar')
                @elseif($isMentor)
                    @include('mentor.partials.sidebar')
                @endif

                {{-- KONTEN KANAN --}}
                <main class="flex-1 ml-0 lg:ml-0">
                    {{-- HEADER HELP --}}
                    <section class="mb-3">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                            Help
                        </h1>
                        <p class="text-sm text-gray-400">
                            what is your problem?
                        </p>
                    </section>

                    {{-- KARTU UTAMA HELP --}}
                    <section
                        class="bg-white rounded-3xl shadow-md border border-blue-100
                               p-5 md:p-7 flex flex-col
                               h-[calc(100vh-180px)]"
                    >
                        {{-- INTRO --}}
                        <div class="mb-6">
                            <h2 class="text-lg md:text-xl font-semibold text-gray-900">
                                We're here to help
                            </h2>
                            <p class="text-xs md:text-sm text-gray-500 mt-1">
                                Tell us your problem so we can get you the right help and support.
                            </p>
                        </div>

                        {{-- FORM SEARCH / INPUT MASALAH --}}
                        <form
                            method="GET"
                            action="{{ route(
                                $isStudent
                                    ? 'student.help.index'
                                    : ($isMentor ? 'mentor.help.index' : 'help.index')
                            ) }}"
                            x-data="{ query: @js($search) ?? '', max: 80 }"
                            class="space-y-2"
                        >
                            <div
                                class="flex items-center bg-[#e7f1ff] rounded-full px-4 py-2.5 shadow-inner
                                       focus-within:ring-2 focus-within:ring-blue-300
                                       focus-within:bg-[#dfe9ff]"
                            >
                                <svg class="w-4 h-4 text-gray-400 mr-3" xmlns="http://www.w3.org/2000/svg"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                                </svg>

                                <input
                                    type="text"
                                    name="q"
                                    maxlength="80"
                                    x-model="query"
                                    class="flex-1 bg-transparent border-none focus:ring-0 text-sm placeholder-gray-400"
                                    placeholder="Describe your issue here..."
                                >
                            </div>

                            <div class="flex items-center justify-between text-[11px] text-gray-400">
                                <span x-text="(max - (query ? query.length : 0)) + ' characters remaining'">
                                    80 characters remaining
                                </span>
                                <div class="space-x-2">
                                    <a href="#" class="hover:underline">privacy policy</a>
                                    <span>|</span>
                                    <a href="#" class="hover:underline">support policy</a>
                                </div>
                            </div>

                            <div class="pt-2">
                                <button
                                    type="submit"
                                    class="px-5 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold
                                           hover:bg-blue-600 active:scale-95 transition"
                                >
                                    Get Help
                                </button>
                            </div>
                        </form>

                        {{-- LIST ARTIKEL (AREA YANG SCROLL, BUKAN PAGE) --}}
                        <div class="mt-6 border-t border-gray-100 pt-4 flex-1 overflow-y-auto">
                            <h3 class="text-sm font-semibold text-gray-800 mb-3">
                                Help articles for you
                            </h3>

                            @if($articles->count())
                                <div class="space-y-2">
                                    @foreach ($articles as $article)
                                        <a
                                            href="{{ route(
                                                $isStudent
                                                    ? 'student.help.show'
                                                    : ($isMentor ? 'mentor.help.show' : 'help.show'),
                                                $article->id
                                            ) }}"
                                            class="block border border-gray-100 rounded-2xl px-4 py-3
                                                   bg-white hover:bg-gray-50 shadow-sm"
                                        >
                                            <h2 class="text-sm md:text-base font-semibold mb-1">
                                                {{ $article->title }}
                                            </h2>
                                            <p class="text-xs text-gray-500 line-clamp-2">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
                                            </p>

                                            @if ($article->tags)
                                                <div class="mt-1 flex flex-wrap gap-1">
                                                    @foreach (explode(',', $article->tags) as $tag)
                                                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-blue-50 text-blue-600">
                                                            #{{ trim($tag) }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>

                                <div class="mt-4">
                                    {{ $articles->links() }}
                                </div>
                            @else
                                <p class="text-xs text-gray-500">
                                    @if($search)
                                        Tidak ada artikel yang cocok dengan pencarianmu.
                                    @else
                                        Belum ada artikel bantuan.
                                    @endif
                                </p>
                            @endif
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
