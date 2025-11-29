<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- ================= TOP BAR ================= --}}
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

                {{-- back link ke index help sesuai role --}}
                @php
                    if (request()->routeIs('student.*')) {
                        $backRoute = route('student.help.index');
                    } elseif (request()->routeIs('mentor.*')) {
                        $backRoute = route('mentor.help.index');
                    } elseif (auth()->check() && auth()->user()->role === 'admin') {
                        $backRoute = route('admin.help.index');
                    } else {
                        $backRoute = route('help.index');
                    }
                @endphp

                <a href="{{ $backRoute }}" class="hidden md:block text-xs md:text-sm text-blue-600 hover:underline">
                    ← Kembali ke help
                </a>
            </div>

            {{-- OVERLAY MOBILE --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR --}}
                @if (request()->routeIs('student.*'))
                    @include('student.partials.sidebar')
                @elseif (request()->routeIs('mentor.*') && view()->exists('mentor.partials.sidebar'))
                    @include('mentor.partials.sidebar')
                @elseif (auth()->check() && auth()->user()->role === 'admin')
                    {{-- admin biasanya punya sidebar sendiri, biarkan apa adanya / kosong di sini --}}
                    <div class="hidden lg:block w-64"></div>
                @else
                    <div class="hidden lg:block w-64"></div>
                @endif

                {{-- MAIN --}}
                <main class="flex-1 ml-0 lg:ml-0">
                    {{-- link back (mobile) --}}
                    <a href="{{ $backRoute }}" class="md:hidden text-xs text-blue-600 hover:underline mb-2 inline-block">
                        ← Kembali ke help
                    </a>

                    {{-- HEADER --}}
                    <section class="mb-4">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                            {{ $article->title }}
                        </h1>
                        @if ($article->tags)
                            <div class="mt-2 flex flex-wrap gap-1">
                                @foreach (explode(',', $article->tags) as $tag)
                                    @php
                                        if (request()->routeIs('student.*')) {
                                            $searchRoute = route('student.help.index', ['q' => trim($tag)]);
                                        } elseif (request()->routeIs('mentor.*')) {
                                            $searchRoute = route('mentor.help.index', ['q' => trim($tag)]);
                                        } else {
                                            $searchRoute = route('help.index', ['q' => trim($tag)]);
                                        }
                                    @endphp
                                    <a
                                        href="{{ $searchRoute }}"
                                        class="text-[10px] px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100"
                                    >
                                        #{{ trim($tag) }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    {{-- KARTU KONTEN --}}
                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-5 md:p-8">
                        <div class="prose prose-sm max-w-none text-sm text-gray-800">
                            {!! nl2br(e($article->content)) !!}
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
