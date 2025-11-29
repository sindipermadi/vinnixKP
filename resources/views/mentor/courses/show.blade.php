{{-- resources/views/mentor/courses/show.blade.php --}}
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
                    <section class="mb-4 flex items-center justify-between">
                        <div>
                            <h1 class="text-xl md:text-2xl font-bold text-gray-900">
                                My Course Detail
                            </h1>
                            <p class="text-sm text-gray-500">
                                Lihat informasi course dan daftar mahasiswa yang mengikuti.
                            </p>
                        </div>

                        <a href="{{ route('mentor.courses.index') }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-full border border-gray-300 text-xs md:text-sm text-gray-700 hover:bg-gray-100">
                            ← Back to My Courses
                        </a>
                    </section>

                    {{-- CARD COURSE INFO --}}
                    <section class="bg-white rounded-3xl shadow-md border border-blue-50 p-6 mb-6">
                        <p class="text-[11px] text-gray-500 mb-1">Course</p>
                        <h2 class="text-lg md:text-xl font-bold text-blue-600 mb-2">
                            {{ $course->title }}
                        </h2>

                        @if($course->status ?? false)
                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[11px] font-semibold
                                {{ $course->status === 'active'
                                    ? 'bg-green-50 text-green-700'
                                    : 'bg-gray-100 text-gray-600' }}">
                                Status: {{ ucfirst($course->status) }}
                            </span>
                        @endif

                        <p class="text-sm text-gray-600 mt-4 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($course->description, 300) }}
                        </p>

                        <div class="mt-4 flex flex-wrap items-center gap-4 text-xs text-gray-500">
                            <div>
                                <span class="font-semibold text-gray-700">Mentor:</span>
                                <span>{{ auth()->user()->name }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Total students:</span>
                                <span>{{ $students->count() }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Created at:</span>
                                <span>{{ optional($course->created_at)->format('d M Y H:i') }}</span>
                            </div>
                        </div>
                    </section>

                    {{-- LIST STUDENTS --}}
                    <section class="bg-white rounded-3xl shadow-md border border-gray-100 p-6">
                        <h3 class="text-sm md:text-base font-semibold mb-4">
                            Enrolled Students
                        </h3>

                        @if($students->count())
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-xs md:text-sm">
                                    <thead>
                                        <tr class="border-b text-gray-500">
                                            <th class="py-2 pr-4">#</th>
                                            <th class="py-2 pr-4">Name</th>
                                            <th class="py-2 pr-4">Email</th>
                                            <th class="py-2 pr-4">Status</th>
                                            <th class="py-2 pr-4">Joined at</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($students as $index => $student)
                                            <tr class="border-b last:border-0 hover:bg-gray-50">
                                                <td class="py-2 pr-4 align-top">
                                                    {{ $index + 1 }}
                                                </td>
                                                <td class="py-2 pr-4 align-top">
                                                    <div class="font-semibold text-gray-800">
                                                        {{ $student->name }}
                                                    </div>
                                                </td>
                                                <td class="py-2 pr-4 align-top text-gray-600">
                                                    {{ $student->email }}
                                                </td>
                                                <td class="py-2 pr-4 align-top">
                                                    @php
                                                        $status = $student->pivot->status ?? null;
                                                    @endphp

                                                    @if($status)
                                                        <span class="inline-flex px-3 py-0.5 rounded-full text-[11px] font-semibold
                                                            @if($status === 'active')
                                                                bg-green-50 text-green-700
                                                            @elseif($status === 'completed')
                                                                bg-blue-50 text-blue-700
                                                            @else
                                                                bg-gray-100 text-gray-600
                                                            @endif
                                                        ">
                                                            {{ ucfirst($status) }}
                                                        </span>
                                                    @else
                                                        <span class="text-[11px] text-gray-400">-</span>
                                                    @endif
                                                </td>
                                                <td class="py-2 pr-4 align-top text-gray-600">
                                                    @if($student->pivot->created_at ?? false)
                                                        {{ \Carbon\Carbon::parse($student->pivot->created_at)->format('d M Y H:i') }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-xs text-gray-500">
                                Belum ada student yang mengikuti course ini.
                            </p>
                        @endif
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
