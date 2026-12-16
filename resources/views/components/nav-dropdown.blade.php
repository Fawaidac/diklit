@props([
    'id',
    'label',
    'items' => [],
    'active' => false,
])

@php
    $buttonClasses = $active
        ? 'bg-light-primary-container text-light-on-primary-container'
        : 'bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-on-surface';
@endphp

<div class="relative" data-dropdown-group="">
    <button role="tab" id="{{ $id }}"
        aria-selected="{{ $active ? 'true' : 'false' }}"
        aria-haspopup="true"
        aria-expanded="false"
        tabindex="{{ $active ? '0' : '-1' }}"
        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full {{ $buttonClasses }} font-label text-label-md transition-colors duration-state-change ease-state-change shrink-0">
        <span data-design-text-token="label-md">{{ $label }}</span>
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">expand_more</span>
    </button>

    <div role="menu" aria-labelledby="{{ $id }}" hidden=""
        class="absolute left-0 top-full mt-2 w-48 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-lg p-1.5 z-30 flex flex-col gap-1">
        @foreach ($items as $item)
            <a href="{{ $item['href'] }}" role="menuitem"
                class="flex items-center gap-gutter-sm px-3 py-2 rounded bg-light-surface-container-lowest text-light-on-surface font-label text-label-md hover:bg-brand-pink-soft hover:text-light-primary transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                <span data-design-text-token="label-md">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</div>
