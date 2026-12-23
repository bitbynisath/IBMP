<header class="topbar sticky-top d-flex align-items-center gap-2 px-3 px-lg-4">
    <button class="btn btn-outline-secondary btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Open menu">
        <i class="ti ti-menu-2" aria-hidden="true"></i>
    </button>

    <span class="topbar-date d-none d-sm-inline-flex">
        <i class="ti ti-calendar-event" aria-hidden="true"></i>{{ now()->format('l, d F Y') }}
    </span>
</header>
