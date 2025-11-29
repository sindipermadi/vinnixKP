<x-guest-layout>
    <div
        x-data="{
            first: '{{ old('first_name') }}',
            last: '{{ old('last_name') }}',
            showPassword: false,
            showGoogle: false,
            showFacebook: false
        }"
        class="w-full flex flex-col md:flex-row items-stretch
               px-6 md:px-16 lg:px-24
               py-3 md:py-4
               min-h-[calc(100vh-140px)]"
    >
        {{-- KIRI: Form Register --}}
        <div class="w-full md:w-1/2 flex flex-col justify-center">
            <div class="max-w-md w-full">
                <h1 class="text-2xl md:text-3xl font-semibold leading-snug mb-4">
                    Come register yourself and start sharpening your skills.
                </h1>

                <x-auth-session-status class="mb-2" :status="session('status')" />

                <form method="POST" action="{{ route('register') }}" class="space-y-3">
                    @csrf

                    {{-- Hidden "name" untuk backend (First + Last) --}}
                    <input type="hidden" name="name" :value="(first + ' ' + last).trim()">

                    {{-- First & Last Name dalam 1 baris --}}
                    <div class="md:grid md:grid-cols-2 md:gap-3 space-y-3 md:space-y-0">
                        {{-- First Name --}}
                        <div class="space-y-1">
                            <label for="first_name" class="text-xs font-medium text-gray-700">
                                First Name
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">
                                    🧑
                                </span>
                                <input
                                    id="first_name"
                                    type="text"
                                    x-model="first"
                                    name="first_name"
                                    value="{{ old('first_name') }}"
                                    required
                                    class="block w-full bg-gray-100 pl-9 pr-3 py-2 text-xs md:text-sm border border-transparent
                                           focus:border-blue-500 focus:ring-blue-500 rounded-none outline-none"
                                >
                            </div>

                            <x-input-error :messages="$errors->get('name')" class="mt-1 text-[11px]" />
                        </div>

                        {{-- Last Name --}}
                        <div class="space-y-1">
                            <label for="last_name" class="text-xs font-medium text-gray-700">
                                Last Name
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">
                                    🧑
                                </span>
                                <input
                                    id="last_name"
                                    type="text"
                                    x-model="last"
                                    name="last_name"
                                    value="{{ old('last_name') }}"
                                    required
                                    class="block w-full bg-gray-100 pl-9 pr-3 py-2 text-xs md:text-sm border border-transparent
                                           focus:border-blue-500 focus:ring-blue-500 rounded-none outline-none"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="space-y-1">
                        <label for="email" class="text-xs font-medium text-gray-700">
                            Your Email
                        </label>

                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">
                                ✉️
                            </span>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                class="block w-full bg-gray-100 pl-9 pr-3 py-2 text-xs md:text-sm border border-transparent
                                       focus:border-blue-500 focus:ring-blue-500 rounded-none outline-none"
                            >
                        </div>

                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-[11px]" />
                    </div>

                    {{-- Kota & Provinsi (BARU) --}}
                    <div class="md:grid md:grid-cols-2 md:gap-3 space-y-3 md:space-y-0">
                        {{-- City --}}
                        <div class="space-y-1">
                            <label for="city" class="text-xs font-medium text-gray-700">
                                City
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">
                                    🏙️
                                </span>
                                <input
                                    id="city"
                                    type="text"
                                    name="city"
                                    value="{{ old('city') }}"
                                    autocomplete="address-level2"
                                    placeholder="contoh: Denpasar"
                                    class="block w-full bg-gray-100 pl-9 pr-3 py-2 text-xs md:text-sm border border-transparent
                                           focus:border-blue-500 focus:ring-blue-500 rounded-none outline-none"
                                >
                            </div>

                            <x-input-error :messages="$errors->get('city')" class="mt-1 text-[11px]" />
                        </div>

                        {{-- Province --}}
                        <div class="space-y-1">
                            <label for="province" class="text-xs font-medium text-gray-700">
                                Province
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">
                                    🗺️
                                </span>
                                <input
                                    id="province"
                                    type="text"
                                    name="province"
                                    value="{{ old('province') }}"
                                    autocomplete="address-level1"
                                    placeholder="contoh: Bali"
                                    class="block w-full bg-gray-100 pl-9 pr-3 py-2 text-xs md:text-sm border border-transparent
                                           focus:border-blue-500 focus:ring-blue-500 rounded-none outline-none"
                                >
                            </div>

                            <x-input-error :messages="$errors->get('province')" class="mt-1 text-[11px]" />
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="space-y-1">
                        <label for="password" class="text-xs font-medium text-gray-700">
                            Password
                        </label>

                        <div class="relative">
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                id="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="block w-full bg-gray-100 pl-3 pr-9 py-2 text-xs md:text-sm border border-transparent
                                       focus:border-blue-500 focus:ring-blue-500 rounded-none outline-none
                                       tracking-[0.25em]"
                            >

                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700 text-sm"
                            >
                                <span x-show="!showPassword">👁️</span>
                                <span x-show="showPassword">🙈</span>
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-[11px]" />
                    </div>

                    {{-- Confirm Password --}}
                    <div class="space-y-1">
                        <label for="password_confirmation" class="text-xs font-medium text-gray-700">
                            Confirm Password
                        </label>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            class="block w-full bg-gray-100 px-3 py-2 text-xs md:text-sm border border-transparent
                                   focus:border-blue-500 focus:ring-blue-500 rounded-none outline-none
                                   tracking-[0.25em]"
                        >
                    </div>

                    {{-- Teks kecil: trouble sign up --}}
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-[11px] text-gray-500 hover:underline">
                            having trouble in sign up ?
                        </a>
                    @else
                        <p class="text-[11px] text-gray-500">
                            having trouble in sign up ?
                        </p>
                    @endif

                    {{-- Tombol Register --}}
                    <button
                        type="submit"
                        class="w-52 h-10 rounded-full bg-blue-500 hover:bg-blue-600 text-white text-xs md:text-sm
                               font-semibold flex items-center justify-center shadow-md"
                    >
                        Register
                    </button>

                    {{-- Or sign up with --}}
                    <div class="pt-2">
                        <p class="text-[11px] text-gray-500 mb-2">Or Sign up With</p>

                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                @click="showGoogle = true"
                                class="flex-1 flex items-center justify-center gap-2 rounded-full bg-gray-100
                                       hover:bg-gray-200 py-2 text-[11px] md:text-xs font-medium text-gray-700"
                            >
                                <span>G</span>
                                <span>Google</span>
                            </button>

                            <button
                                type="button"
                                @click="showFacebook = true"
                                class="flex-1 flex items-center justify-center gap-2 rounded-full bg-gray-100
                                       hover:bg-gray-200 py-2 text-[11px] md:text-xs font-medium text-gray-700"
                            >
                                <span>f</span>
                                <span>Facebook</span>
                            </button>
                        </div>
                    </div>

                    {{-- Sudah punya akun? --}}
                    <div class="pt-2 text-[11px] text-gray-500">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">
                            Sign In
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- KANAN: Ilustrasi --}}
        <div class="hidden md:flex w-full md:w-1/2 items-center justify-center">
            <div class="max-w-md">
                <img
                    src="{{ asset('images/login-illustration.png') }}"
                    alt="Register illustration"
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
                        Fitur daftar dengan Google belum diaktifkan.
                    </span>
                    <span x-show="showFacebook">
                        Fitur daftar dengan Facebook belum diaktifkan.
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
