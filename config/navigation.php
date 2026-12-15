<?php

/*
|--------------------------------------------------------------------------
| Sidebar navigation
|--------------------------------------------------------------------------
|
| The single source for the sidebar menu. The Blade partial only loops over
| what App\Support\Navigation builds from this file.
|
| Item keys:
|   label       Text shown in the menu.
|   icon        Tabler icon class (top-level items only).
|   route       Route name, or null while the page isn't built yet ("Soon").
|   active      Route name pattern(s) that highlight the item. Defaults to route.
|   permission  Permission name, or null for everyone.
|   badge       Optional key into the badge counts from AppServiceProvider.
|   children    Optional list of child items (same keys, no icon).
|
| Visibility:
|   - Built items: shown if permission is null or the user has it.
|   - Upcoming items (no route): once their permission exists, same rule;
|     until then only users with `upcoming_role` see them.
|   - A parent is hidden when no child is visible; a section is hidden when
|     none of its items are visible.
|
*/

return [

    // Set to false to hide every item that has no route yet.
    'show_upcoming' => true,

    // Role that sees upcoming items whose permission doesn't exist yet.
    'upcoming_role' => 'Super Admin',

    'sections' => [

        [
            'key' => 'main',
            'title' => 'Main',
            'items' => [
                ['label' => 'Dashboard', 'icon' => 'ti-layout-dashboard', 'route' => 'dashboard', 'permission' => null],
                ['label' => 'My Tasks & Notifications', 'icon' => 'ti-inbox', 'route' => 'my-tasks.index', 'active' => 'my-tasks.*', 'permission' => 'view tasks', 'badge' => 'open_tasks'],
            ],
        ],

        [
            'key' => 'organization',
            'title' => 'Organization',
            'items' => [
                ['label' => 'Organization', 'icon' => 'ti-building', 'children' => [
                    ['label' => 'Business Units', 'route' => null, 'permission' => 'view business units'],
                    ['label' => 'Branches', 'route' => null, 'permission' => 'view branches'],
                    ['label' => 'Departments', 'route' => null, 'permission' => 'view departments'],
                    ['label' => 'Teams', 'route' => null, 'permission' => 'view teams'],
                    ['label' => 'Employees', 'route' => null, 'permission' => 'view employees'],
                    ['label' => 'Employee Transfers', 'route' => null, 'permission' => 'view employee transfers'],
                ]],
            ],
        ],

        [
            'key' => 'marketing',
            'title' => 'Marketing & Campaigns',
            'items' => [
                ['label' => 'Marketing Planning', 'icon' => 'ti-speakerphone', 'children' => [
                    ['label' => 'Marketing Plans', 'route' => 'marketing-plans.index', 'active' => 'marketing-plans.*', 'permission' => 'view marketing plans'],
                    ['label' => 'Historical Benchmarks', 'route' => null, 'permission' => 'view historical benchmarks'],
                    ['label' => 'What-If Simulator', 'route' => null, 'permission' => 'view what if scenarios'],
                ]],
                ['label' => 'Campaigns', 'icon' => 'ti-target', 'route' => null, 'permission' => 'view campaigns'],
                ['label' => 'Creative Management', 'icon' => 'ti-palette', 'route' => null, 'permission' => 'view creatives'],
                ['label' => 'Campaign Budgets', 'icon' => 'ti-wallet', 'route' => null, 'permission' => 'view campaign budgets'],
                ['label' => 'Campaign Performance', 'icon' => 'ti-chart-line', 'route' => null, 'permission' => 'view campaign performance'],
            ],
        ],

        [
            'key' => 'acquisition',
            'title' => 'Customer Acquisition',
            'items' => [
                ['label' => 'Inquiries', 'icon' => 'ti-message-circle', 'route' => null, 'permission' => 'view inquiries'],
                ['label' => 'Leads', 'icon' => 'ti-users', 'route' => null, 'active' => 'leads.*', 'permission' => 'view leads'],
                ['label' => 'Lead Assignment', 'icon' => 'ti-user-share', 'route' => null, 'permission' => 'assign leads'],
                ['label' => 'Sales Follow-ups', 'icon' => 'ti-phone', 'route' => null, 'permission' => 'view follow-ups'],
                ['label' => 'Conversions', 'icon' => 'ti-heart-handshake', 'route' => null, 'permission' => 'view conversions'],
            ],
        ],

        [
            'key' => 'operations',
            'title' => 'Business Operations',
            'items' => [
                ['label' => 'Courses', 'icon' => 'ti-school', 'children' => [
                    ['label' => 'Course Management', 'route' => null, 'permission' => 'view courses'],
                    ['label' => 'Registrations & Enrollments', 'route' => null, 'permission' => 'view registrations'],
                    ['label' => 'Semesters & Sessions', 'route' => null, 'permission' => 'view semesters'],
                ]],
                ['label' => 'Treatment', 'icon' => 'ti-stethoscope', 'children' => [
                    ['label' => 'Treatment Services', 'route' => null, 'permission' => 'view treatment services'],
                    ['label' => 'Appointments', 'route' => null, 'permission' => 'view appointments'],
                    ['label' => 'Treatment Sessions', 'route' => null, 'permission' => 'view treatment sessions'],
                ]],
                ['label' => 'Customers', 'icon' => 'ti-id-badge-2', 'route' => null, 'permission' => 'view customers'],
                ['label' => 'Customer Cases', 'icon' => 'ti-folder', 'route' => null, 'permission' => 'view customer cases'],
            ],
        ],

        [
            'key' => 'finance',
            'title' => 'Finance',
            'items' => [
                ['label' => 'Finance Dashboard', 'icon' => 'ti-building-bank', 'route' => null, 'permission' => 'view finance dashboard'],
                ['label' => 'Budget Approvals', 'icon' => 'ti-clipboard-check', 'route' => null, 'permission' => 'approve budgets'],
                ['label' => 'Payments & Verification', 'icon' => 'ti-receipt', 'route' => null, 'permission' => 'view payments'],
                ['label' => 'Transactions', 'icon' => 'ti-file-invoice', 'route' => null, 'permission' => 'view transactions'],
                ['label' => 'Outstanding Dues', 'icon' => 'ti-coin', 'route' => null, 'permission' => 'view outstanding dues'],
                ['label' => 'Financial Reports', 'icon' => 'ti-report-money', 'route' => null, 'permission' => 'view financial reports'],
            ],
        ],

        [
            'key' => 'reports',
            'title' => 'Reports & Intelligence',
            'items' => [
                ['label' => 'Organization Reports', 'icon' => 'ti-chart-pie', 'route' => null, 'permission' => 'view organization reports'],
                ['label' => 'Branch Performance', 'icon' => 'ti-git-branch', 'route' => null, 'permission' => 'view branch performance'],
                ['label' => 'Employee Performance', 'icon' => 'ti-users-group', 'route' => null, 'permission' => 'view employee performance'],
                ['label' => 'Business Analytics', 'icon' => 'ti-trending-up', 'route' => null, 'permission' => 'view business analytics'],
            ],
        ],

        [
            'key' => 'administration',
            'title' => 'Administration',
            'items' => [
                ['label' => 'Roles & Permissions', 'icon' => 'ti-shield-check', 'route' => null, 'permission' => 'manage roles'],
                ['label' => 'Audit Logs', 'icon' => 'ti-history', 'route' => null, 'permission' => 'view audit logs'],
                ['label' => 'System Settings', 'icon' => 'ti-settings', 'route' => null, 'permission' => 'manage settings'],
            ],
        ],

    ],

];
