<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Pastikan akun kamu menggunakan password yang panjang dan sulit ditebak.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.password') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Password sekarang --}}
        <div>
            <x-input-label for="current_password" :value="__('Current Password')" />
            <x-text-input id="current_password"
                          name="current_password"
                          type="password"
                          class="mt-1 block w-full"
                          autocomplete="current-password" />
            <x-input-error class="mt-2" :messages="$errors->get('current_password')" />
        </div>

        {{-- Password baru --}}
        <div>
            <x-input-label for="password" :value="__('New Password')" />
            <x-text-input id="password"
                          name="password"
                          type="password"
                          class="mt-1 block w-full"
                          autocomplete="new-password" />
            <x-input-error class="mt-2" :messages="$errors->get('password')" />
        </div>

        {{-- Konfirmasi password baru --}}
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation"
                          name="password_confirmation"
                          type="password"
                          class="mt-1 block w-full"
                          autocomplete="new-password" />
            <x-input-error class="mt-2" :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
