<x-guest-layout>
    <div class="w-full">
        <div class="mb-6 flex justify-center">
            <div class="flex h-24 w-24 items-center justify-center rounded-full border border-slate-200 bg-white p-0 shadow-sm">
                <!-- <img src="{{ asset('img/marshal-logo.jpeg') }}" alt="Marshal Security System" class="h-full w-full object-contain" /> -->
                 <h2>Bayou Security Services</h2>
            </div>
        </div>

        <div class="text-center">
            <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Welcome back</h2>
            <p class="mt-2 text-sm text-slate-600">Sign in to continue to your security management dashboard.</p>
        </div>

        <x-auth-session-status class="mb-5 mt-6" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email address')" class="text-sm font-medium text-slate-700" />
                <x-text-input id="email" class="mt-2 block w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" class="text-sm font-medium text-slate-700" />
                <x-text-input id="password" class="mt-2 block w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600"
                              type="password"
                              name="password"
                              required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-600" name="remember">
                    <span class="ms-2 text-sm text-slate-600">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-blue-600 transition hover:text-blue-700" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <div class="pt-2">
                <x-primary-button class="w-full justify-center rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
