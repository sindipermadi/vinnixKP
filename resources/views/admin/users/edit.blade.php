{{-- resources/views/admin/users/edit.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- ================= TOP BAR: LOGO + SEARCH + HELP ================= --}}
            <div class="mb-8 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
                {{-- KIRI: HAMBURGER (MOBILE) + LOGO TEKS --}}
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

                    {{-- V WORKSHOP – Admin --}}
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP <span class="text-gray-500">– Admin</span>
                    </div>
                </div>

                {{-- TENGAH + KANAN: SEARCH + HELP --}}
                <div class="flex items-center gap-4 md:flex-1">
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="flex-1">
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
                                placeholder="Cari data, job, atau bantuan admin..."
                            >
                        </div>
                    </form>

                    <div class="whitespace-nowrap hidden sm:block">
                        @if (Route::has('admin.help.index'))
                            <a href="{{ route('admin.help.index') }}"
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

            {{-- OVERLAY MOBILE SAAT SIDEBAR BUKA --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- ================= SIDEBAR KIRI (ADMIN) ================= --}}
                @include('admin.partials.sidebar')

                {{-- ================= KONTEN KANAN ================= --}}
                <main class="flex-1 relative">
                    {{-- Background konten (bisa kamu isi ringkasan / apa saja) --}}
                    <section class="space-y-2 mb-4">
                        <h1 class="text-xl md:text-2xl font-semibold text-gray-900">
                            Manage Users
                        </h1>
                        <p class="text-xs text-gray-500">
                            Sedang mengedit user: <span class="font-semibold">{{ $user->name }}</span>
                        </p>
                    </section>

                    {{-- MODAL EDIT MENGAMBANG --}}
                    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 px-4">
                        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-6 md:p-7 relative">
                            {{-- Tombol close --}}
                            <button
                                type="button"
                                onclick="window.location.href='{{ route('admin.users.index') }}'"
                                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-gray-200"
                            >
                                ✕
                            </button>

                            <h2 class="text-lg md:text-xl font-semibold text-gray-900 mb-1">
                                Edit User
                            </h2>
                            <p class="text-xs text-gray-500 mb-4">
                                Perbarui data akun dan status user.
                            </p>

                            {{-- Error validation --}}
                            @if ($errors->any())
                                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-xs rounded-2xl px-3 py-2">
                                    <ul class="list-disc list-inside space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
                                @csrf
                                @method('PUT')

                                <div class="space-y-1">
                                    <label class="text-xs font-semibold text-gray-700">Name</label>
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name', $user->name) }}"
                                        required
                                        class="w-full rounded-2xl border-gray-200 text-sm focus:ring-blue-300 focus:border-blue-400"
                                    >
                                </div>

                                <div class="space-y-1">
                                    <label class="text-xs font-semibold text-gray-700">Email</label>
                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email', $user->email) }}"
                                        required
                                        class="w-full rounded-2xl border-gray-200 text-sm focus:ring-blue-300 focus:border-blue-400"
                                    >
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div class="space-y-1">
                                        <label class="text-xs font-semibold text-gray-700">Role</label>
                                        <select
                                            name="role"
                                            class="w-full rounded-2xl border-gray-200 text-sm focus:ring-blue-300 focus:border-blue-400"
                                            required
                                        >
                                            <option value="admin"  @selected(old('role', $user->role) === 'admin')>Admin</option>
                                            <option value="mentor" @selected(old('role', $user->role) === 'mentor')>Mentor</option>
                                            <option value="student" @selected(old('role', $user->role) === 'student')>Student</option>
                                        </select>
                                    </div>

                                    <div class="space-y-1">
                                        <label class="text-xs font-semibold text-gray-700">Status</label>
                                        <select
                                            name="status"
                                            class="w-full rounded-2xl border-gray-200 text-sm focus:ring-blue-300 focus:border-blue-400"
                                            required
                                        >
                                            <option value="active"   @selected(old('status', $user->status) === 'active')>Active</option>
                                            <option value="inactive" @selected(old('status', $user->status) === 'inactive')>Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Optional: phone / city / dll kalau mau diedit juga --}}
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div class="space-y-1">
                                        <label class="text-xs font-semibold text-gray-700">Phone (opsional)</label>
                                        <input
                                            type="text"
                                            name="phone"
                                            value="{{ old('phone', $user->phone) }}"
                                            class="w-full rounded-2xl border-gray-200 text-sm focus:ring-blue-300 focus:border-blue-400"
                                        >
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-xs font-semibold text-gray-700">City (opsional)</label>
                                        <input
                                            type="text"
                                            name="city"
                                            value="{{ old('city', $user->city) }}"
                                            class="w-full rounded-2xl border-gray-200 text-sm focus:ring-blue-300 focus:border-blue-400"
                                        >
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-2 pt-2">
                                    <button
                                        type="button"
                                        onclick="window.location.href='{{ route('admin.users.index') }}'"
                                        class="px-4 py-2 rounded-full bg-gray-100 text-gray-700 text-xs md:text-sm font-semibold hover:bg-gray-200"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        class="px-4 py-2 rounded-full bg-blue-500 text-white text-xs md:text-sm font-semibold hover:bg-blue-600"
                                    >
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
