{{-- resources/views/admin/help/create-category.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10 relative"
        >
            {{-- TOP BAR copy --}}
            <div class="mb-8 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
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
                        V WORKSHOP <span class="text-gray-500">– Admin</span>
                    </div>
                </div>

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
                        <span class="text-xs md:text-sm font-semibold text-gray-400">
                            Help
                        </span>
                    </div>
                </div>
            </div>

            {{-- overlay sidebar mobile --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                @include('admin.partials.sidebar')

                <main class="flex-1 flex items-center justify-center">
                    <div class="w-full max-w-lg">
                        <div class="bg-white rounded-3xl shadow-2xl p-6 md:p-7 relative">
                            <a href="{{ route('admin.help.index') }}"
                               class="absolute top-4 right-5 text-gray-400 hover:text-gray-700 text-xl">
                                &times;
                            </a>

                            <h1 class="text-xl md:text-2xl font-semibold text-gray-900 mb-1">
                                Tambah Kategori Help
                            </h1>
                            <p class="text-xs md:text-sm text-gray-500 mb-4">
                                Atur pengelompokan artikel help dengan kategori.
                            </p>

                            <form action="{{ route('admin.help.category.store') }}" method="POST" class="space-y-4 mt-2">
                                @csrf

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Kategori
                                    </label>
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name') }}"
                                        class="w-full rounded-full border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm px-4 py-2"
                                        required
                                    >
                                    @error('name')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex justify-end gap-3 pt-3">
                                    <a href="{{ route('admin.help.index') }}"
                                       class="px-4 py-2 rounded-full border text-gray-600 bg-gray-50 hover:bg-gray-100 text-sm">
                                        Batal
                                    </a>
                                    <button
                                        type="submit"
                                        class="px-5 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600"
                                    >
                                        Simpan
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
