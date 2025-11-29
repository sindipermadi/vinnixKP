<x-guest-layout>
    <div
        x-data="{ showGoogle:false, showFacebook:false }"
        class="w-full flex flex-col md:flex-row items-stretch
               px-6 md:px-16 lg:px-24
               py-6 md:py-8
               min-h-[calc(100vh-140px)]"
    >
        {{-- KIRI: Form Login --}}
        <div class="w-full md:w-1/2 flex flex-col justify-center">
            <div class="max-w-md w-full">
                <h1 class="text-3xl md:text-4xl font-semibold leading-snug mb-5">
                    Mari Belajar dan Asah Skill Kamu
                </h1>

                <x-auth-session-status class="mb-3" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    {{-- Email --}}
                    <div class="space-y-1.5">
                        <label for="email" class="text-sm font-medium text-gray-700">
                            Email
                        </label>

                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                ✉️
                            </span>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                class="block w-full bg-gray-100 pl-10 pr-3 py-2.5 text-sm border border-transparent focus:border-blue-500 focus:ring-blue-500 rounded-none outline-none"
                            >
                        </div>

                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
                    </div>

                    {{-- Password --}}
                    <div class="space-y-1.5">
                        <label for="password" class="text-sm font-medium text-gray-700">
                            Kata Sandi
                        </label>

                        <div x-data="{ show: false }" class="relative">
                            <input
                                :type="show ? 'text' : 'password'"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                class="block w-full bg-gray-100 pl-3 pr-10 py-2.5 text-sm border border-transparent focus:border-blue-500 focus:ring-blue-500 rounded-none outline-none tracking-[0.3em]"
                            >

                            <button
                                type="button"
                                @click="show = !show"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700"
                            >
                                <span x-show="!show">👁️</span>
                                <span x-show="show">🙈</span>
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
                    </div>

                    {{-- Remember + Forgot --}}
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                            <span>Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="hover:underline" href="{{ route('password.request') }}">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>

                    {{-- Ada kendala... --}}
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-gray-500 hover:underline">
                            Ada kendala saat masuk?
                        </a>
                    @else
                        <p class="text-xs text-gray-500">
                            Ada kendala saat masuk?
                        </p>
                    @endif

                    {{-- Tombol Masuk --}}
                    <button
                        type="submit"
                        class="w-56 h-11 rounded-full bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold flex items-center justify-center shadow-md"
                    >
                        Masuk
                    </button>

                    {{-- Or sign in with --}}
                    <div class="pt-3">
                        <p class="text-xs text-gray-500 mb-2">Atau masuk dengan</p>

                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                @click="showGoogle = true"
                                class="flex-1 flex items-center justify-center gap-2 rounded-full bg-gray-100 hover:bg-gray-200 py-2 text-xs font-medium text-gray-700"
                            >
                                <span>G</span>
                                <span>Google</span>
                            </button>

                            <button
                                type="button"
                                @click="showFacebook = true"
                                class="flex-1 flex items-center justify-center gap-2 rounded-full bg-gray-100 hover:bg-gray-200 py-2 text-xs font-medium text-gray-700"
                            >
                                <span>f</span>
                                <span>Facebook</span>
                            </button>
                        </div>
                    </div>

                    {{-- Link ke register --}}
                    <div class="pt-3 text-xs text-gray-500">
                        Belum punya akun?
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-medium">
                                Daftar
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- KANAN: Ilustrasi --}}
        <div class="hidden md:flex w-full md:w-1/2 items-center justify-center">
            <div class="max-w-md">
                <img
                    src="{{ asset('images/login-illustration.png') }}"
                    alt="Ilustrasi login aman"
                    class="w-full h-auto object-contain"
                >
            </div>
        </div>

        {{-- MODAL BLUR UNTUK GOOGLE / FACEBOOK --}}
        <div
            x-cloak
            x-show="showGoogle || showFacebook"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
        >
            <div
                x-transition
                class="bg-white rounded-2xl shadow-xl p-6 max-w-sm w-full text-center mx-4"
            >
                <h3 class="text-lg font-semibold mb-2">
                    Segera Hadir
                </h3>
                <p class="text-sm text-gray-500 mb-4">
                    <span x-show="showGoogle">
                        Fitur masuk dengan Google belum diaktifkan.
                    </span>
                    <span x-show="showFacebook">
                        Fitur masuk dengan Facebook belum diaktifkan.
                    </span>
                </p>
                <button
                    type="button"
                    @click="showGoogle = false; showFacebook = false"
                    class="px-5 py-2 rounded-full bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium"
                >
                    Mengerti
                </button>
            </div>
        </div>
    </div>
</x-guest-layout>
