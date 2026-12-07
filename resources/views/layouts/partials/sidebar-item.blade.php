{{-- One sidebar menu item (or child). Expects $item, $isChild, $navId, $navBadges, $sectionKey, $groupKey. --}}
@php
    $badgeCount = $item['badge'] ? (int) ($navBadges[$item['badge']] ?? 0) : 0;
    $linkClass = 'sidebar-link'.($isChild ? ' is-child' : '');
@endphp

<li class="nav-entry" data-nav-item data-label="{{ mb_strtolower($item['label']) }}">
    @if ($item['children'])
        @php $groupPanel = $navId.'-group-'.$item['id']; @endphp
        <button type="button" class="{{ $linkClass }} is-parent" aria-expanded="{{ $item['active'] ? 'true' : 'false' }}"
            aria-controls="{{ $groupPanel }}" data-nav-group-toggle>
            @if ($item['icon'])
                <i class="ti {{ $item['icon'] }}" aria-hidden="true"></i>
            @endif
            <span class="sidebar-link-label">{{ $item['label'] }}</span>
            <i class="ti ti-chevron-down sidebar-chevron" aria-hidden="true"></i>
        </button>
        <div class="nav-group {{ $item['active'] ? 'is-open' : '' }}" id="{{ $groupPanel }}" @unless ($item['active']) inert @endunless>
            <div class="nav-group-inner">
                <ul class="nav-children">
                    @foreach ($item['children'] as $child)
                        @include('layouts.partials.sidebar-item', ['item' => $child, 'isChild' => true, 'groupKey' => $item['id']])
                    @endforeach
                </ul>
            </div>
        </div>
    @elseif ($item['upcoming'])
        <span class="{{ $linkClass }} is-upcoming" role="link" aria-disabled="true">
            @if ($item['icon'])
                <i class="ti {{ $item['icon'] }}" aria-hidden="true"></i>
            @endif
            <span class="sidebar-link-label">{{ $item['label'] }}</span>
            <span class="sidebar-soon">Soon</span>
        </span>
    @else
        <a href="{{ $item['url'] }}" class="{{ $linkClass }} {{ $item['active'] ? 'active' : '' }}"
            data-nav-section="{{ $sectionKey }}" @if ($groupKey) data-nav-group="{{ $groupKey }}" @endif
            @if ($item['active']) aria-current="page" @endif>
            @if ($item['icon'])
                <i class="ti {{ $item['icon'] }}" aria-hidden="true"></i>
            @endif
            <span class="sidebar-link-label">{{ $item['label'] }}</span>
            @if ($item['badge'])
                {{-- Always rendered (hidden at 0) so IBMP.counts.apply() can update it live --}}
                <span class="sidebar-badge" data-badge="{{ $item['badge'] }}" @if ($badgeCount <= 0) hidden @endif><span data-badge-value>{{ $badgeCount }}</span><span class="visually-hidden"> open</span></span>
            @endif
        </a>
    @endif
</li>
