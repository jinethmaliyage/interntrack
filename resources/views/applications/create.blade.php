<x-app-layout>
    <x-slot name="header">
        <nav class="flex items-center gap-2 text-sm text-muted">
            <a href="{{ route('applications.index') }}" class="transition hover:text-fg">Applications</a>
            <span class="opacity-50">/</span>
            <span class="text-fg">New</span>
        </nav>
        <h1 class="mt-3 font-display text-3xl font-bold tracking-tight">Add application</h1>
        <p class="mt-1 text-sm text-muted">Save a new internship application to your board.</p>
    </x-slot>

    <form method="POST" action="{{ route('applications.store') }}"
          class="max-w-4xl overflow-hidden rounded-2xl border border-line/10 bg-surface">
        @csrf
        @include('applications._form', ['submitLabel' => 'Save application'])
    </form>
</x-app-layout>