<x-app-layout>
    <div class="py-4 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- TOP BAR --}}
            <div class="mb-4 flex items-center justify-between gap-4">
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

                <div class="hidden md:block">
                    <a href="{{ route('student.forum.index') }}"
                       class="text-xs md:text-sm text-blue-600 hover:underline">
                        ← Kembali ke forum
                    </a>
                </div>
            </div>

            {{-- OVERLAY --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR: copy dari index / mentoring --}}
                @include('student.partials.sidebar')
                {{-- atau paste langsung <aside> ... </aside> yang sama --}}

                <main class="flex-1 ml-0 lg:ml-0">
                    <section class="mb-3">
                        <h1 class="text-2xl font-bold text-gray-900">Buat Thread Baru</h1>
                        <p class="text-sm text-gray-500">
                            Tulis pertanyaan atau diskusimu, pilih kategori yang sesuai agar mudah ditemukan mentor dan mahasiswa lain.
                        </p>
                    </section>

                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-5 md:p-6 max-w-3xl">
                        <form method="POST" action="{{ route('student.forum.store') }}" class="space-y-4">
                            @csrf

{{-- KATEGORI (CUSTOM DROPDOWN) --}}
@php
    $selectedCategory = null;

    if (old('category_id')) {
        $selectedCategory = $categories->firstWhere('id', old('category_id'));
    }

    if (! $selectedCategory) {
        $selectedCategory = $categories->first();
    }
@endphp

<div
    x-data="{
        open: false,
        selectedId: '{{ $selectedCategory?->id }}',
        selectedLabel: '{{ $selectedCategory?->name ?? 'Pilih kategori' }}',
        selectOption(id, label) {
            this.selectedId  = id;
            this.selectedLabel = label;
            this.open = false;
        }
    }"
    class="relative"
>
    {{-- hidden input untuk dikirim ke backend --}}
    <input type="hidden" name="category_id" x-model="selectedId">

    <label class="block text-xs font-semibold text-gray-700 mb-1">
        Kategori
    </label>

    {{-- tombol utama dropdown --}}
    <button
        type="button"
        @click="open = !open"
        @click.outside="open = false"
        class="w-full flex items-center justify-between px-4 py-2.5
               rounded-full border border-blue-200 bg-white
               text-sm text-gray-800
               focus:outline-none focus:ring-2 focus:ring-blue-300"
    >
        <span x-text="selectedLabel"></span>

        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-4 h-4 text-gray-400"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    {{-- menu opsi (overlay, tidak mengubah tinggi layout) --}}
    <div
        x-show="open"
        x-transition
        class="absolute z-20 mt-1 w-full bg-white rounded-2xl shadow-lg border border-blue-100 overflow-hidden"
    >
        @foreach($categories as $cat)
            <button
                type="button"
                @click="selectOption('{{ $cat->id }}', @js($cat->name))"
                class="w-full text-left px-4 py-2 text-sm
                       hover:bg-blue-50
                       flex items-center justify-between"
            >
                <span>{{ $cat->name }}</span>

                {{-- indikator selected --}}
                <span
                    x-show="selectedId == '{{ $cat->id }}'"
                    class="w-2 h-2 rounded-full bg-blue-500"
                ></span>
            </button>
        @endforeach
    </div>

    @error('category_id')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>


                            {{-- Judul --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">
                                    Judul thread
                                </label>
                                <input
                                    type="text"
                                    name="title"
                                    value="{{ old('title') }}"
                                    required
                                    class="w-full rounded-2xl border-gray-200 text-xs md:text-sm focus:ring-blue-300 focus:border-blue-400"
                                    placeholder="Contoh: Cara memulai karir sebagai Frontend Developer"
                                >
                                @error('title')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Body --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">
                                    Isi thread
                                </label>
                                <textarea
                                    name="body"
                                    rows="5"
                                    required
                                    class="w-full rounded-2xl border-gray-200 text-xs md:text-sm focus:ring-blue-300 focus:border-blue-400"
                                    placeholder="Ceritakan latar belakang, masalah yang kamu hadapi, dan detail lain yang perlu diketahui."
                                >{{ old('body') }}</textarea>
                                @error('body')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pt-2 flex items-center gap-3">
                                <button
                                    type="submit"
                                    class="px-6 py-2.5 rounded-full bg-blue-500 text-white text-sm font-semibold shadow hover:bg-blue-600"
                                >
                                    Post Thread
                                </button>
                                <a href="{{ route('student.forum.index') }}"
                                   class="text-xs text-gray-500 hover:text-blue-600">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
