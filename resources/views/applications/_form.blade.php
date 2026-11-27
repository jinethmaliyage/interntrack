@php
    $app = $application ?? null;
    $dots = ['applied' => 'bg-sky-400', 'interview' => 'bg-amber-500', 'offer' => 'bg-emerald-500', 'rejected' => 'bg-rose-500'];
    $row = 'grid gap-x-8 gap-y-4 border-t border-line/10 py-6 first:border-t-0 md:grid-cols-[180px_minmax(0,1fr)]';
    $label = 'mb-1.5 block text-sm font-medium';
    $hint = 'mt-1.5 text-xs text-muted';
    $error = 'mt-1.5 text-xs text-rose-400';
@endphp

<div x-data="{
        company: @js(old('company', $app?->company)),
        position: @js(old('position', $app?->position)),
        status: @js(old('status', $app?->status ?? 'applied')),
    }">

    <div class="px-6">

        <!-- Role -->
        <div class="{{ $row }}">
            <div>
                <h3 class="text-sm font-semibold">Role</h3>
                <p class="mt-1 text-xs leading-relaxed text-muted">Who you applied to, and for what position.</p>
            </div>

            <div class="space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="company" class="{{ $label }}">Company <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 9h.01M9 13h.01M9 17h.01M15 9h.01M15 13h.01M15 17h.01" />
                            </svg>
                            <input id="company" name="company" type="text" required x-model="company"
                                   placeholder="e.g. WSO2"
                                   class="input py-2.5 pl-9 @error('company') border-rose-500 @enderror">
                        </div>
                        @error('company') <p class="{{ $error }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="position" class="{{ $label }}">Position <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18v13H3zM8 7V5a2 2 0 012-2h4a2 2 0 012 2v2M3 13h18" />
                            </svg>
                            <input id="position" name="position" type="text" required x-model="position"
                                   placeholder="e.g. QA Intern"
                                   class="input py-2.5 pl-9 @error('position') border-rose-500 @enderror">
                        </div>
                        @error('position') <p class="{{ $error }}">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="location" class="{{ $label }}">Location <span class="font-normal text-muted">(optional)</span></label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11zM12 12a2 2 0 100-4 2 2 0 000 4z" />
                        </svg>
                        <input id="location" name="location" type="text"
                               value="{{ old('location', $app?->location) }}"
                               placeholder="e.g. Colombo or Remote"
                               class="input py-2.5 pl-9">
                    </div>
                    @error('location') <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Stage -->
        <div class="{{ $row }}">
            <div>
                <h3 class="text-sm font-semibold">Stage</h3>
                <p class="mt-1 text-xs leading-relaxed text-muted">Where this application stands right now.</p>
            </div>

            <div>
                <div class="inline-flex flex-wrap gap-0.5 rounded-xl border border-line/15 bg-page p-1">
                    @foreach ($statuses as $status)
                        <label>
                            <input type="radio" name="status" value="{{ $status }}" x-model="status" class="sr-only"
                                   @checked(old('status', $app?->status ?? 'applied') === $status)>
                            <span class="stage-opt stage-{{ $status }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $dots[$status] }}"></span>
                                {{ ucfirst($status) }}
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('status') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Dates -->
        <div class="{{ $row }}">
            <div>
                <h3 class="text-sm font-semibold">Dates</h3>
                <p class="mt-1 text-xs leading-relaxed text-muted">These power your dashboard reminders.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="applied_date" class="{{ $label }}">Applied on <span class="text-rose-400">*</span></label>
                    <input id="applied_date" name="applied_date" type="date" required
                           value="{{ old('applied_date', $app?->applied_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                           class="input py-2.5">
                    <p class="{{ $hint }}">Defaults to today</p>
                    @error('applied_date') <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="interview_date" class="{{ $label }}">Interview</label>
                    <input id="interview_date" name="interview_date" type="date"
                           value="{{ old('interview_date', $app?->interview_date?->format('Y-m-d')) }}"
                           class="input py-2.5">
                    <p class="{{ $hint }}">Shows in Upcoming interviews</p>
                    @error('interview_date') <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="follow_up_date" class="{{ $label }}">Follow up</label>
                    <input id="follow_up_date" name="follow_up_date" type="date"
                           value="{{ old('follow_up_date', $app?->follow_up_date?->format('Y-m-d')) }}"
                           class="input py-2.5">
                    <p class="{{ $hint }}">About a week after applying</p>
                    @error('follow_up_date') <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div class="{{ $row }}">
            <div>
                <h3 class="text-sm font-semibold">Notes</h3>
                <p class="mt-1 text-xs leading-relaxed text-muted">Contact person, job link, things to prepare.</p>
            </div>

            <div>
                <label for="notes" class="sr-only">Notes</label>
                <textarea id="notes" name="notes" rows="4"
                          placeholder="Anything worth remembering about this application"
                          class="input py-2.5">{{ old('notes', $app?->notes) }}</textarea>
                @error('notes') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <!-- Footer bar -->
    <div class="flex items-center justify-between gap-4 border-t border-line/10 bg-raised px-6 py-4">
        <div class="flex min-w-0 items-center gap-3">
            <span class="truncate text-sm"
                  :class="company ? 'text-fg' : 'text-muted'"
                  x-text="company ? company + (position ? ' · ' + position : '') : 'New application'"></span>
            <span class="pill"
                  :class="{
                      'pill-applied': status === 'applied',
                      'pill-interview': status === 'interview',
                      'pill-offer': status === 'offer',
                      'pill-rejected': status === 'rejected'
                  }">
                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                <span x-text="status.charAt(0).toUpperCase() + status.slice(1)"></span>
            </span>
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('applications.index') }}" class="btn-ghost">Cancel</a>
            <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
        </div>
    </div>
</div>