<x-app-layout>
    <div class="py-4 bg-[#f3f5fb] min-h-screen">
        <div class="w-full px-4 sm:px-6 lg:px-10">
            {{-- TOP BAR --}}
            <div class="mb-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <a href="{{ route('student.mentoring.index') }}"
                       class="text-xs md:text-sm text-blue-600 hover:underline">
                        ← Kembali ke Mentoring
                    </a>
                </div>
            </div>

            <div class="flex gap-6 lg:gap-8">
                @include('student.partials.sidebar')

                <main class="flex-1 ml-0 lg:ml-0">
                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-5 md:p-6 max-w-3xl">
                        <h1 class="text-xl md:text-2xl font-bold text-gray-900 mb-2">
                            Detail Mentoring
                        </h1>

                        {{-- Flash message kalau ada --}}
                        @if(session('success'))
                            <div class="mb-3 bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-2 rounded-2xl">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="mb-3 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-2 rounded-2xl">
                                {{ session('error') }}
                            </div>
                        @endif

                        <p class="text-sm text-gray-600 mb-4 flex items-center justify-between">
                            <span>
                                Dengan <span class="font-semibold">{{ $session->mentor?->name }}</span>
                            </span>

                            {{-- ✅ Tombol tandai selesai di halaman detail --}}
                            @if(in_array($session->status, ['approved', 'ongoing', 'scheduled']))
                                <form
                                    method="POST"
                                    action="{{ route('student.mentoring.done', $session) }}"
                                    onsubmit="return confirm('Yakin mau menandai sesi ini sudah selesai?');"
                                >
                                    @csrf
                                    @method('PUT')
{{-- Tombol Tandai Selesai --}}
<button
    onclick="openConfirmModal()"
    class="px-4 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600 transition">
    Tandai selesai
</button>

                                </form>
                            @endif
                        </p>

                        <dl class="space-y-2 text-sm">
                            <div>
                                <dt class="font-semibold text-gray-700">Goal</dt>
                                <dd class="text-gray-800">{{ $session->goal }}</dd>
                            </div>

                            <div>
                                <dt class="font-semibold text-gray-700">Topic</dt>
                                <dd class="text-gray-800">{{ $session->topic }}</dd>
                            </div>

                            <div>
                                <dt class="font-semibold text-gray-700">Waktu</dt>
                                <dd class="text-gray-800">
                                    {{ $session->scheduled_at?->format('d M Y, H:i') ?? '-' }}
                                </dd>
                            </div>

                            <div>
                                <dt class="font-semibold text-gray-700">Status</dt>
                                <dd class="text-gray-800 capitalize">{{ $session->status }}</dd>
                            </div>

                            <div>
                                <dt class="font-semibold text-gray-700">Notes / Zoom Link</dt>
                                <dd class="text-gray-800 whitespace-pre-line">
                                    {{ $session->notes ?: 'Belum ada catatan dari mentor / admin.' }}
                                </dd>
                            </div>
                        </dl>
                    </section>
                    {{-- MODAL KONFIRMASI --}}
<div id="confirmModal"
     class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-6 w-80 shadow-xl text-center">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Konfirmasi</h2>
        <p class="text-sm text-gray-600 mb-4">
            Yakin mau menandai sesi ini sudah selesai?
        </p>

        <div class="flex justify-center gap-3">
            <form id="doneForm" method="POST"
                  action="{{ route('student.mentoring.done', $session) }}">
                @csrf
                @method('PUT')
                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-full text-sm font-semibold hover:bg-blue-700">
                    Ya, selesai
                </button>
            </form>

            <button
                onclick="closeConfirmModal()"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-full text-sm font-semibold hover:bg-gray-300">
                Batal
            </button>
        </div>
    </div>
</div>
<script>
    function openConfirmModal() {
        document.getElementById('confirmModal').classList.remove('hidden');
    }

    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.add('hidden');
    }
</script>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
