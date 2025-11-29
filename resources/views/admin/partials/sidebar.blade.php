{{-- resources/views/admin/partials/sidebar.blade.php --}}
@php
    $routeName = request()->route()->getName();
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
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ str_starts_with($routeName, 'admin.dashboard') ? 'bg-white/20 font-semibold' : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M4 10a1 1 0 0 1 .4-.8l7-5a1 1 0 0 1 1.2 0l7 5a1 1 0 0 1 .4.8V19a1 1 0 0 1-1 1h-5v-5H10v5H5a1 1 0 0 1-1-1Z"/>
                    </svg>
                </span>
                <span>Dashboard</span>
            </a>

            {{-- Mentoring --}}
            <a href="{{ route('admin.mentoring.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ str_starts_with($routeName, 'admin.mentoring.') ? 'bg-white/20 font-semibold' : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M5 5h14a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1h-4l-3 3-3-3H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
                    </svg>
                </span>
                <span>Mentoring</span>
            </a>

            {{-- Jobs --}}
            <a href="{{ route('admin.jobs.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ str_starts_with($routeName, 'admin.jobs.') ? 'bg-white/20 font-semibold' : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M9 4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1h3a2 2 0 0 1 2 2v3H2V7a2 2 0 0 1 2-2h3V4Zm2 1h2V4h-2v1Zm-9 7h20v6a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-6Z"/>
                    </svg>
                </span>
                <span>Jobs</span>
            </a>

            {{-- Users --}}
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ str_starts_with($routeName, 'admin.users.') ? 'bg-white/20 font-semibold' : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M7 7a3 3 0 1 1 6 0 3 3 0 0 1-6 0Zm7.5 3a2.5 2.5 0 1 1 5 0 2.5 2.5 0 0 1-5 0ZM4 14a3 3 0 0 1 3-3h2a3 3 0 0 1 3 3v1H4v-1Zm9 1a3 3 0 0 1 3-3h1a3 3 0 0 1 3 3v1h-7v-1Z"/>
                    </svg>
                </span>
                <span>Users</span>
            </a>

            {{-- Courses --}}
            <a href="{{ route('admin.courses.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ str_starts_with($routeName, 'admin.courses.') ? 'bg-white/20 font-semibold' : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M4 6a2 2 0 0 1 2-2h12v2H6v8h12v2H6a2 2 0 0 1-2-2V6Zm6 3h8v2h-8V9Z"/>
                    </svg>
                </span>
                <span>Courses</span>
            </a>

            {{-- Forum Categories --}}
            <a href="{{ route('admin.forum-categories.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ str_starts_with($routeName, 'admin.forum-categories.') ? 'bg-white/20 font-semibold' : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M4 4h16v4H4V4Zm0 6h10v4H4v-4Zm0 6h16v4H4v-4Z"/>
                    </svg>
                </span>
                <span>Forum Categories</span>
            </a>

            {{-- Profile (global) --}}
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-full
                      {{ $routeName === 'profile.edit' ? 'bg-white/20 font-semibold' : 'hover:bg-white/15' }}">
                <span class="w-5 h-5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="currentColor" class="w-5 h-5">
                        <path d="M12 3a4 4 0 1 1 0 8 4 4 0 0 1 0-8Zm0 10c4.418 0 8 2.239 8 5v1H4v-1c0-2.761 3.582-5 8-5Z"/>
                    </svg>
                </span>
                <span>Profile</span>
            </a>

            {{-- Help Management --}}
            @if (Route::has('admin.help.index'))
                <a href="{{ route('admin.help.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-full
                          {{ str_starts_with($routeName, 'admin.help.') ? 'bg-white/20 font-semibold' : 'hover:bg-white/15' }}">
                    <span class="w-5 h-5">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                             fill="currentColor" class="w-5 h-5">
                            <path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2Zm1 15h-2v-2h2Zm1.07-5.25-.9.92A1.49 1.49 0 0 0 13 14h-2v-.5a3.07 3.07 0 0 1 .88-2.17l1.24-1.26A1.5 1.5 0 1 0 11 8H9a3 3 0 1 1 5.07 2.75Z"/>
                        </svg>
                    </span>
                    <span>Help Management</span>
                </a>
            @endif
        </nav>
    </div>

    {{-- Logout --}}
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
