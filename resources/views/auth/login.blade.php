<x-guest-layout>
    <h1 class="font-display text-2xl font-bold tracking-tight">Welcome back</h1>
    <p class="mt-1 text-sm text-muted">Log in to track your applications.</p>

    @if (session('status'))
        <div class="mt-4 rounded-xl border border-accent/30 bg-accent/10 px-3 py-2 text-sm text-accent">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                </svg>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       placeholder="you@example.com"
                       class="input py-2.5 pl-10 @error('email') border-rose-500 @enderror">
            </div>
            @error('email') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V8a5 5 0 0110 0v3M6 11h12a1 1 0 011 1v8a1 1 0 01-1 1H6a1 1 0 01-1-1v-8a1 1 0 011-1z" />
                </svg>
                <input id="password" name="password" type="password" :type="show ? 'text' : 'password'" required autocomplete="current-password"
                       placeholder="Enter your password"
                       class="input py-2.5 pl-10 pr-10 @error('password') border-rose-500 @enderror">
                <button type="button" @click="show = !show" aria-label="Show or hide password"
                        class="absolute right-2 top-1/2 -translate-y-1/2 rounded p-1.5 text-muted transition hover:text-fg">
                    <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12zM12 15a3 3 0 100-6 3 3 0 000 6z" />
                    </svg>
                    <svg x-show="show" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a3 3 0 004.2 4.2M9.9 5.1A9.8 9.8 0 0112 5c6.4 0 10 7 10 7a17 17 0 01-3.2 4.2M6.6 6.6A17 17 0 002 12s3.6 7 10 7a9.8 9.8 0 004.1-.9" />
                    </svg>
                </button>
            </div>
            @error('password') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="flex items-center gap-2 text-sm text-muted">
                <input id="remember_me" name="remember" type="checkbox"
                       class="h-4 w-4 rounded border-line/30 bg-surface text-accent focus:ring-accent focus:ring-offset-0">
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-accent hover:underline">
                    Forgot your password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-primary w-full">Log in</button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        Don’t have an account?
        <a href="{{ route('register') }}" class="font-medium text-accent hover:underline">Register</a>
    </p>
</x-guest-layout>