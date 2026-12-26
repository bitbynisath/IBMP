<?php

namespace App\Http\Controllers;

use App\DataTables\OrganizationDataTable;
use App\Models\Organization;
use App\Services\CodeGenerator;
use App\Services\OrganizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class OrganizationController extends Controller
{
    public function index(OrganizationDataTable $dataTable): mixed
    {
        $parentGroups = Organization::active()
            ->where('org_type', 'group')
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return $dataTable->render('organizations.index', compact('parentGroups'));
    }

    public function nextCode(OrganizationService $organizationService): JsonResponse
    {
        return response()->json([
            'code' => $organizationService->nextCode(),
        ]);
    }

    public function store(Request $request, CodeGenerator $codeGenerator): JsonResponse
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
                'unique:organizations,code',
            ],
            'name' => ['required', 'string', 'max:150'],
            'org_type' => ['required', 'in:group,company'],
            'parent_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'registration_no' => ['nullable', 'string', 'max:50'],
            'founded_by' => ['nullable', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'phone_full' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'currency_code' => ['nullable', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'code.unique' => 'The organization code has already been taken.',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.Str::random(10).'.'.$image->getClientOriginalExtension();
            $imagePath = public_path('Images/organizations');

            File::ensureDirectoryExists($imagePath);
            $image->move($imagePath, $imageName);
        }

        Organization::create([
            'parent_id' => $validated['parent_id'] ?? null,
            'org_type' => $validated['org_type'],
            'code' => $validated['code'] ?? $codeGenerator->next('organization'),
            'name' => $validated['name'],
            'registration_no' => $validated['registration_no'] ?? null,
            'founded_by' => $validated['founded_by'] ?? null,
            'address' => $validated['address'] ?? null,
            'phone' => ($validated['phone_full'] ?? null) ?: ($validated['phone'] ?? null),
            'email' => $validated['email'] ?? null,
            'currency_code' => $validated['currency_code'] ?? 'LKR',
            'image' => $imageName,
            'status' => 'active',
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Organization created successfully.',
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
            'phone_full' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'currency_code' => ['nullable', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $organization = Organization::findOrFail($validated['id']);

        if ($request->hasFile('image')) {
            if ($organization->image) {
                $oldImage = public_path('Images/organizations/'.basename($organization->image));

                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            $image = $request->file('image');
            $imageName = time().'_'.Str::random(10).'.'.$image->getClientOriginalExtension();
            $imagePath = public_path('Images/organizations');

            File::ensureDirectoryExists($imagePath);
            $image->move($imagePath, $imageName);
            $validated['image'] = $imageName;
        }

        $organization->update([
            'parent_id' => $validated['parent_id'] ?? null,
            'org_type' => $validated['org_type'],
            'name' => $validated['name'],
            'registration_no' => $validated['registration_no'] ?? null,
            'founded_by' => $validated['founded_by'] ?? null,
            'address' => $validated['address'] ?? null,
            'phone' => ($validated['phone_full'] ?? null) ?: ($validated['phone'] ?? null),
            'email' => $validated['email'] ?? null,
            'currency_code' => $validated['currency_code'] ?? 'LKR',
            'image' => $validated['image'] ?? $organization->image,
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Organization updated successfully.',
        ]);
    }

    public function deactivate(Request $request, Organization $organization, OrganizationService $organizationService): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:750'],
        ]);

        $error = $organizationService->deactivate($organization, $validated['reason']);
        if ($error !== null) {
            return response()->json(['message' => $error], 422);
        }

        return response()->json([
            'message' => 'Organization deactivated successfully.',
        ]);
    }

    public function reactivate(Request $request, Organization $organization, OrganizationService $organizationService): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:750'],
        ]);

        $error = $organizationService->reactivate($organization, $validated['reason']);
        if ($error !== null) {
            return response()->json(['message' => $error], 422);
        }

        return response()->json([
            'message' => 'Organization reactivated successfully.',
        ]);
    }
}
