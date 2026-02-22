<x-guest-layout>
<div class="w-full flex flex-col md:flex-row items-center
            px-6 md:px-16 lg:px-24 py-8">

    {{-- KIRI --}}
    <div class="w-full md:w-1/2 flex justify-center">
        <div class="max-w-md w-full">

            <h1 class="text-2xl md:text-3xl font-semibold mb-6">
                Create your account
            </h1>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                {{-- NAME --}}
                <div>
                    <label class="text-sm font-medium">Full Name</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           class="w-full bg-gray-100 px-3 py-2 text-sm border border-transparent focus:border-blue-500 focus:ring-blue-500 outline-none">
                </div>

                {{-- EMAIL --}}
                <div>
                    <label class="text-sm font-medium">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           class="w-full bg-gray-100 px-3 py-2 text-sm border border-transparent focus:border-blue-500 focus:ring-blue-500 outline-none">
                </div>

                {{-- PASSWORD --}}
                <div>
                    <label class="text-sm font-medium">Password</label>
                    <input type="password"
                           name="password"
                           required
                           class="w-full bg-gray-100 px-3 py-2 text-sm border border-transparent focus:border-blue-500 focus:ring-blue-500 outline-none">
                </div>

                {{-- CONFIRM --}}
                <div>
                    <label class="text-sm font-medium">Confirm Password</label>
                    <input type="password"
                           name="password_confirmation"
                           required
                           class="w-full bg-gray-100 px-3 py-2 text-sm border border-transparent focus:border-blue-500 focus:ring-blue-500 outline-none">
                </div>

                {{-- BUTTON --}}
                <button type="submit"
                        class="w-full h-11 rounded-full
                               bg-gradient-to-r from-blue-500 to-blue-600
                               hover:from-blue-600 hover:to-blue-700
                               text-white text-sm font-semibold shadow-md transition">
                    Register
                </button>

                {{-- GOOGLE --}}
                @if(Route::has('auth.google.redirect'))
                <div class="pt-4">
                    <a href="{{ route('auth.google.redirect') }}"
                       class="w-full flex items-center justify-center gap-3
                              rounded-full bg-gray-100 hover:bg-gray-200
                              py-2 text-sm font-medium text-gray-700 transition">
                        <svg class="w-4 h-4" viewBox="0 0 48 48">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.73 1.22 9.23 3.61l6.9-6.9C35.9 2.36 30.39 0 24 0 14.82 0 6.87 5.16 2.82 12.66l8.03 6.23C12.86 13.06 17.96 9.5 24 9.5z"/>
                            <path fill="#4285F4" d="M46.14 24.5c0-1.64-.15-3.21-.42-4.73H24v9.01h12.42c-.54 2.92-2.18 5.4-4.65 7.07l7.19 5.6c4.2-3.87 6.63-9.57 6.63-16.95z"/>
                            <path fill="#FBBC05" d="M10.85 28.89a14.47 14.47 0 010-9.78l-8.03-6.23A23.96 23.96 0 000 24c0 3.86.93 7.5 2.82 10.66l8.03-6.23z"/>
                            <path fill="#34A853" d="M24 48c6.39 0 11.9-2.11 15.87-5.74l-7.19-5.6c-2 1.34-4.55 2.14-8.68 2.14-6.04 0-11.14-3.56-13.15-8.61l-8.03 6.23C6.87 42.84 14.82 48 24 48z"/>
                        </svg>
                        Google
                    </a>
                </div>
                @endif

            </form>
        </div>
    </div>

    {{-- KANAN --}}
    <div class="hidden md:flex w-1/2 justify-center">
        <img src="{{ asset('images/login-illustration.png') }}"
             class="max-w-md w-full h-auto">
    </div>

</div>
</x-guest-layout>