<x-guest-layout>
    <div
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

                    {{-- Ada kendala --}}
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-gray-500 hover:underline">
                            Ada kendala saat masuk?
                        </a>
                    @endif

                    {{-- Tombol Masuk --}}
                    <button
                        type="submit"
                        class="w-full h-11 rounded-full 
                               bg-gradient-to-r from-blue-500 to-blue-600 
                               hover:from-blue-600 hover:to-blue-700
                               active:scale-[0.98]
                               text-white text-sm font-semibold 
                               flex items-center justify-center 
                               shadow-lg hover:shadow-xl
                               transition-all duration-200"
                    >
                        Masuk
                    </button>

                    {{-- Google Login --}}
                    <div class="pt-3">
                        <p class="text-xs text-gray-500 mb-2">Atau masuk dengan</p>

                        <a
                            href="{{ route('auth.google.redirect') }}"
                            class="w-full flex items-center justify-center gap-3 rounded-full bg-gray-100 hover:bg-gray-200 py-2 text-xs font-medium text-gray-700 transition"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 48 48">
                                <path fill="#EA4335" d="M24 9.5c3.54 0 6.73 1.22 9.23 3.61l6.9-6.9C35.9 2.36 30.39 0 24 0 14.82 0 6.87 5.16 2.82 12.66l8.03 6.23C12.86 13.06 17.96 9.5 24 9.5z"/>
                                <path fill="#4285F4" d="M46.14 24.5c0-1.64-.15-3.21-.42-4.73H24v9.01h12.42c-.54 2.92-2.18 5.4-4.65 7.07l7.19 5.6c4.2-3.87 6.63-9.57 6.63-16.95z"/>
                                <path fill="#FBBC05" d="M10.85 28.89a14.47 14.47 0 010-9.78l-8.03-6.23A23.96 23.96 0 000 24c0 3.86.93 7.5 2.82 10.66l8.03-6.23z"/>
                                <path fill="#34A853" d="M24 48c6.39 0 11.9-2.11 15.87-5.74l-7.19-5.6c-2 1.34-4.55 2.14-8.68 2.14-6.04 0-11.14-3.56-13.15-8.61l-8.03 6.23C6.87 42.84 14.82 48 24 48z"/>
                            </svg>
                            <span>Google</span>
                        </a>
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
    </div>
</x-guest-layout>