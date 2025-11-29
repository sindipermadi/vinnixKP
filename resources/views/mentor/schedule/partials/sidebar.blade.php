@php
    $routeName = \Illuminate\Support\Facades\Route::currentRouteName();
@endphp

<aside
    class="fixed inset-y-0 left-0 z-40 w-64 bg-blue-500 text-white
           py-8 px-6 flex flex-col justify-between shadow-xl
           rounded-r-3xl transform transition-transform duration-200
           -translate-x-full
           lg:static lg:translate-x-0 lg:rounded-3xl lg:h-auto"
    :class="{ 'translate-x-0': sidebarOpen }"
>
    <div>
        {{-- Logo --}}
        <div class="flex items-center gap-2 mb-10">
            <span class="text-2xl font-extrabold tracking-tight">
                <span class="text-white">VINIX</span><span class="text-yellow-300">7</span>
            </span>
        </div>

        {{-- Menu --}}
        <nav class="space-y-3 text-sm">
            {{-- Dashboard --}}
            <a href="{{ route('mentor.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ $routeName === 'mentor.dashboard'
                            ? 'bg-white/20 font-semibold'
                            : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M4 10a1 1 0 0 1 .4-.8l7-5a1 1 0 0 1 1.2 0l7 5a1 1 0 0 1 .4.8V19a1 1 0 0 1-1 1h-5v-5H10v5H5a1 1 0 0 1-1-1Z"/>
                    </svg>
                </span>
                <span>Dashboard</span>
            </a>

            {{-- Mentoring --}}
            <a href="{{ route('mentor.mentoring.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ str_starts_with($routeName, 'mentor.mentoring.')
                            ? 'bg-white/20 font-semibold'
                            : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M5 5h14a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1h-4l-3 3-3-3H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
                    </svg>
                </span>
                <span>Mentoring</span>
            </a>

            {{-- Schedule --}}
            <a href="{{ route('mentor.schedule.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ str_starts_with($routeName, 'mentor.schedule.')
                            ? 'bg-white/20 font-semibold'
                            : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M7 4a1 1 0 0 1 2 0v1h6V4a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v2H4V7a2 2 0 0 1 2-2h1V4Zm-3 7h18v7a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-7Z"/>
                    </svg>
                </span>
                <span>Schedule</span>
            </a>

            {{-- Courses --}}
            <a href="{{ route('mentor.courses.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ str_starts_with($routeName, 'mentor.courses.')
                            ? 'bg-white/20 font-semibold'
                            : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M4 6a2 2 0 0 1 2-2h12a1 1 0 0 1 .8 1.6L16 10l2.8 4.4A1 1 0 0 1 18 16H6a2 2 0 0 1-2-2V6Z"/>
                    </svg>
                </span>
                <span>Courses</span>
            </a>

            {{-- Forum --}}
            <a href="{{ route('mentor.forum.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ str_starts_with($routeName, 'mentor.forum.')
                            ? 'bg-white/20 font-semibold'
                            : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H9l-3.5 3.5A1 1 0 0 1 4 17.8V5Z"/>
                    </svg>
                </span>
                <span>Forum</span>
            </a>

            {{-- Help Center (viewer yang sama tapi prefix mentor.help.*) --}}
            <a href="{{ route('mentor.help.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ str_starts_with($routeName, 'mentor.help.')
                            ? 'bg-white/20 font-semibold'
                            : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2Zm1 15h-2v-2h2Zm1.07-7.75-.9.92A2.493 2.493 0 0 0 12 13h-1v-1a3.489 3.489 0 0 1 1.03-2.47l1.2-1.2A1.5 1.5 0 1 0 11.5 6H10a2 2 0 0 1 4 0 3.007 3.007 0 0 1-0.93 2.25Z"/>
                    </svg>
                </span>
                <span>Help Center</span>
            </a>

            {{-- Profile (pakai route umum) --}}
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full hover:bg-white/15">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M12 3a4 4 0 1 1 0 8 4 4 0 0 1 0-8Zm0 10c4.418 0 8 2.239 8 5v1H4v-1c0-2.761 3.582-5 8-5Z"/>
                    </svg>
                </span>
                <span>Profile</span>
            </a>
        </nav>
    </div>

    {{-- Tombol Logout --}}
    <div class="mt-8">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="w-full flex items-center gap-3 px-3 py-2 rounded-full hover:bg-white/15 text-sm"
            >
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M10 4a1 1 0 0 1 1 1v3h-2V6H5v12h4v-2h2v3a1 1 0 0 1-1 1H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h6Zm5.293 3.293L18.586 10H11v2h7.586l-3.293 2.707L16 16l5-4-5-4-.707.293Z"/>
                    </svg>
                </span>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
