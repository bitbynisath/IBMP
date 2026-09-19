<nav class="navbar navbar-light topbar sticky-top px-3 px-lg-4 py-2">
    <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
        <i class="ti ti-menu-2 fs-5"></i>
    </button>

    <span class="d-none d-lg-flex align-items-center text-muted small">
        <i class="ti ti-calendar-event me-2"></i>{{ now()->format('l, d F Y') }}
    </span>

    <div class="dropdown ms-auto">
        <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="avatar-circle me-2">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            <span class="d-none d-sm-flex flex-column lh-sm">
                <span class="fw-semibold">{{ Auth::user()->name }}</span>
                <span class="text-muted" style="font-size: .75rem;">{{ Auth::user()->email }}</span>
            </span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end mt-2">
            <li>
                <x-dropdown-link :href="route('profile.edit')">
                    <i class="ti ti-user-circle me-2"></i>Profile
                </x-dropdown-link>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        <i class="ti ti-logout me-2"></i>Log Out
                    </x-dropdown-link>
                </form>
            </li>
        </ul>
    </div>
</nav>
