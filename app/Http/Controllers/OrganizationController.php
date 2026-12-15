<?php

namespace App\Http\Controllers;

use App\DataTables\OrganizationDataTable;
use App\Models\Organization;
use App\Services\AuditLogger;
use App\Services\CodeGenerator;
use App\Services\DataScope;
use App\Services\DeactivationGuard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrganizationController extends Controller
{
    public function __construct(
        protected CodeGenerator $codeGenerator,
        protected AuditLogger $auditLogger,
        protected DeactivationGuard $deactivationGuard,
        protected DataScope $dataScope,
    ) {}

    /** @return mixed */
    public function index(OrganizationDataTable $dataTable)
    {
        $dataTable = $dataTable->html();

        $parentGroups = $this->dataScope
            ->applyToOrganizations(
                Organization::active()->where('org_type', 'group'),
                Auth::user()
            )
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return view('organizations.index', compact('dataTable', 'parentGroups'));
    }

    public function data(Request $request, OrganizationDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
    }

    public function nextCode(): JsonResponse
    {
        return response()->json([
            'code' => $this->codeGenerator->peek('organization'),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        if ($request->filled('code')) {
            $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        }

        if ($request->filled('currency_code')) {
            $request->merge(['currency_code' => strtoupper(trim((string) $request->input('currency_code')))]);
        }

        $validated = $request->validate([
            'code' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^[A-Z0-9]+(-[A-Z0-9]+)*$/',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value !== null && $value !== '' && Organization::whereRaw('LOWER(code) = ?', [strtolower((string) $value)])->exists()) {
                        $fail('The organization code has already been taken.');
                    }
                },
            ],
            'name' => ['required', 'string', 'max:150'],
            'org_type' => ['required', 'in:group,company'],
            'parent_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'registration_no' => ['nullable', 'string', 'max:50'],
            'founded_by' => ['nullable', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'currency_code' => ['nullable', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->validateParentRelationship(
            $validated['org_type'],
            isset($validated['parent_id']) ? (int) $validated['parent_id'] : null
        );

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = $this->uploadImage($request->file('image'));
        }

        $organization = DB::transaction(function () use ($validated, $imageName): Organization {
            $submittedCode = strtoupper(trim((string) ($validated['code'] ?? '')));
            $suggestedCode = strtoupper($this->codeGenerator->peek('organization'));

            if ($submittedCode === '' || $submittedCode === $suggestedCode) {
                $code = $this->codeGenerator->next('organization');
            } else {
                $code = $submittedCode;
                $this->codeGenerator->registerCustom('organization', $code);
            }

            $org = Organization::create([
                'parent_id' => $validated['parent_id'] ?? null,
                'org_type' => $validated['org_type'],
                'code' => $code,
                'name' => $validated['name'],
                'registration_no' => $validated['registration_no'] ?? null,
                'founded_by' => $validated['founded_by'] ?? null,
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'currency_code' => $validated['currency_code'] ?? 'LKR',
                'image' => $imageName,
                'status' => 'active',
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            $this->auditLogger->record('create', $org, null, [
                'code' => $org->code,
                'name' => $org->name,
                'org_type' => $org->org_type,
                'parent_id' => $org->parent_id,
                'currency_code' => $org->currency_code,
                'status' => $org->status,
            ]);

            return $org;
        });

        return response()->json([
            'message' => 'Organization created successfully.',
            'data' => ['id' => $organization->id, 'code' => $organization->code],
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        if ($request->filled('currency_code')) {
            $request->merge(['currency_code' => strtoupper(trim((string) $request->input('currency_code')))]);
        }

        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:150'],
            'org_type' => ['required', 'in:group,company'],
            'parent_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'registration_no' => ['nullable', 'string', 'max:50'],
            'founded_by' => ['nullable', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'currency_code' => ['nullable', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $organization = Organization::findOrFail($validated['id']);

        if (! $this->dataScope->canAccessOrganization(Auth::user(), $organization)) {
            abort(404);
        }

        $this->validateParentRelationship(
            $validated['org_type'],
            isset($validated['parent_id']) ? (int) $validated['parent_id'] : null,
            $organization
        );

        $newImageName = $organization->image;
        $oldImageToDelete = null;

        if ($request->hasFile('image')) {
            if ($organization->image) {
                $oldImageToDelete = public_path('Images/organizations/'.basename($organization->image));
            }
            $newImageName = $this->uploadImage($request->file('image'));
        }

        $updates = [
            'parent_id' => $validated['parent_id'] ?? null,
            'org_type' => $validated['org_type'],
            'name' => $validated['name'],
            'registration_no' => $validated['registration_no'] ?? null,
            'founded_by' => $validated['founded_by'] ?? null,
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'currency_code' => $validated['currency_code'] ?? 'LKR',
            'image' => $newImageName,
        ];

        DB::transaction(function () use ($organization, $updates): void {
            $previous = [];
            $new = [];

            foreach ($updates as $field => $value) {
                if ($organization->{$field} !== $value) {
                    $previous[$field] = $organization->{$field};
                    $new[$field] = $value;
                }
            }

            $organization->update(array_merge($updates, [
                'updated_by' => Auth::id(),
            ]));

            $this->auditLogger->record(
                'update',
                $organization,
                $previous ?: null,
                $new ?: null
            );
        });

        if ($oldImageToDelete && file_exists($oldImageToDelete)) {
            unlink($oldImageToDelete);
        }

        return response()->json([
            'message' => 'Organization updated successfully.',
        ]);
    }

    public function deactivate(Request $request, Organization $organization): JsonResponse
    {
        if (! $this->dataScope->canAccessOrganization(Auth::user(), $organization)) {
            abort(404);
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:750'],
        ]);

        $blockers = $this->deactivationGuard->blockers($organization);
        if (! empty($blockers)) {
            return response()->json([
                'message' => 'Cannot deactivate: '.implode(', ', $blockers).'.',
            ], 422);
        }

        DB::transaction(function () use ($organization, $validated): void {
            $previousStatus = $organization->status;

            $organization->update([
                'status' => 'inactive',
                'updated_by' => Auth::id(),
            ]);

            $this->auditLogger->record(
                'deactivate',
                $organization,
                ['status' => $previousStatus],
                ['status' => 'inactive'],
                $validated['reason'] ?? null
            );
        });

        return response()->json([
            'message' => 'Organization deactivated successfully.',
        ]);
    }

    public function reactivate(Organization $organization): JsonResponse
    {
        if (! $this->dataScope->canAccessOrganization(Auth::user(), $organization)) {
            abort(404);
        }

        if ($organization->parent_id !== null) {
            $parent = $organization->parent;
            if ($parent && $parent->status !== 'active') {
                return response()->json([
                    'message' => 'Cannot reactivate: parent organization is inactive.',
                ], 422);
            }
        }

        DB::transaction(function () use ($organization): void {
            $previousStatus = $organization->status;

            $organization->update([
                'status' => 'active',
                'updated_by' => Auth::id(),
            ]);

            $this->auditLogger->record(
                'reactivate',
                $organization,
                ['status' => $previousStatus],
                ['status' => 'active']
            );
        });

        return response()->json([
            'message' => 'Organization reactivated successfully.',
        ]);
    }

    protected function validateParentRelationship(string $orgType, ?int $parentId, ?Organization $current = null): void
    {
        if ($parentId === null) {
            return;
        }

        if ($orgType === 'group') {
            throw ValidationException::withMessages([
                'parent_id' => ['A group organization cannot have a parent.'],
            ]);
        }

        if ($current !== null && $parentId === (int) $current->id) {
            throw ValidationException::withMessages([
                'parent_id' => ['An organization cannot be its own parent.'],
            ]);
        }

        $parent = Organization::find($parentId);

        if (! $parent || $parent->org_type !== 'group' || $parent->status !== 'active') {
            throw ValidationException::withMessages([
                'parent_id' => ['The selected parent must be an active group organization.'],
            ]);
        }

        if ($current !== null) {
            $visited = [$current->id];
            $cursor = $parent;
            while ($cursor !== null) {
                if (in_array($cursor->id, $visited, true)) {
                    throw ValidationException::withMessages([
                        'parent_id' => ['An organization cannot have a descendant as its parent.'],
                    ]);
                }
                $visited[] = $cursor->id;
                $cursor = $cursor->parent;
            }
        }
    }

    protected function uploadImage(\Illuminate\Http\UploadedFile $image): string
    {
        $imageName = time().'_'.Str::random(10).'.'.$image->getClientOriginalExtension();
        $imagePath = public_path('Images/organizations');

        File::ensureDirectoryExists($imagePath);
        $image->move($imagePath, $imageName);

        return $imageName;
    }
}
