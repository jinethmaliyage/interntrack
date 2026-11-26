<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('applications.index') }}" class="text-sm font-medium text-ink-soft hover:text-ink">
            Back to applications
        </a>
        <h1 class="mt-2 font-display text-3xl font-bold tracking-tight">Edit application</h1>
    </x-slot>

    <form method="POST" action="{{ route('applications.update', $application) }}"
          class="max-w-2xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200/70 sm:p-8">
        @csrf
        @method('PUT')
        @include('applications._form', ['submitLabel' => 'Update application'])
    </form>
</x-app-layout>