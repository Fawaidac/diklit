<!-- Summary Stats Strip -->
<section aria-label="{{ $statsAriaLabel ?? 'Ringkasan Data' }}"
    class="animate-enter stagger-2 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-md">
    @foreach ($summaryCards as $stat)
        <div class="rounded-xl bg-light-surface-container-lowest p-gutter-md shadow-card flex items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-0.5">
                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                <div class="flex items-baseline gap-1.5">
                    <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $stat['value'] }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['unit'] }}</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-full bg-brand-pink-soft text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $stat['icon'] }}</span>
            </div>
        </div>
    @endforeach
</section>
