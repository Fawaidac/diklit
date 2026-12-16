@props([
    'id',
    'label',
    'icon' => null,
    'items' => [],
    'active' => false,
])

@php
    $buttonClasses = $active
        ? 'bg-light-primary-container text-white shadow-card'
        : 'bg-light-surface-container-lowest text-light-on-surface-variant shadow-card hover:bg-brand-pink-soft hover:text-light-primary';
@endphp

<div class="relative" data-dropdown-group="">
    <button role="tab" id="{{ $id }}"
        aria-selected="{{ $active ? 'true' : 'false' }}"
        aria-haspopup="true"
        aria-expanded="false"
        tabindex="{{ $active ? '0' : '-1' }}"
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full {{ $buttonClasses }} font-label text-label-lg transition-all duration-state-change ease-state-change shrink-0">
        @if ($icon)
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span data-design-text-token="label-lg">{{ $label }}</span>
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_more</span>
    </button>

    <div role="menu" aria-labelledby="{{ $id }}" hidden=""
        class="absolute left-0 top-full mt-2 w-48 rounded-lg bg-light-surface-container-lowest shadow-card-hover p-1.5 z-30 flex flex-col gap-1">
        @foreach ($items as $item)
            @php
                $itemActive = !empty($item['active']);
                $itemClasses = $itemActive
                    ? 'bg-brand-pink-soft text-light-primary'
                    : 'bg-light-surface-container-lowest text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary';
            @endphp
            <a href="{{ $item['href'] }}" role="menuitem"
                class="flex items-center gap-gutter-sm px-3 py-2 rounded {{ $itemClasses }} font-label text-label-md transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                <span data-design-text-token="label-md">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</div>
