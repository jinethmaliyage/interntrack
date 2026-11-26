@php
    $app = $application ?? null;
    $inputClass = 'mt-1.5 block w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500';
    $labelClass = 'block text-sm font-semibold text-ink';
@endphp

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="company" class="{{ $labelClass }}">Company</label>
        <input id="company" name="company" type="text" required
               value="{{ old('company', $app?->company) }}"
               placeholder="e.g. WSO2"
               class="{{ $inputClass }}">
        @error('company') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="position" class="{{ $labelClass }}">Position</label>
        <input id="position" name="position" type="text" required
               value="{{ old('position', $app?->position) }}"
               placeholder="e.g. QA Intern"
               class="{{ $inputClass }}">
        @error('position') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="location" class="{{ $labelClass }}">Location <span class="font-normal text-ink-soft">(optional)</span></label>
        <input id="location" name="location" type="text"
               value="{{ old('location', $app?->location) }}"
               placeholder="e.g. Colombo or Remote"
               class="{{ $inputClass }}">
        @error('location') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <span class="{{ $labelClass }}">Status</span>
        <div class="mt-2 flex flex-wrap gap-2">
            @foreach ($statuses as $status)
                <label class="cursor-pointer">
                    <input type="radio" name="status" value="{{ $status }}" class="peer sr-only"
                           @checked(old('status', $app?->status ?? 'applied') === $status)>
                    <span class="inline-block rounded-full px-4 py-2 text-sm font-medium text-ink-soft ring-1 ring-gray-300 transition
                                 peer-checked:bg-brand-600 peer-checked:text-white peer-checked:ring-brand-600
                                 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500">
                        {{ ucfirst($status) }}
                    </span>
                </label>
            @endforeach
        </div>
        @error('status') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-6 sm:col-span-2 sm:grid-cols-3">
        <div>
            <label for="applied_date" class="{{ $labelClass }}">Applied on</label>
            <input id="applied_date" name="applied_date" type="date" required
                   value="{{ old('applied_date', $app?->applied_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                   class="{{ $inputClass }}">
            @error('applied_date') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="interview_date" class="{{ $labelClass }}">Interview <span class="font-normal text-ink-soft">(optional)</span></label>
            <input id="interview_date" name="interview_date" type="date"
                   value="{{ old('interview_date', $app?->interview_date?->format('Y-m-d')) }}"
                   class="{{ $inputClass }}">
            @error('interview_date') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="follow_up_date" class="{{ $labelClass }}">Follow up <span class="font-normal text-ink-soft">(optional)</span></label>
            <input id="follow_up_date" name="follow_up_date" type="date"
                   value="{{ old('follow_up_date', $app?->follow_up_date?->format('Y-m-d')) }}"
                   class="{{ $inputClass }}">
            @error('follow_up_date') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="sm:col-span-2">
        <label for="notes" class="{{ $labelClass }}">Notes <span class="font-normal text-ink-soft">(optional)</span></label>
        <textarea id="notes" name="notes" rows="4"
                  placeholder="Contact person, job link, things to prepare..."
                  class="{{ $inputClass }}">{{ old('notes', $app?->notes) }}</textarea>
        @error('notes') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-8 flex items-center gap-4">
    <button type="submit"
            class="rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">
        {{ $submitLabel }}
    </button>
    <a href="{{ route('applications.index') }}" class="text-sm font-medium text-ink-soft hover:text-ink">Cancel</a>
</div>