<?php

namespace App\Http\Controllers;

use App\DataTables\BusinessUnitDataTable;
use App\Models\BusinessUnit;
use App\Models\Organization;
use App\Services\BusinessUnitService;
use App\Services\CodeGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BusinessUnitController extends Controller
{
    public function index(BusinessUnitDataTable $dataTable): mixed
    {
        $organizations = Organization::query()
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'status']);

        $activeOrganizations = $organizations->where('status', 'active')->values();

        return $dataTable->render('business-units.index', compact('organizations', 'activeOrganizations'));
    }

    public function nextCode(BusinessUnitService $businessUnitService): JsonResponse
    {
        return response()->json([
            'code' => $businessUnitService->nextCode(),
        ]);
    }

    public function heads(Request $request, BusinessUnitService $businessUnitService): JsonResponse
    {
        $organizationId = (int) $request->query('organization_id', 0);

        return response()->json([
            'heads' => $businessUnitService->heads($organizationId),
        ]);
    }

    public function store(Request $request, CodeGenerator $codeGenerator): JsonResponse
    {
        if ($request->filled('code')) {
            $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        }

        $validated = $request->validate([
            'code' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^[A-Z0-9]+(-[A-Z0-9]+)*$/',
                'unique:business_units,code',
            ],
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('business_units', 'name')->where('organization_id', $request->input('organization_id')),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'head_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'code.unique' => 'The business unit code has already been taken.',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.Str::random(10).'.'.$image->getClientOriginalExtension();
            $imagePath = public_path('Images/business-units');

            File::ensureDirectoryExists($imagePath);
            $image->move($imagePath, $imageName);
        }

        BusinessUnit::create([
            'organization_id' => $validated['organization_id'],
            'code' => $validated['code'] ?? $codeGenerator->next('business_unit'),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'head_user_id' => $validated['head_user_id'] ?? null,
            'image' => $imageName,
            'status' => 'active',
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Business unit created successfully.',
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:business_units,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'head_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $businessUnit = BusinessUnit::findOrFail($validated['id']);

        if ($request->hasFile('image')) {
            if ($businessUnit->image) {
                $oldImage = public_path('Images/business-units/'.basename($businessUnit->image));

                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            $image = $request->file('image');
            $imageName = time().'_'.Str::random(10).'.'.$image->getClientOriginalExtension();
            $imagePath = public_path('Images/business-units');

            File::ensureDirectoryExists($imagePath);
            $image->move($imagePath, $imageName);
            $validated['image'] = $imageName;
        }

        $businessUnit->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'head_user_id' => $validated['head_user_id'] ?? null,
            'image' => $validated['image'] ?? $businessUnit->image,
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Business unit updated successfully.',
        ]);
    }

    public function deactivate(Request $request, BusinessUnit $businessUnit, BusinessUnitService $businessUnitService): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:750'],
        ]);

        $error = $businessUnitService->deactivate($businessUnit, $validated['reason']);
        if ($error !== null) {
            return response()->json(['message' => $error], 422);
        }

        return response()->json([
            'message' => 'Business unit deactivated successfully.',
        ]);
    }

    public function reactivate(Request $request, BusinessUnit $businessUnit, BusinessUnitService $businessUnitService): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:750'],
        ]);

        $error = $businessUnitService->reactivate($businessUnit, $validated['reason']);
        if ($error !== null) {
            return response()->json(['message' => $error], 422);
        }

        return response()->json([
            'message' => 'Business unit reactivated successfully.',
        ]);
    }
}
