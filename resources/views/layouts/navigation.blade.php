<header class="topbar sticky-top d-flex align-items-center gap-2 px-3 px-lg-4">
    <button class="btn btn-outline-secondary btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Open menu">
        <i class="ti ti-menu-2" aria-hidden="true"></i>
    </button>

    <span class="topbar-date d-none d-sm-inline-flex">
        <i class="ti ti-calendar-event" aria-hidden="true"></i>{{ now()->format('l, d F Y') }}
    </span>

    {{-- Dashboard only: other pages have their own main button --}}
    @can('add tasks')
        @if (request()->routeIs('dashboard', 'organizations.*', 'business-units.*', 'branches.*', 'departments.*', 'teams.*', 'employees.*', 'employee-transfers.*', 'positions.*', 'position-assignments.*', 'roles.*', 'permissions.*', 'audit-logs.*', 'system-settings.*'))
            <a href="{{ route('my-tasks.index') }}" class="btn btn-primary ms-auto d-inline-flex align-items-center gap-1">
                <i class="ti ti-plus" aria-hidden="true"></i> New task
            </a>
        @endif
    @endcan
</header>
