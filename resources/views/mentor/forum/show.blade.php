{{-- resources/views/mentor/forum/show.blade.php --}}
<x-app-layout>
    <div class="py-4 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{
                sidebarOpen: false,
                showToast: false,
                toastMessage: '',
                replyToName: '',
                replyQuote: ''
            }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- INIT TOAST DARI FLASH MESSAGE --}}
            @if(session('success'))
                <div
                    x-init="
                        showToast = true;
                        toastMessage = @js(session('success'));
                        setTimeout(() => showToast = false, 3000);
                    "
                ></div>
            @endif

            {{-- TOAST MODERN, POSISI FIXED --}}
            <div
                x-show="showToast"
                x-transition
                class="fixed top-4 right-4 z-50"
                style="display: none;"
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

            {{-- TOP BAR SIMPLE --}}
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

                {{-- ❌ TIDAK ADA BUTTON "Kembali" LAGI, CUMA INI --}}
                <div class="hidden md:block">
                    <a href="{{ route('mentor.forum.index') }}"
                       class="text-xs md:text-sm text-blue-600 hover:underline">
                        ← Kembali ke forum
                    </a>
                </div>
            </div>

            {{-- OVERLAY UNTUK SIDEBAR MOBILE --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR (MENTOR) --}}
                @include('mentor.partials.sidebar')

                {{-- KONTEN KANAN --}}
                <main class="flex-1 ml-0 lg:ml-0">
                    {{-- HEADER THREAD --}}
                    <section class="mb-3">
                        {{-- tombol back kecil DIHILANGKAN, diganti top bar di atas --}}
                        <h1 class="text-xl md:text-2xl font-bold text-gray-900">
                            {{ $thread->title }}
                            @if($thread->status === 'solved')
                                <span
                                    class="ml-2 px-2 py-0.5 rounded-full bg-green-50 text-[11px] font-semibold text-green-700 border border-green-200">
                                    SOLVED
                                </span>
                            @endif
                        </h1>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $thread->user->name }} • {{ $thread->category->name }} •
                            {{ $thread->created_at?->format('d M Y H:i') }}
                        </p>
                    </section>

                    {{-- KARTU CHAT (TINGGI FIX, SCROLL DI DALAM) --}}
                    <section
                        class="bg-white rounded-3xl shadow-md border border-blue-100 p-4 md:p-6 flex flex-col h-[calc(100vh-190px)]"
                    >
                        {{-- AREA CHAT --}}
                        <div class="flex-1 overflow-y-auto pr-1 space-y-4">
                            {{-- Bubble utama (thread) --}}
                            <div class="flex items-start gap-3">
                                <div
                                    class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-[11px] font-semibold text-blue-700">
                                    {{ \Illuminate\Support\Str::of($thread->user->name)->split('/\s+/')->map(fn($p) => mb_substr($p,0,1))->implode('') }}
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-800">
                                        {{ $thread->user->name }}
                                    </p>
                                    <div
                                        class="mt-1 inline-block max-w-xl bg-blue-50 rounded-2xl px-3 py-2 text-xs text-gray-800">
                                        {!! nl2br(e($thread->body)) !!}
                                    </div>
                                </div>
                            </div>

                            {{-- Balasan --}}
                            @forelse($replies as $reply)
                                @php
                                    $isMe = $reply->user_id === auth()->id();
                                @endphp

                                <div class="flex items-start gap-3 {{ $isMe ? 'justify-end' : '' }}">
                                    @unless($isMe)
                                        <div
                                            class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-[10px] font-semibold text-blue-700">
                                            {{ \Illuminate\Support\Str::of($reply->user->name)->split('/\s+/')->map(fn($p) => mb_substr($p,0,1))->implode('') }}
                                        </div>
                                    @endunless

                                    <div class="max-w-xl {{ $isMe ? 'text-right' : 'text-left' }}">
                                        <p class="text-[11px] font-semibold text-gray-700">
                                            {{ $reply->user->name }}
                                            @if($reply->is_solution)
                                                <span
                                                    class="ml-1 px-2 py-0.5 rounded-full bg-green-50 text-[10px] font-semibold text-green-700 border border-green-200">
                                                    SOLUSI
                                                </span>
                                            @endif
                                        </p>
                                        <div class="mt-1 inline-block rounded-2xl px-3 py-2 text-xs
                                            {{ $isMe ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-800' }}">
                                            {!! nl2br(e($reply->body)) !!}
                                        </div>
                                        <p class="text-[10px] text-gray-400 mt-1">
                                            {{ $reply->created_at?->diffForHumans() }}
                                        </p>

                                        <div class="mt-1 flex gap-2 {{ $isMe ? 'justify-end' : 'justify-start' }}">
                                            {{-- tombol Reply (UI saja, tetap kirim ke form bawah) --}}
                                            <button
                                                type="button"
                                                class="text-[10px] text-blue-600 hover:underline"
                                                @click="
                                                    replyToName = '{{ addslashes($reply->user->name) }}';
                                                    replyQuote = '{{ addslashes(Str::limit($reply->body, 150)) }}';
                                                    $nextTick(() => {
                                                        const ta = document.getElementById('reply-textarea');
                                                        if (ta) { ta.focus(); ta.scrollIntoView({behavior: 'smooth', block: 'center'}); }
                                                    });
                                                "
                                            >
                                                Balas
                                            </button>

                                            {{-- tombol Tandai sebagai solusi (MENTOR) --}}
                                            @if(! $reply->is_solution && $thread->status !== 'solved')
                                                <form method="POST"
                                                      action="{{ route('mentor.forum.mark-solution', [$thread->id, $reply->id]) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <button
                                                        type="submit"
                                                        class="text-[10px] text-green-700 hover:underline">
                                                        Tandai sebagai solusi
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>

                                    @if($isMe)
                                        <div
                                            class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-[10px] font-semibold text-white">
                                            {{ \Illuminate\Support\Str::of($reply->user->name)->split('/\s+/')->map(fn($p) => mb_substr($p,0,1))->implode('') }}
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <p class="text-xs text-gray-500 mt-4">
                                    Belum ada balasan. Jadilah yang pertama membalas thread ini.
                                </p>
                            @endforelse
                        </div>

                        {{-- PREVIEW REPLY TO (kalau klik "Balas") --}}
                        <template x-if="replyToName">
                            <div class="mt-2 mb-1 text-[11px] text-gray-500 border-t border-gray-100 pt-2">
                                Membalas: <span class="font-semibold" x-text="replyToName"></span>
                                <div class="mt-1 text-[10px] bg-gray-50 border border-gray-200 rounded-xl px-3 py-1 line-clamp-2"
                                     x-text="replyQuote">
                                </div>
                            </div>
                        </template>

                        {{-- FORM REPLY (MENTOR) --}}
                        <form
                            action="{{ route('mentor.forum.reply', $thread->id) }}"
                            method="POST"
                            class="mt-3 border-t border-gray-100 pt-3 flex items-end gap-2"
                        >
                            @csrf
                            <div class="flex-1">
                                <textarea
                                    id="reply-textarea"
                                    name="body"
                                    rows="2"
                                    required
                                    class="w-full text-xs md:text-sm rounded-2xl border-gray-200 focus:ring-blue-300 focus:border-blue-400 resize-none"
                                    placeholder="Ketik balasanmu di sini..."
                                >{{ old('body') }}</textarea>
                            </div>
                            <button
                                type="submit"
                                class="px-4 py-2 rounded-full bg-blue-500 text-white text-xs md:text-sm font-semibold shadow hover:bg-blue-600"
                            >
                                Kirim
                            </button>
                        </form>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
