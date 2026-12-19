@php
    $navId = $navId ?? 'nav';
    $sidebarUser = Auth::user();
    $sidebarRole = $sidebarUser->getRoleNames()->first();
    $openTasks = $navBadges['open_tasks'] ?? 0;

    // Super Admin also sees the pages that aren't built yet ("Soon")
    $showSoon = $sidebarUser->hasRole('Super Admin');

    // Which section or dropdown contains the current page: add your routes when a page is built
    $mainOpen = request()->routeIs('dashboard', 'my-tasks.*');
    $organizationOpen = false;
    $organizationGroupOpen = false;
    $marketingOpen = request()->routeIs('marketing-plans.*', 'campaigns.*', 'campaign-audiences.*', 'campaign-phases.*', 'creatives.*', 'creative-versions.*', 'creative-assignments.*', 'creative-approvals.*', 'ads.*');
    $marketingPlanningOpen = request()->routeIs('marketing-plans.*');
    $campaignsOpen = request()->routeIs('campaigns.*', 'campaign-audiences.*', 'campaign-phases.*', 'ads.*');
    $creativesOpen = request()->routeIs('creatives.*', 'creative-versions.*', 'creative-assignments.*', 'creative-approvals.*');
    $acquisitionOpen = false;
    $operationsOpen = false;
    $coursesOpen = false;
    $treatmentOpen = false;
    $financeOpen = false;
    $reportsOpen = false;
    $administrationOpen = false;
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
    {{-- Main --}}
    <div class="nav-section" data-nav-section="main">
        <button type="button" class="nav-section-toggle" aria-expanded="{{ $mainOpen ? 'true' : 'false' }}"
            aria-controls="{{ $navId }}-section-main" data-nav-toggle>
            <span>Main</span>
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="nav-group {{ $mainOpen ? 'is-open' : '' }}" id="{{ $navId }}-section-main" @unless ($mainOpen) inert @endunless>
            <div class="nav-group-inner">
                <ul class="nav-list">
                    <li class="nav-entry" data-nav-item data-label="dashboard">
                        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            data-nav-section="main" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                            <i class="ti ti-layout-dashboard" aria-hidden="true"></i>
                            <span class="sidebar-link-label">Dashboard</span>
                        </a>
                    </li>

                    @can('view tasks')
                        <li class="nav-entry" data-nav-item data-label="my tasks &amp; notifications">
                            <a href="{{ route('my-tasks.index') }}" class="sidebar-link {{ request()->routeIs('my-tasks.*') ? 'active' : '' }}"
                                data-nav-section="main" @if (request()->routeIs('my-tasks.*')) aria-current="page" @endif>
                                <i class="ti ti-inbox" aria-hidden="true"></i>
                                <span class="sidebar-link-label">My Tasks &amp; Notifications</span>
                                {{-- Always rendered (hidden at 0) so IBMP.counts.apply() can update it live --}}
                                <span class="sidebar-badge" data-badge="open_tasks" @if ($openTasks <= 0) hidden @endif><span data-badge-value>{{ $openTasks }}</span><span class="visually-hidden"> open</span></span>
                            </a>
                        </li>
                    @endcan
                </ul>
            </div>
        </div>
    </div>

    {{-- Organization --}}
    @if ($showSoon || $sidebarUser->canAny(['view business units', 'view branches', 'view departments', 'view teams', 'view employees', 'view employee transfers']))
        <div class="nav-section" data-nav-section="organization">
            <button type="button" class="nav-section-toggle" aria-expanded="{{ $organizationOpen ? 'true' : 'false' }}"
                aria-controls="{{ $navId }}-section-organization" data-nav-toggle>
                <span>Organization</span>
                <i class="ti ti-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="nav-group {{ $organizationOpen ? 'is-open' : '' }}" id="{{ $navId }}-section-organization" @unless ($organizationOpen) inert @endunless>
                <div class="nav-group-inner">
                    <ul class="nav-list">
                        @if ($showSoon || $sidebarUser->canAny(['view business units', 'view branches', 'view departments', 'view teams', 'view employees', 'view employee transfers']))
                            <li class="nav-entry" data-nav-item data-label="organization">
                                <button type="button" class="sidebar-link is-parent" aria-expanded="{{ $organizationGroupOpen ? 'true' : 'false' }}"
                                    aria-controls="{{ $navId }}-group-organization-organization" data-nav-group-toggle>
                                    <i class="ti ti-building" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Organization</span>
                                    <i class="ti ti-chevron-down sidebar-chevron" aria-hidden="true"></i>
                                </button>
                                <div class="nav-group {{ $organizationGroupOpen ? 'is-open' : '' }}" id="{{ $navId }}-group-organization-organization" @unless ($organizationGroupOpen) inert @endunless>
                                    <div class="nav-group-inner">
                                        <ul class="nav-children">
                                            @if ($showSoon || $sidebarUser->can('view business units'))
                                                <li class="nav-entry" data-nav-item data-label="business units">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Business Units</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif

                                            @if ($showSoon || $sidebarUser->can('view branches'))
                                                <li class="nav-entry" data-nav-item data-label="branches">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Branches</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif

                                            @if ($showSoon || $sidebarUser->can('view departments'))
                                                <li class="nav-entry" data-nav-item data-label="departments">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Departments</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif

                                            @if ($showSoon || $sidebarUser->can('view teams'))
                                                <li class="nav-entry" data-nav-item data-label="teams">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Teams</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif

                                            @if ($showSoon || $sidebarUser->can('view employees'))
                                                <li class="nav-entry" data-nav-item data-label="employees">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Employees</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif

                                            @if ($showSoon || $sidebarUser->can('view employee transfers'))
                                                <li class="nav-entry" data-nav-item data-label="employee transfers">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Employee Transfers</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Marketing & Campaigns --}}
    @if ($showSoon || $sidebarUser->canAny(['view marketing plan', 'view historical benchmark', 'view what if scenario', 'view campaigns', 'view campaign audiences', 'view campaign phases', 'view ads', 'view creatives', 'view creative versions', 'view creative assignments', 'view creative approvals', 'view campaign budget', 'view campaign performance']))
        <div class="nav-section" data-nav-section="marketing">
            <button type="button" class="nav-section-toggle" aria-expanded="{{ $marketingOpen ? 'true' : 'false' }}"
                aria-controls="{{ $navId }}-section-marketing" data-nav-toggle>
                <span>Marketing &amp; Campaigns</span>
                <i class="ti ti-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="nav-group {{ $marketingOpen ? 'is-open' : '' }}" id="{{ $navId }}-section-marketing" @unless ($marketingOpen) inert @endunless>
                <div class="nav-group-inner">
                    <ul class="nav-list">
                        @if ($showSoon || $sidebarUser->canAny(['view marketing plan', 'view historical benchmark', 'view what if scenario']))
                            <li class="nav-entry" data-nav-item data-label="marketing planning">
                                <button type="button" class="sidebar-link is-parent" aria-expanded="{{ $marketingPlanningOpen ? 'true' : 'false' }}"
                                    aria-controls="{{ $navId }}-group-marketing-marketing-planning" data-nav-group-toggle>
                                    <i class="ti ti-speakerphone" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Marketing Planning</span>
                                    <i class="ti ti-chevron-down sidebar-chevron" aria-hidden="true"></i>
                                </button>
                                <div class="nav-group {{ $marketingPlanningOpen ? 'is-open' : '' }}" id="{{ $navId }}-group-marketing-marketing-planning" @unless ($marketingPlanningOpen) inert @endunless>
                                    <div class="nav-group-inner">
                                        <ul class="nav-children">
                                            {{-- "Soon" until the marketing-plans routes are merged --}}
                                            @if (Route::has('marketing-plans.index') && $sidebarUser->can('view marketing plan'))
                                                <li class="nav-entry" data-nav-item data-label="marketing plans">
                                                    <a href="{{ route('marketing-plans.index') }}" class="sidebar-link is-child {{ request()->routeIs('marketing-plans.*') ? 'active' : '' }}"
                                                        data-nav-section="marketing" data-nav-group="marketing-marketing-planning" @if (request()->routeIs('marketing-plans.*')) aria-current="page" @endif>
                                                        <span class="sidebar-link-label">Marketing Plans</span>
                                                    </a>
                                                </li>
                                            @elseif ($showSoon && ! Route::has('marketing-plans.index'))
                                                <li class="nav-entry" data-nav-item data-label="marketing plans">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Marketing Plans</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif

                                            @if ($showSoon || $sidebarUser->can('view historical benchmark'))
                                                <li class="nav-entry" data-nav-item data-label="historical benchmarks">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Historical Benchmarks</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif

                                            @if ($showSoon || $sidebarUser->can('view what if scenario'))
                                                <li class="nav-entry" data-nav-item data-label="what-if simulator">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">What-If Simulator</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @endif

                        @if ($sidebarUser->canAny(['view campaigns', 'view campaign audiences', 'view campaign phases', 'view ads']))
                            <li class="nav-entry" data-nav-item data-label="campaigns">
                                <button type="button" class="sidebar-link is-parent" aria-expanded="{{ $campaignsOpen ? 'true' : 'false' }}"
                                    aria-controls="{{ $navId }}-group-marketing-campaigns" data-nav-group-toggle>
                                    <i class="ti ti-target" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Campaigns</span>
                                    <i class="ti ti-chevron-down sidebar-chevron" aria-hidden="true"></i>
                                </button>
                                <div class="nav-group {{ $campaignsOpen ? 'is-open' : '' }}" id="{{ $navId }}-group-marketing-campaigns" @unless ($campaignsOpen) inert @endunless>
                                    <div class="nav-group-inner">
                                        <ul class="nav-children">
                                            @can('view campaigns')
                                                <li class="nav-entry" data-nav-item data-label="campaigns">
                                                    <a href="{{ route('campaigns.index') }}" class="sidebar-link is-child {{ request()->routeIs('campaigns.*') ? 'active' : '' }}"
                                                        data-nav-section="marketing" data-nav-group="marketing-campaigns" @if (request()->routeIs('campaigns.*')) aria-current="page" @endif>
                                                        <span class="sidebar-link-label">Campaigns</span>
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('view campaign audiences')
                                                <li class="nav-entry" data-nav-item data-label="campaign audiences">
                                                    <a href="{{ route('campaign-audiences.index') }}" class="sidebar-link is-child {{ request()->routeIs('campaign-audiences.*') ? 'active' : '' }}"
                                                        data-nav-section="marketing" data-nav-group="marketing-campaigns" @if (request()->routeIs('campaign-audiences.*')) aria-current="page" @endif>
                                                        <span class="sidebar-link-label">Campaign Audiences</span>
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('view campaign phases')
                                                <li class="nav-entry" data-nav-item data-label="campaign phases">
                                                    <a href="{{ route('campaign-phases.index') }}" class="sidebar-link is-child {{ request()->routeIs('campaign-phases.*') ? 'active' : '' }}"
                                                        data-nav-section="marketing" data-nav-group="marketing-campaigns" @if (request()->routeIs('campaign-phases.*')) aria-current="page" @endif>
                                                        <span class="sidebar-link-label">Campaign Phases</span>
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('view ads')
                                                <li class="nav-entry" data-nav-item data-label="ads">
                                                    <a href="{{ route('ads.index') }}" class="sidebar-link is-child {{ request()->routeIs('ads.*') ? 'active' : '' }}"
                                                        data-nav-section="marketing" data-nav-group="marketing-campaigns" @if (request()->routeIs('ads.*')) aria-current="page" @endif>
                                                        <span class="sidebar-link-label">Ads</span>
                                                    </a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @endif

                        @if ($sidebarUser->canAny(['view creatives', 'view creative versions', 'view creative assignments', 'view creative approvals']))
                            <li class="nav-entry" data-nav-item data-label="creative management">
                                <button type="button" class="sidebar-link is-parent" aria-expanded="{{ $creativesOpen ? 'true' : 'false' }}"
                                    aria-controls="{{ $navId }}-group-marketing-creative-management" data-nav-group-toggle>
                                    <i class="ti ti-palette" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Creative Management</span>
                                    <i class="ti ti-chevron-down sidebar-chevron" aria-hidden="true"></i>
                                </button>
                                <div class="nav-group {{ $creativesOpen ? 'is-open' : '' }}" id="{{ $navId }}-group-marketing-creative-management" @unless ($creativesOpen) inert @endunless>
                                    <div class="nav-group-inner">
                                        <ul class="nav-children">
                                            @can('view creatives')
                                                <li class="nav-entry" data-nav-item data-label="creatives">
                                                    <a href="{{ route('creatives.index') }}" class="sidebar-link is-child {{ request()->routeIs('creatives.*') ? 'active' : '' }}"
                                                        data-nav-section="marketing" data-nav-group="marketing-creative-management" @if (request()->routeIs('creatives.*')) aria-current="page" @endif>
                                                        <span class="sidebar-link-label">Creatives</span>
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('view creative versions')
                                                <li class="nav-entry" data-nav-item data-label="creative versions">
                                                    <a href="{{ route('creative-versions.index') }}" class="sidebar-link is-child {{ request()->routeIs('creative-versions.*') ? 'active' : '' }}"
                                                        data-nav-section="marketing" data-nav-group="marketing-creative-management" @if (request()->routeIs('creative-versions.*')) aria-current="page" @endif>
                                                        <span class="sidebar-link-label">Creative Versions</span>
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('view creative assignments')
                                                <li class="nav-entry" data-nav-item data-label="creative assignments">
                                                    <a href="{{ route('creative-assignments.index') }}" class="sidebar-link is-child {{ request()->routeIs('creative-assignments.*') ? 'active' : '' }}"
                                                        data-nav-section="marketing" data-nav-group="marketing-creative-management" @if (request()->routeIs('creative-assignments.*')) aria-current="page" @endif>
                                                        <span class="sidebar-link-label">Creative Assignments</span>
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('view creative approvals')
                                                <li class="nav-entry" data-nav-item data-label="creative approvals">
                                                    <a href="{{ route('creative-approvals.index') }}" class="sidebar-link is-child {{ request()->routeIs('creative-approvals.*') ? 'active' : '' }}"
                                                        data-nav-section="marketing" data-nav-group="marketing-creative-management" @if (request()->routeIs('creative-approvals.*')) aria-current="page" @endif>
                                                        <span class="sidebar-link-label">Creative Approvals</span>
                                                    </a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view campaign budget'))
                            <li class="nav-entry" data-nav-item data-label="campaign budgets">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-wallet" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Campaign Budgets</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view campaign performance'))
                            <li class="nav-entry" data-nav-item data-label="campaign performance">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-chart-line" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Campaign Performance</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Customer Acquisition --}}
    @if ($showSoon || $sidebarUser->canAny(['view inquiries', 'view leads', 'assign leads', 'view follow-ups', 'view conversions']))
        <div class="nav-section" data-nav-section="acquisition">
            <button type="button" class="nav-section-toggle" aria-expanded="{{ $acquisitionOpen ? 'true' : 'false' }}"
                aria-controls="{{ $navId }}-section-acquisition" data-nav-toggle>
                <span>Customer Acquisition</span>
                <i class="ti ti-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="nav-group {{ $acquisitionOpen ? 'is-open' : '' }}" id="{{ $navId }}-section-acquisition" @unless ($acquisitionOpen) inert @endunless>
                <div class="nav-group-inner">
                    <ul class="nav-list">
                        @if ($showSoon || $sidebarUser->can('view inquiries'))
                            <li class="nav-entry" data-nav-item data-label="inquiries">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-message-circle" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Inquiries</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view leads'))
                            <li class="nav-entry" data-nav-item data-label="leads">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-users" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Leads</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('assign leads'))
                            <li class="nav-entry" data-nav-item data-label="lead assignment">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-user-share" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Lead Assignment</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view follow-ups'))
                            <li class="nav-entry" data-nav-item data-label="sales follow-ups">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-phone" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Sales Follow-ups</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view conversions'))
                            <li class="nav-entry" data-nav-item data-label="conversions">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-heart-handshake" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Conversions</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Business Operations --}}
    @if ($showSoon || $sidebarUser->canAny(['view courses', 'view registrations', 'view semesters', 'view treatment services', 'view appointments', 'view treatment sessions', 'view customers', 'view customer cases']))
        <div class="nav-section" data-nav-section="operations">
            <button type="button" class="nav-section-toggle" aria-expanded="{{ $operationsOpen ? 'true' : 'false' }}"
                aria-controls="{{ $navId }}-section-operations" data-nav-toggle>
                <span>Business Operations</span>
                <i class="ti ti-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="nav-group {{ $operationsOpen ? 'is-open' : '' }}" id="{{ $navId }}-section-operations" @unless ($operationsOpen) inert @endunless>
                <div class="nav-group-inner">
                    <ul class="nav-list">
                        @if ($showSoon || $sidebarUser->canAny(['view courses', 'view registrations', 'view semesters']))
                            <li class="nav-entry" data-nav-item data-label="courses">
                                <button type="button" class="sidebar-link is-parent" aria-expanded="{{ $coursesOpen ? 'true' : 'false' }}"
                                    aria-controls="{{ $navId }}-group-operations-courses" data-nav-group-toggle>
                                    <i class="ti ti-school" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Courses</span>
                                    <i class="ti ti-chevron-down sidebar-chevron" aria-hidden="true"></i>
                                </button>
                                <div class="nav-group {{ $coursesOpen ? 'is-open' : '' }}" id="{{ $navId }}-group-operations-courses" @unless ($coursesOpen) inert @endunless>
                                    <div class="nav-group-inner">
                                        <ul class="nav-children">
                                            @if ($showSoon || $sidebarUser->can('view courses'))
                                                <li class="nav-entry" data-nav-item data-label="course management">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Course Management</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif

                                            @if ($showSoon || $sidebarUser->can('view registrations'))
                                                <li class="nav-entry" data-nav-item data-label="registrations &amp; enrollments">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Registrations &amp; Enrollments</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif

                                            @if ($showSoon || $sidebarUser->can('view semesters'))
                                                <li class="nav-entry" data-nav-item data-label="semesters &amp; sessions">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Semesters &amp; Sessions</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->canAny(['view treatment services', 'view appointments', 'view treatment sessions']))
                            <li class="nav-entry" data-nav-item data-label="treatment">
                                <button type="button" class="sidebar-link is-parent" aria-expanded="{{ $treatmentOpen ? 'true' : 'false' }}"
                                    aria-controls="{{ $navId }}-group-operations-treatment" data-nav-group-toggle>
                                    <i class="ti ti-stethoscope" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Treatment</span>
                                    <i class="ti ti-chevron-down sidebar-chevron" aria-hidden="true"></i>
                                </button>
                                <div class="nav-group {{ $treatmentOpen ? 'is-open' : '' }}" id="{{ $navId }}-group-operations-treatment" @unless ($treatmentOpen) inert @endunless>
                                    <div class="nav-group-inner">
                                        <ul class="nav-children">
                                            @if ($showSoon || $sidebarUser->can('view treatment services'))
                                                <li class="nav-entry" data-nav-item data-label="treatment services">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Treatment Services</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif

                                            @if ($showSoon || $sidebarUser->can('view appointments'))
                                                <li class="nav-entry" data-nav-item data-label="appointments">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Appointments</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif

                                            @if ($showSoon || $sidebarUser->can('view treatment sessions'))
                                                <li class="nav-entry" data-nav-item data-label="treatment sessions">
                                                    <span class="sidebar-link is-child is-upcoming" role="link" aria-disabled="true">
                                                        <span class="sidebar-link-label">Treatment Sessions</span>
                                                        <span class="sidebar-soon">Soon</span>
                                                    </span>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view customers'))
                            <li class="nav-entry" data-nav-item data-label="customers">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-id-badge-2" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Customers</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view customer cases'))
                            <li class="nav-entry" data-nav-item data-label="customer cases">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-folder" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Customer Cases</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Finance --}}
    @if ($showSoon || $sidebarUser->canAny(['view finance dashboard', 'approve budgets', 'view payments', 'view transactions', 'view outstanding dues', 'view financial reports']))
        <div class="nav-section" data-nav-section="finance">
            <button type="button" class="nav-section-toggle" aria-expanded="{{ $financeOpen ? 'true' : 'false' }}"
                aria-controls="{{ $navId }}-section-finance" data-nav-toggle>
                <span>Finance</span>
                <i class="ti ti-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="nav-group {{ $financeOpen ? 'is-open' : '' }}" id="{{ $navId }}-section-finance" @unless ($financeOpen) inert @endunless>
                <div class="nav-group-inner">
                    <ul class="nav-list">
                        @if ($showSoon || $sidebarUser->can('view finance dashboard'))
                            <li class="nav-entry" data-nav-item data-label="finance dashboard">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-building-bank" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Finance Dashboard</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('approve budgets'))
                            <li class="nav-entry" data-nav-item data-label="budget approvals">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-clipboard-check" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Budget Approvals</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view payments'))
                            <li class="nav-entry" data-nav-item data-label="payments &amp; verification">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-receipt" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Payments &amp; Verification</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view transactions'))
                            <li class="nav-entry" data-nav-item data-label="transactions">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-file-invoice" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Transactions</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view outstanding dues'))
                            <li class="nav-entry" data-nav-item data-label="outstanding dues">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-coin" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Outstanding Dues</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view financial reports'))
                            <li class="nav-entry" data-nav-item data-label="financial reports">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-report-money" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Financial Reports</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Reports & Intelligence --}}
    @if ($showSoon || $sidebarUser->canAny(['view organization reports', 'view branch performance', 'view employee performance', 'view business analytics']))
        <div class="nav-section" data-nav-section="reports">
            <button type="button" class="nav-section-toggle" aria-expanded="{{ $reportsOpen ? 'true' : 'false' }}"
                aria-controls="{{ $navId }}-section-reports" data-nav-toggle>
                <span>Reports &amp; Intelligence</span>
                <i class="ti ti-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="nav-group {{ $reportsOpen ? 'is-open' : '' }}" id="{{ $navId }}-section-reports" @unless ($reportsOpen) inert @endunless>
                <div class="nav-group-inner">
                    <ul class="nav-list">
                        @if ($showSoon || $sidebarUser->can('view organization reports'))
                            <li class="nav-entry" data-nav-item data-label="organization reports">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-chart-pie" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Organization Reports</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view branch performance'))
                            <li class="nav-entry" data-nav-item data-label="branch performance">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-git-branch" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Branch Performance</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view employee performance'))
                            <li class="nav-entry" data-nav-item data-label="employee performance">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-users-group" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Employee Performance</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view business analytics'))
                            <li class="nav-entry" data-nav-item data-label="business analytics">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-trending-up" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Business Analytics</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Administration --}}
    @if ($showSoon || $sidebarUser->canAny(['manage roles', 'view audit logs', 'manage settings']))
        <div class="nav-section" data-nav-section="administration">
            <button type="button" class="nav-section-toggle" aria-expanded="{{ $administrationOpen ? 'true' : 'false' }}"
                aria-controls="{{ $navId }}-section-administration" data-nav-toggle>
                <span>Administration</span>
                <i class="ti ti-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="nav-group {{ $administrationOpen ? 'is-open' : '' }}" id="{{ $navId }}-section-administration" @unless ($administrationOpen) inert @endunless>
                <div class="nav-group-inner">
                    <ul class="nav-list">
                        @if ($showSoon || $sidebarUser->can('manage roles'))
                            <li class="nav-entry" data-nav-item data-label="roles &amp; permissions">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-shield-check" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Roles &amp; Permissions</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('view audit logs'))
                            <li class="nav-entry" data-nav-item data-label="audit logs">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-history" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">Audit Logs</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif

                        @if ($showSoon || $sidebarUser->can('manage settings'))
                            <li class="nav-entry" data-nav-item data-label="system settings">
                                <span class="sidebar-link is-upcoming" role="link" aria-disabled="true">
                                    <i class="ti ti-settings" aria-hidden="true"></i>
                                    <span class="sidebar-link-label">System Settings</span>
                                    <span class="sidebar-soon">Soon</span>
                                </span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    @endif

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
