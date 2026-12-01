<x-guest-layout>
    <div class="mb-8">
        <div class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.24em] text-slate-600 sm:text-xs">
            <span class="flex h-2 w-2 rounded-full bg-emerald-500"></span>
            Secure login
        </div>
        <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-4xl">
            Entra a tu dashboard de afiliados.
        </h1>
        <p class="mt-3 max-w-sm text-sm leading-6 text-slate-500 sm:text-base">
            Mantén el control de campañas, referidos y conversiones desde una experiencia alineada con el landing principal.
        </p>
    </div>

    <x-auth-session-status class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div>
            <x-input-label for="email" class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500" :value="__('Email')" />
            <x-text-input
                id="email"
                class="mt-2 block w-full rounded-2xl border-2 border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-900 shadow-sm shadow-slate-100 transition placeholder:text-slate-400 focus:border-slate-900 focus:ring-slate-900"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="you@company.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-500" />
        </div>

        <div>
            <div class="flex items-center justify-between gap-3">
                <x-input-label for="password" class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500" :value="__('Password')" />

                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-slate-500 transition hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2 focus:ring-offset-white" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <x-text-input
                id="password"
                class="mt-2 block w-full rounded-2xl border-2 border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-900 shadow-sm shadow-slate-100 transition focus:border-slate-900 focus:ring-slate-900"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-500" />
        </div>

        <div class="flex items-center justify-between gap-4 rounded-2xl border-2 border-slate-100 bg-slate-50 px-4 py-3.5">
            <label for="remember_me" class="inline-flex items-center gap-3 text-sm font-medium text-slate-600">
                <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-slate-900 shadow-sm focus:ring-slate-900" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>

            <span class="hidden text-xs uppercase tracking-[0.3em] text-slate-400 sm:inline">Protected</span>
        </div>

        <div class="pt-2">
            <x-primary-button class="flex w-full items-center justify-center rounded-2xl border-0 bg-slate-900 px-5 py-4 text-[0.8rem] font-bold tracking-[0.24em] text-white shadow-xl shadow-slate-200 transition-all hover:-translate-y-0.5 hover:bg-slate-800 focus:bg-slate-900 active:scale-[0.99] active:bg-slate-950">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
