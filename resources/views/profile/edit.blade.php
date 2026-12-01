<x-app-layout>
    @php
        $user = Auth::user();
        $status = session('status');
        $messages = [
            'profile-updated' => 'Profile saved.',
            'password-updated' => 'Password updated.',
            'verification-link-sent' => 'A new verification link has been sent to your email address.',
        ];
        $mustVerify = $user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail();
        $row = 'grid gap-x-8 gap-y-4 p-6 md:grid-cols-[180px_minmax(0,1fr)]';
        $label = 'mb-1.5 block text-sm font-medium';
        $err = 'mt-1.5 text-xs text-rose-400';
    @endphp

    <x-slot name="header">
        <h1 class="font-display text-3xl font-bold tracking-tight">Profile</h1>
        <p class="mt-1 text-sm text-muted">Manage your account details and security.</p>
    </x-slot>

    <div class="max-w-4xl space-y-4">

        @if ($status && isset($messages[$status]))
            <div x-data="{ show: true }" x-show="show"
                 class="flex items-center justify-between gap-3 rounded-xl border border-accent/30 bg-accent/10 px-4 py-2.5 text-sm text-accent">
                <span class="flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ $messages[$status] }}
                </span>
                <button type="button" @click="show = false" aria-label="Dismiss" class="opacity-70 transition hover:opacity-100">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>
        @endif

        <!-- Account header -->
        <section class="flex items-center gap-4 rounded-2xl border border-line/10 bg-surface p-5">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-line/15 bg-raised font-display text-xl font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate font-semibold">{{ $user->name }}</p>
                <p class="truncate text-sm text-muted">{{ $user->email }}</p>
            </div>
            @if ($user->created_at)
                <span class="hidden shrink-0 rounded-full bg-raised px-3 py-1 text-xs text-muted sm:inline">
                    Member since {{ $user->created_at->format('M Y') }}
                </span>
            @endif
        </section>

        <!-- Profile information -->
        <section class="rounded-2xl border border-line/10 bg-surface">
            <form method="POST" action="{{ route('profile.update') }}" class="{{ $row }}">
                @csrf
                @method('PATCH')

                <div>
                    <h2 class="text-sm font-semibold">Profile information</h2>
                    <p class="mt-1 text-xs leading-relaxed text-muted">Update your name and email address.</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="name" class="{{ $label }}">Name</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0" />
                            </svg>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name"
                                   class="input py-2.5 pl-10 @error('name') border-rose-500 @enderror">
                        </div>
                        @error('name') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="{{ $label }}">Email</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                            </svg>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                                   class="input py-2.5 pl-10 @error('email') border-rose-500 @enderror">
                        </div>
                        @error('email') <p class="{{ $err }}">{{ $message }}</p> @enderror

                        @if ($mustVerify)
                            <p class="mt-2 text-xs text-muted">
                                Your email address is unverified.
                                <button type="submit" form="send-verification" class="font-medium text-accent hover:underline">
                                    Resend verification email
                                </button>
                            </p>
                        @endif
                    </div>

                    <button type="submit" class="btn-primary">Save changes</button>
                </div>
            </form>

            @if ($mustVerify)
                <form id="send-verification" method="POST" action="{{ route('verification.send') }}" class="hidden">
                    @csrf
                </form>
            @endif
        </section>

        <!-- Update password -->
        <section class="rounded-2xl border border-line/10 bg-surface">
            <form method="POST" action="{{ route('password.update') }}" class="{{ $row }}">
                @csrf
                @method('PUT')

                <div>
                    <h2 class="text-sm font-semibold">Update password</h2>
                    <p class="mt-1 text-xs leading-relaxed text-muted">Use a long, random password to stay secure.</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="current_password" class="{{ $label }}">Current password</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V8a5 5 0 0110 0v3M6 11h12a1 1 0 011 1v8a1 1 0 01-1 1H6a1 1 0 01-1-1v-8a1 1 0 011-1z" />
                            </svg>
                            <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                                   class="input py-2.5 pl-10 @error('current_password', 'updatePassword') border-rose-500 @enderror">
                        </div>
                        @error('current_password', 'updatePassword') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="{{ $label }}">New password</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V8a5 5 0 0110 0v3M6 11h12a1 1 0 011 1v8a1 1 0 01-1 1H6a1 1 0 01-1-1v-8a1 1 0 011-1z" />
                            </svg>
                            <input id="password" name="password" type="password" autocomplete="new-password" placeholder="At least 8 characters"
                                   class="input py-2.5 pl-10 @error('password', 'updatePassword') border-rose-500 @enderror">
                        </div>
                        @error('password', 'updatePassword') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="{{ $label }}">Confirm password</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V8a5 5 0 0110 0v3M6 11h12a1 1 0 011 1v8a1 1 0 01-1 1H6a1 1 0 01-1-1v-8a1 1 0 011-1z" />
                            </svg>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                                   class="input py-2.5 pl-10 @error('password_confirmation', 'updatePassword') border-rose-500 @enderror">
                        </div>
                        @error('password_confirmation', 'updatePassword') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="btn-primary">Update password</button>
                </div>
            </form>
        </section>

        <!-- Delete account -->
        <section class="rounded-2xl border border-rose-500/30 bg-surface"
                 x-data="{ confirmDelete: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
            <div class="{{ $row }}">
                <div>
                    <h2 class="text-sm font-semibold text-rose-300">Delete account</h2>
                    <p class="mt-1 text-xs leading-relaxed text-muted">This action cannot be undone.</p>
                </div>

                <div>
                    <p class="text-sm leading-relaxed text-muted">
                        Once your account is deleted, all of your applications are permanently removed.
                    </p>
                    <button type="button" @click="confirmDelete = true; $nextTick(() => $refs.pw.focus())"
                            class="mt-4 inline-flex items-center rounded-xl border border-rose-500/50 px-4 py-2.5 text-sm font-medium text-rose-400 transition hover:bg-rose-500/10">
                        Delete account
                    </button>
                </div>
            </div>

            <div x-show="confirmDelete" x-cloak
                 @keydown.escape.window="confirmDelete = false"
                 class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/70 px-4 pt-32">
                <div @click.outside="confirmDelete = false"
                     class="w-full max-w-sm rounded-2xl border border-line/15 bg-surface p-6">
                    <form method="POST" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('DELETE')

                        <h2 class="font-display text-lg font-bold">Delete your account?</h2>
                        <p class="mt-2 text-sm leading-relaxed text-muted">
                            All your applications will be permanently removed. Enter your password to confirm.
                        </p>

                        <div class="relative mt-4">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V8a5 5 0 0110 0v3M6 11h12a1 1 0 011 1v8a1 1 0 01-1 1H6a1 1 0 01-1-1v-8a1 1 0 011-1z" />
                            </svg>
                            <input x-ref="pw" name="password" type="password" placeholder="Your password" autocomplete="current-password"
                                   class="input py-2.5 pl-10 @error('password', 'userDeletion') border-rose-500 @enderror">
                        </div>
                        @error('password', 'userDeletion') <p class="{{ $err }}">{{ $message }}</p> @enderror

                        <div class="mt-6 flex justify-end gap-2">
                            <button type="button" @click="confirmDelete = false" class="btn-ghost">Cancel</button>
                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-500">
                                Delete account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>