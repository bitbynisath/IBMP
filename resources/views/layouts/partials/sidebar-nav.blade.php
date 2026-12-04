<div class="sidebar-brand">
    <span class="sidebar-brand-icon">
        <i class="ti ti-layout-kanban"></i>
    </span>
    <span class="fs-5 fw-bold">{{ config('app.name', 'IBMP') }}</span>
</div>

<div class="flex-grow-1 px-3 py-2 overflow-auto">
    <div class="sidebar-section-label">Main</div>
    <ul class="nav flex-column gap-1 mb-4">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
                class="nav-link sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="ti ti-layout-dashboard me-2"></i> Dashboard
            </a>
        </li>

        @can('view tasks')
            <li class="nav-item">
                <a href="{{ route('tasks.index') }}"
                    class="nav-link sidebar-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                    <i class="ti ti-list-check me-2"></i> Tasks
                </a>
            </li>
        @endcan
    </ul>

    <div class="sidebar-section-label">Account</div>
    <ul class="nav flex-column gap-1">
        <li class="nav-item">
            <a href="{{ route('profile.edit') }}"
                class="nav-link sidebar-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <i class="ti ti-user-circle me-2"></i> Profile
            </a>
        </li>
    </ul>
</div>
