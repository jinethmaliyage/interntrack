<x-guest-layout>
    <h1 class="font-display text-2xl font-bold tracking-tight">Forgot your password?</h1>
    <p class="mt-1 text-sm text-muted">Enter your email and we'll send you a link to reset it.</p>

    @if (session('status'))
        <div class="mt-4 rounded-xl border border-accent/30 bg-accent/10 px-3 py-2 text-sm text-accent">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                </svg>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       placeholder="you@example.com"
                       class="input py-2.5 pl-10 @error('email') border-rose-500 @enderror">
            </div>
            @error('email') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary w-full">Email reset link</button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        <a href="{{ route('login') }}" class="font-medium text-accent hover:underline">Back to log in</a>
    </p>
</x-guest-layout>