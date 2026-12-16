<?php

namespace App\Http\Controllers;

use App\DataTables\BusinessItemDataTable;
use App\Models\Branch;
use App\Models\BusinessItem;
use App\Models\BusinessUnit;
use App\Models\CodeSequence;
use App\Models\ItemType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BusinessItemController extends Controller
{
    /**
     * Display a listing of Business Items.
     */
    public function index(BusinessItemDataTable $dataTable)
    {
        $dataTable = $dataTable->html();

        return view('business_items.index', compact('dataTable'));
    }

    /**
     * Return Business Item DataTable records.
     */
    public function data(BusinessItemDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
    }

    /**
     * Show the form for creating a new Business Item.
     */
    public function create()
    {
        return view('business_items.create', $this->formOptions());
    }

    /**
     * Store a newly created Business Item.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->validationRules($request));

        $businessItem = DB::transaction(function () use ($validated) {

            $item = new BusinessItem($validated);

            $item->item_code = CodeSequence::nextCode('business_item');
            $item->created_by = Auth::id();

            $item->save();

            return $item;
        });

        return response()->json([
            'message' => 'Business Item created successfully.',
            'item_code' => $businessItem->item_code,
        ], 201);
    }

    /**
     * Display the specified Business Item.
     */
    public function show(BusinessItem $businessItem)
    {
        $businessItem->load([
            'itemType',
            'businessUnit',
            'branch',
            'course',
            'treatment',
            'creator',
            'updater',
        ]);

        return view('business_items.show', compact('businessItem'));
    }

    /**
     * Show the form for editing a Business Item.
     */
    public function edit(BusinessItem $businessItem)
    {
        $data = $this->formOptions();

        $data['businessItem'] = $businessItem;

        return view('business_items.edit', $data);
    }

    /**
     * Update the specified Business Item.
     */
    public function update(
        Request $request,
        BusinessItem $businessItem
    ): JsonResponse {

        $validated = $request->validate($this->validationRules($request));

        $businessItem->fill($validated);

        $businessItem->updated_by = Auth::id();

        $businessItem->save();

        return response()->json([
            'message' => 'Business Item updated successfully.',
        ]);
    }

    /**
     * Soft delete the specified Business Item.
     */
    public function destroy(BusinessItem $businessItem): JsonResponse
    {
        $businessItem->delete();

        return response()->json([
            'message' => 'Business Item deleted successfully.',
        ]);
    }

    /**
     * Get data required for Business Item forms.
     */
    private function formOptions(): array
    {
        return [
            'itemTypes' => ItemType::orderBy('name')->get(),

            'businessUnits' => BusinessUnit::orderBy('name')->get(),

            'branches' => Branch::orderBy('name')->get(),
        ];
    }

    /**
     * Business Item validation rules.
     */
    private function validationRules(Request $request): array
    {
        return [
            'item_type_id' => [
                'required',
                'exists:item_types,id',
            ],

            'business_unit_id' => [
                'required',
                'exists:business_units,id',
            ],

            'branch_id' => [
                'nullable',
                'integer',
                Rule::exists('branches', 'id')
                    ->where('business_unit_id', $request->input('business_unit_id')),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'regular_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'offer_price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'currency' => [
                'required',
                'string',
                'size:3',
            ],

            'start_date' => [
                'nullable',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
            ],

            'registration_close_date' => [
                'nullable',
                'date',
            ],

            'capacity' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'target_sales' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'target_revenue' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'eligibility' => [
                'nullable',
                'string',
            ],

            'languages' => [
                'nullable',
                'array',
            ],

            'languages.*' => [
                'string',
                'max:50',
            ],

            'locations' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:draft,active,inactive',
            ],
        ];
    }
}
