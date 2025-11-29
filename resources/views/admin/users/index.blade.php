<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            class="w-full px-4 sm:px-6 lg:px-10"
            x-data="{
                sidebarOpen: false,

                // TOAST
                showToast: false,
                toastMessage: '',

                // EDIT MODAL
                showEdit: false,
                editAction: '',
                editForm: {
                    name: '',
                    email: '',
                    role: 'student',
                    status: 'active',
                },

                // DELETE MODAL
                showDelete: false,
                deleteAction: '',
                deleteName: '',

                openEdit(payload) {
                    this.showEdit = true;
                    this.editAction = payload.action;
                    this.editForm.name   = payload.name;
                    this.editForm.email  = payload.email;
                    this.editForm.role   = payload.role;
                    this.editForm.status = payload.status;
                },

                openDelete(payload) {
                    this.showDelete  = true;
                    this.deleteAction = payload.action;
                    this.deleteName   = payload.name;
                },

                showToastMessage(msg) {
                    this.toastMessage = msg;
                    this.showToast = true;
                    setTimeout(() => this.showToast = false, 3000);
                }
            }"
        >
            {{-- INIT TOAST DARI FLASH SUCCESS --}}
            @if(session('success'))
                <div x-init="showToastMessage(@js(session('success')))"></div>
            @endif

            {{-- TOAST MODERN --}}
            <div
                x-show="showToast"
                x-transition
                style="display: none;"
                class="fixed top-4 right-4 z-50"
            >
                <div class="flex items-center gap-3 bg-white border border-green-200 rounded-2xl shadow-lg px-4 py-3">
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                             class="w-5 h-5 text-green-600">
                            <path fill-rule="evenodd"
                                  d="M2.25 12a9.75 9.75 0 1119.5 0 9.75 9.75 0 01-19.5 0zm14.28-2.03a.75.75 0 00-1.06-1.06L11 13.44l-2.47-2.47a.75.75 0 10-1.06 1.06l3 3a.75.75 0 001.06 0l5-5z"
                                  clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="text-sm">
                        <p class="font-semibold text-gray-800" x-text="toastMessage"></p>
                    </div>
                </div>
            </div>

            {{-- ================= TOP BAR: LOGO + SEARCH + HELP ================= --}}
            <div class="mb-8 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
                {{-- KIRI: HAMBURGER (MOBILE) + LOGO TEKS --}}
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

                    {{-- V WORKSHOP – Admin --}}
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP <span class="text-gray-500">– Admin</span>
                    </div>
                </div>

                {{-- TENGAH + KANAN: SEARCH + HELP --}}
                <div class="flex items-center gap-4 md:flex-1">
                    {{-- Search global admin (dummy ke dashboard) --}}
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

            @php
                /** @var \App\Models\User|null $admin */
                $admin = auth()->user();
                $today = \Carbon\Carbon::now()->translatedFormat('d F Y');
            @endphp

            {{-- OVERLAY MOBILE SAAT SIDEBAR BUKA --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR: pakai sidebar admin yang sama --}}
                @include('admin.partials.sidebar', ['active' => 'users'])

                {{-- ================= KONTEN KANAN ================= --}}
                <main class="flex-1 space-y-6">
                    {{-- HEADER HALAMAN --}}
                    <section class="flex items-center justify-between">
                        <div>
                            <h1 class="text-xl font-semibold text-gray-900">
                                Manage Users
                            </h1>
                            <p class="text-xs text-gray-500">
                                Kelola data akun admin, mentor, dan student.
                            </p>
                        </div>

                        {{-- FILTER ROLE --}}
                        <form method="GET" class="flex items-center gap-2 text-sm">
                            <select name="role"
                                    class="rounded-full border-gray-300 text-sm px-3 py-1.5">
                                <option value="">All roles</option>
                                <option value="admin"   {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="mentor"  {{ request('role') === 'mentor' ? 'selected' : '' }}>Mentor</option>
                                <option value="student" {{ request('role') === 'student' ? 'selected' : '' }}>Student</option>
                            </select>
                            <button
                                class="px-3 py-1.5 rounded-full bg-blue-500 text-white text-xs font-semibold">
                                Filter
                            </button>
                        </form>
                    </section>

                    {{-- CARD TABEL USERS --}}
                    <section class="bg-white rounded-3xl shadow-md p-5">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                <tr class="border-b">
                                    <th class="py-2 text-left">Name</th>
                                    <th class="py-2 text-left">Email</th>
                                    <th class="py-2 text-left">Role</th>
                                    <th class="py-2 text-left">Status</th>
                                    <th class="py-2 text-left">Created</th>
                                    <th class="py-2 text-left">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($users as $user)
                                    <tr class="border-b last:border-0">
                                        <td class="py-2">{{ $user->name }}</td>
                                        <td class="py-2">{{ $user->email }}</td>
                                        <td class="py-2 capitalize">{{ $user->role }}</td>
                                        <td class="py-2">
                                            <span class="inline-flex px-3 py-0.5 rounded-full text-xs font-semibold
                                                {{ $user->status === 'active'
                                                    ? 'bg-green-100 text-green-700'
                                                    : 'bg-gray-200 text-gray-700' }}">
                                                {{ ucfirst($user->status) }}
                                            </span>
                                        </td>
                                        <td class="py-2 text-xs text-gray-500">
                                            {{ $user->created_at?->format('d M Y') }}
                                        </td>
                                        <td class="py-2">
                                            <div class="flex flex-wrap gap-2">
                                                {{-- EDIT: buka modal card --}}
                                                <button
                                                    type="button"
                                                    class="px-3 py-1 rounded-full bg-blue-500 text-white text-xs font-semibold"
                                                    @click.prevent="openEdit(@js([
                                                        'action' => route('admin.users.update', $user),
                                                        'name'   => $user->name,
                                                        'email'  => $user->email,
                                                        'role'   => $user->role,
                                                        'status' => $user->status,
                                                    ]))"
                                                >
                                                    Edit
                                                </button>

                                                {{-- TOGGLE STATUS --}}
                                                <form method="POST"
                                                      action="{{ route('admin.users.toggle-status', $user) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="px-3 py-1 rounded-full text-xs font-semibold
                                                                {{ $user->status === 'active'
                                                                    ? 'bg-yellow-100 text-yellow-700'
                                                                    : 'bg-green-100 text-green-700' }}">
                                                        {{ $user->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>

                                                {{-- HAPUS: buka modal konfirmasi modern --}}
                                                <button
                                                    type="button"
                                                    class="px-3 py-1 rounded-full bg-red-500 text-white text-xs font-semibold"
                                                    @click.prevent="openDelete(@js([
                                                        'action' => route('admin.users.destroy', $user),
                                                        'name'   => $user->name,
                                                    ]))"
                                                >
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-4 text-center text-gray-500">
                                            Belum ada user.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $users->withQueryString()->links() }}
                        </div>
                    </section>
                </main>
            </div>

            {{-- ========= MODAL EDIT USER (CARD MENGAMBANG) ========= --}}
            <div
                x-show="showEdit"
                x-transition.opacity
                class="fixed inset-0 z-40 flex items-center justify-center bg-black/40"
                style="display: none;"
            >
                <div
                    x-transition
                    class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-6"
                >
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">
                        Edit User
                    </h2>

                    <form method="POST" :action="editAction" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-gray-700">Name</label>
                            <input type="text"
                                   name="name"
                                   x-model="editForm.name"
                                   class="w-full rounded-2xl border-gray-300 text-sm focus:ring-blue-300 focus:border-blue-400"
                                   required>
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-gray-700">Email</label>
                            <input type="email"
                                   name="email"
                                   x-model="editForm.email"
                                   class="w-full rounded-2xl border-gray-300 text-sm focus:ring-blue-300 focus:border-blue-400"
                                   required>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="text-xs font-semibold text-gray-700">Role</label>
                                <select
                                    name="role"
                                    x-model="editForm.role"
                                    class="w-full rounded-2xl border-gray-300 text-sm focus:ring-blue-300 focus:border-blue-400"
                                    required
                                >
                                    <option value="admin">Admin</option>
                                    <option value="mentor">Mentor</option>
                                    <option value="student">Student</option>
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs font-semibold text-gray-700">Status</label>
                                <select
                                    name="status"
                                    x-model="editForm.status"
                                    class="w-full rounded-2xl border-gray-300 text-sm focus:ring-blue-300 focus:border-blue-400"
                                    required
                                >
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button
                                type="button"
                                class="px-4 py-2 rounded-full border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50"
                                @click="showEdit = false"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                class="px-4 py-2 rounded-full bg-blue-500 text-white text-xs font-semibold hover:bg-blue-600"
                            >
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ========= MODAL KONFIRMASI HAPUS ========= --}}
            <div
                x-show="showDelete"
                x-transition.opacity
                class="fixed inset-0 z-40 flex items-center justify-center bg-black/40"
                style="display: none;"
            >
                <div
                    x-transition
                    class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-6"
                >
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-full bg-red-100 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                 fill="currentColor" class="w-5 h-5 text-red-600">
                                <path fill-rule="evenodd"
                                      d="M12 2.25a9.75 9.75 0 1 0 9.75 9.75A9.76 9.76 0 0 0 12 2.25Zm.75 5.25a.75.75 0 0 0-1.5 0v5a.75.75 0 0 0 1.5 0Zm0 7.5a.75.75 0 1 0-1.5 0 .75.75 0 0 0 1.5 0Z"
                                      clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">
                                Hapus user?
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                Yakin ingin menghapus user
                                <span class="font-semibold text-gray-800" x-text="deleteName"></span>?
                                Aksi ini tidak bisa dibatalkan.
                            </p>
                        </div>
                    </div>

                    <form method="POST" :action="deleteAction" class="mt-4 flex justify-end gap-2">
                        @csrf
                        @method('DELETE')

                        <button
                            type="button"
                            class="px-4 py-2 rounded-full border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50"
                            @click="showDelete = false"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-full bg-red-500 text-white text-xs font-semibold hover:bg-red-600"
                        >
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
