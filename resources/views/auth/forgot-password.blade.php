<x-guest-layout>
    <div class="w-full flex items-center justify-center px-6 md:px-16 lg:px-24 py-10">
        <div class="max-w-xl w-full bg-white/80 border border-gray-100 rounded-2xl shadow-md px-6 py-8">
            <h1 class="text-2xl md:text-3xl font-semibold mb-3">
                Lupa Kata Sandi?
            </h1>

            <p class="text-sm text-gray-500 mb-6">
                Tenang, itu hal yang wajar. Masukkan email yang terdaftar dan kami akan mengirimkan
                link untuk mengatur ulang kata sandi kamu.
            </p>

            {{-- Status pesan (link reset sudah dikirim) --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div class="space-y-1.5">
                    <label for="email" class="text-sm font-medium text-gray-700">
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="block w-full bg-gray-100 px-3 py-2.5 text-sm border border-transparent focus:border-blue-500 focus:ring-blue-500 rounded-none outline-none"
                    >

                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
                </div>

                <button
                    type="submit"
                    class="w-full h-11 rounded-full bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold flex items-center justify-center shadow-md"
                >
                    Kirim Link Reset Kata Sandi
                </button>
            </form>

            <div class="mt-6 text-xs text-gray-500 flex items-center justify-between">
                <span>Ingat kata sandi?</span>
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">
                    Kembali ke halaman masuk
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
