# IBMP Project Notes

- The user's module is Module 1: Administration & Security. Never change other modules' tables or code.
- Seeders created/updated (2026-12-15): `PermissionCategorySeeder`, `PermissionSeeder`, `RoleSeeder`, `CodeSequenceSeeder`, `SystemSettingSeeder`.
- Organizations screen built: 2026-12-15, files listed in the final report.
- The shared services `CodeGenerator`, `AuditLogger`, `DeactivationGuard` and `DataScope` are reusable by every Module 1 screen.
- UI consistency rule: Every page must use the exact same UI, color palette, card designs, layout, Bootstrap 5 modals, DataTables, jQuery Validate, $.ajax, and SweetAlert2 style as the existing screens (e.g. `tasks/index.blade.php` and `organizations/index.blade.php`) — never introduce a different UI design.
- Marketing UI alignment: The Marketing teammate created the project's UI. Once their module is pushed to `develop` and merged into this branch (the user will inform us), analyze the Marketing module's UI/design and match all Module 1 pages to that same UI and design.
