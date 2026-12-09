{{--
    Sidebar navigation, included twice by layouts/app.blade.php:
    desktop sidebar (navId "nav-desktop") and mobile offcanvas (navId "nav-mobile").
    The menu comes from config/navigation.php via App\Support\Navigation
    ($navSections and $navBadges are provided by the composer in AppServiceProvider).
--}}
@php
    $navId = $navId ?? 'nav';
    $sidebarUser = Auth::user();
    $sidebarRole = $sidebarUser->getRoleNames()->first();
@endphp

<a href="{{ route('dashboard') }}" class="sidebar-brand">
    <img src="{{ asset('images/brand/alpha-shield.png') }}" alt="Alpha Health Group" class="sidebar-brand-logo">
    <span class="sidebar-brand-text">
        <span class="sidebar-brand-name">IBMP</span>
        <span class="sidebar-brand-caption">Alpha Health Group</span>
    </span>
</a>

<div class="sidebar-search" role="search">
    <label for="{{ $navId }}-search" class="visually-hidden">Search menu</label>
    <i class="ti ti-search" aria-hidden="true"></i>
    <input type="search" id="{{ $navId }}-search" class="sidebar-search-input" placeholder="Search menu"
        autocomplete="off" spellcheck="false" data-nav-search aria-describedby="{{ $navId }}-search-status">
    <kbd class="sidebar-kbd" aria-hidden="true" data-nav-kbd>Ctrl K</kbd>
</div>

<div class="sidebar-scroll" data-nav-root>
    @foreach ($navSections as $section)
        @php
            // Accordion: only the section containing the active page starts open.
            $sectionOpen = $section['active'];
            $sectionPanel = $navId.'-section-'.$section['key'];
        @endphp
        <div class="nav-section" data-nav-section="{{ $section['key'] }}">
            <button type="button" class="nav-section-toggle" aria-expanded="{{ $sectionOpen ? 'true' : 'false' }}"
                aria-controls="{{ $sectionPanel }}" data-nav-toggle>
                <span>{{ $section['title'] }}</span>
                <i class="ti ti-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="nav-group {{ $sectionOpen ? 'is-open' : '' }}" id="{{ $sectionPanel }}" @unless ($sectionOpen) inert @endunless>
                <div class="nav-group-inner">
                    <ul class="nav-list">
                        @foreach ($section['items'] as $item)
                            @include('layouts.partials.sidebar-item', ['item' => $item, 'isChild' => false, 'sectionKey' => $section['key'], 'groupKey' => null])
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endforeach

    <p class="nav-empty" hidden data-nav-empty>No matches</p>
    <p class="visually-hidden" id="{{ $navId }}-search-status" aria-live="polite" data-nav-status></p>
</div>

<div class="sidebar-user dropup">
    <button type="button" class="sidebar-user-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="sidebar-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($sidebarUser->name, 0, 1)) }}</span>
        <span class="sidebar-user-meta">
            <span class="sidebar-user-name">{{ $sidebarUser->name }}</span>
            <span class="sidebar-user-role">{{ $sidebarRole ? \Illuminate\Support\Str::headline($sidebarRole) : 'User' }}</span>
        </span>
        <i class="ti ti-selector" aria-hidden="true"></i>
    </button>
    <ul class="dropdown-menu w-100 mb-2">
        <li>
            <x-dropdown-link :href="route('profile.edit')">
                <i class="ti ti-user-circle me-2" aria-hidden="true"></i>Profile
            </x-dropdown-link>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="ti ti-logout me-2" aria-hidden="true"></i>Log Out
                </x-dropdown-link>
            </form>
        </li>
    </ul>
</div>
