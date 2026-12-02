<x-guest-layout>
    <h1 class="font-display text-2xl font-bold tracking-tight">Confirm your password</h1>
    <p class="mt-1 text-sm text-muted">This is a secure area. Please confirm your password to continue.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V8a5 5 0 0110 0v3M6 11h12a1 1 0 011 1v8a1 1 0 01-1 1H6a1 1 0 01-1-1v-8a1 1 0 011-1z" />
                </svg>
                <input id="password" name="password" type="password" required autofocus autocomplete="current-password"
                       placeholder="Enter your password"
                       class="input py-2.5 pl-10 @error('password') border-rose-500 @enderror">
            </div>
            @error('password') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary w-full">Confirm</button>
    </form>
</x-guest-layout>