@props([
    'title',
    'subtitle',
    'icon',
    'detailLabel' => null,
    'detailUrl' => null,
    'progressLabel' => '',
    'progressSummary' => '',
])

<article data-component-id="card-program-stat" data-component-type="card" data-component-variant="elevated"
    {{ $attributes->merge(['class' => 'animate-enter rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md h-full transition-all duration-surface-enter ease-surface-enter hover:-translate-y-0.5 hover:shadow-md']) }}>
    <header class="flex items-start justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
            <div
                class="w-11 h-11 rounded-full bg-brand-pink-soft border border-brand-pink-tint text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg">{{ $icon }}</span>
            </div>
            <div class="flex flex-col">
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">
                    {{ $title }}
                </h3>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">
                    {{ $subtitle }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-gutter-xs shrink-0">
            @isset($badge)
                {{ $badge }}
            @endisset

            @if ($detailUrl)
                <a href="{{ $detailUrl }}" aria-label="{{ $detailLabel ?? 'Detail ' . strtolower($title) }}"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md">arrow_forward</span>
                </a>
            @else
                <button type="button" aria-label="{{ $detailLabel ?? 'Detail ' . strtolower($title) }}"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md">arrow_forward</span>
                </button>
            @endif
        </div>
    </header>

    {{ $slot }}

    <div class="flex flex-col gap-gutter-xs pt-gutter-xs border-t border-light-outline-variant">
        <div class="flex items-center justify-between">
            <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">
                {{ $progressLabel }}
            </span>
            <span data-design-text-token="label-md" class="font-label text-label-md text-light-primary tabular-nums">
                {{ $progressSummary }}
            </span>
        </div>

        @isset($progressBar)
            {{ $progressBar }}
        @endisset
    </div>
</article>
