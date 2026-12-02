<x-guest-layout>
    <h1 class="font-display text-2xl font-bold tracking-tight">Verify your email</h1>
    <p class="mt-1 text-sm leading-relaxed text-muted">
        Thanks for signing up! Please verify your email address by clicking the link we just emailed you.
        If you didn't receive it, we can send another.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 rounded-xl border border-accent/30 bg-accent/10 px-3 py-2 text-sm text-accent">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
        @csrf
        <button type="submit" class="btn-primary w-full">Resend verification email</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm font-medium text-muted transition hover:text-fg">Log out</button>
    </form>
</x-guest-layout>