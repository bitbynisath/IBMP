<?php

namespace App\Http\Controllers;

use App\DataTables\BusinessItemDataTable;
use App\Models\Branch;
use App\Models\BusinessItem;
use App\Models\BusinessUnit;
use App\Services\BusinessItemService;
use App\Services\DataScope;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BusinessItemController extends Controller
{
    public function index(BusinessItemDataTable $dataTable): mixed
    {
        $businessUnits = BusinessUnit::query()
            ->forUser(Auth::user())
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return $dataTable->render(
            'business-items.index',
            compact('businessUnits')
        );
    }

    public function nextCode(BusinessItemService $service): JsonResponse
    {
        return response()->json([
            'code' => $service->nextCode(),
        ]);
    }

    public function options(
        Request $request,
        DataScope $dataScope
    ): JsonResponse {
        $businessUnitId = (int) $request->query('business_unit_id');

        $businessUnit = BusinessUnit::query()
            ->whereKey($businessUnitId)
            ->where('status', 'active')
            ->first();

        if (
            ! $businessUnit ||
            ! $dataScope->canAccessBusinessUnit(
                Auth::user(),
                $businessUnit
            )
        ) {
            return response()->json([
                'branches' => [],
            ], 403);
        }

        $branches = Branch::query()
            ->where('business_unit_id', $businessUnit->id)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return response()->json([
            'branches' => $branches,
        ]);
    }

    public function show(
        BusinessItem $businessItem,
        DataScope $dataScope
    ): JsonResponse {
        if (
            ! $businessItem->businessUnit ||
            ! $dataScope->canAccessBusinessUnit(
                Auth::user(),
                $businessItem->businessUnit
            )
        ) {
            abort(404);
        }

        $businessItem->load([
            'businessUnit',
            'branch',
            'course',
            'treatment',
        ]);

        return response()->json([
            'item' => $businessItem,
        ]);
    }

    public function store(
        Request $request,
        BusinessItemService $service
    ): JsonResponse {
        $validated = $request->validate(
            $this->validationRules(true)
        );

        $validated['status'] ??= 'draft';

        $this->validateSeatLimits($validated);

        $item = $service->create($validated);

        return response()->json([
            'message' => 'Business Item created successfully.',
            'item' => $item,
        ], 201);
    }

    public function update(
        Request $request,
        BusinessItemService $service
    ): JsonResponse {
        $validated = $request->validate([
            'id' => [
                'required',
                'integer',
                'exists:business_items,id',
            ],
            ...$this->validationRules(false),
        ]);

        $this->validateSeatLimits($validated);

        $item = BusinessItem::findOrFail($validated['id']);

        $item = $service->update($item, $validated);

        return response()->json([
            'message' => 'Business Item updated successfully.',
            'item' => $item,
        ]);
    }

    public function deactivate(
        Request $request,
        BusinessItem $businessItem,
        BusinessItemService $service
    ): JsonResponse {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:750'],
        ]);

        $error = $service->deactivate(
            $businessItem,
            $validated['reason']
        );

        if ($error !== null) {
            return response()->json([
                'message' => $error,
            ], 422);
        }

        return response()->json([
            'message' => 'Business Item deactivated successfully.',
        ]);
    }

    public function reactivate(
        Request $request,
        BusinessItem $businessItem,
        BusinessItemService $service
    ): JsonResponse {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:750'],
        ]);

        $error = $service->reactivate(
            $businessItem,
            $validated['reason']
        );

        if ($error !== null) {
            return response()->json([
                'message' => $error,
            ], 422);
        }

        return response()->json([
            'message' => 'Business Item reactivated successfully.',
        ]);
    }

    protected function validationRules(
        bool $allowStatus = true
    ): array {
        $rules = [
            'business_unit_id' => [
                'required',
                'integer',
                'exists:business_units,id',
            ],

            'branch_id' => [
                'nullable',
                'integer',
                'exists:branches,id',
            ],

            'item_type' => [
                'required',
                Rule::in(['course', 'treatment', 'service']),
            ],

            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'start_date' => ['nullable', 'date'],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],

            'registration_close_date' => [
                'nullable',
                'date',
            ],

            'eligibility' => ['nullable', 'string'],
            'languages' => ['nullable', 'array'],
            'languages.*' => ['string', 'max:100'],
            'locations' => ['nullable', 'string'],

            // Course details
            'course' => [
                'required_if:item_type,course',
                'nullable',
                'array',
            ],

            'course.qualification_type' => [
                'nullable', 'string', 'max:255',
            ],

            'course.duration' => [
                'nullable', 'string', 'max:255',
            ],

            'course.delivery_method' => [
                'nullable', 'string', 'max:255',
            ],

            'course.registration_open_date' => [
                'nullable', 'date',
            ],

            'course.max_seats' => [
                'nullable', 'integer', 'min:0',
            ],

            'course.min_students' => [
                'nullable', 'integer', 'min:0',
            ],

            'course.benefits' => ['nullable', 'string'],
            'course.certification' => ['nullable', 'string'],
            'course.trainers' => ['nullable', 'string'],
            'course.career_outcomes' => ['nullable', 'string'],

            // Treatment details
            'treatment' => [
                'required_if:item_type,treatment',
                'nullable',
                'array',
            ],

            'treatment.duration' => [
                'nullable', 'string', 'max:255',
            ],

            'treatment.daily_capacity' => [
                'nullable', 'integer', 'min:0',
            ],

            'treatment.consultation_required' => [
                'nullable', 'boolean',
            ],

            'treatment.suitable_patient_profile' => [
                'nullable', 'string',
            ],

            'treatment.treatment_concern' => [
                'nullable', 'string',
            ],

            'treatment.operational_requirements' => [
                'nullable', 'string',
            ],

            'treatment.responsible_team' => [
                'nullable', 'string',
            ],

            'treatment.is_multi_session' => [
                'nullable', 'boolean',
            ],
        ];

        if ($allowStatus) {
            $rules['status'] = [
                'sometimes',
                Rule::in(['draft', 'active']),
            ];
        }

        return $rules;
    }

    protected function validateSeatLimits(array $data): void
    {
        $course = $data['course'] ?? [];

        $minimum = $course['min_students'] ?? null;
        $maximum = $course['max_seats'] ?? null;

        if (
            $minimum !== null &&
            $maximum !== null &&
            (int) $minimum > (int) $maximum
        ) {
            throw ValidationException::withMessages([
                'course.min_students' =>
                    'Minimum students cannot exceed maximum seats.',
            ]);
        }
    }
}
