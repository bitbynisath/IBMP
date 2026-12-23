<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use App\Models\Attachment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BudgetRequestController extends Controller
{
    public function index()
    {
        $budgetRequests = BudgetRequest::query()
            ->with(['requester', 'quotationAttachment'])
            ->latest()
            ->paginate(15);

        return view('marketing_finance.budget_requests.index', [
            'budgetRequests' => $budgetRequests,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'campaign_id' => ['nullable', 'integer'],
            'budget_type' => ['required', 'string', 'max:30', Rule::in([
                'Media',
                'Creative Production',
                'Testing',
                'Influencer',
                'Other',
            ])],
            'requested_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'currency' => ['required', 'string', 'size:3', Rule::in(['LKR', 'USD'])],
            'purpose' => ['required', 'string', 'max:255'],
            'date_required' => ['required', 'date'],
            'quotation_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx', 'max:10240'],
            'status' => ['nullable', 'string', 'max:20', Rule::in([
                'Draft',
                'Submitted',
                'Approved L1',
                'Approved L2',
                'Rejected',
                'Released',
            ])],
        ]);

        $attachmentId = null;
        if ($request->hasFile('quotation_attachment')) {
            $attachmentId = $this->storeAttachment($request->file('quotation_attachment'));
        }

        BudgetRequest::create([
            'campaign_id' => $validated['campaign_id'] ?? null,
            'budget_type' => $validated['budget_type'],
            'requested_amount' => $validated['requested_amount'],
            'currency' => $validated['currency'],
            'purpose' => $validated['purpose'],
            'date_required' => $validated['date_required'],
            'quotation_attachment_id' => $attachmentId,
            'requested_by' => Auth::id(),
            'status' => $validated['status'] ?? 'Draft',
        ]);

        return response()->json([
            'message' => 'Budget request created successfully.',
        ], 201);
    }

    public function show(BudgetRequest $budgetRequest)
    {
        $budgetRequest->load([
            'requester',
            'quotationAttachment',
            'approvals.approver',
            'financeReleases',
        ]);

        return view('marketing_finance.budget_requests.show', [
            'budgetRequest' => $budgetRequest,
        ]);
    }

    public function update(Request $request, BudgetRequest $budgetRequest): JsonResponse
    {
        $validated = $request->validate([
            'campaign_id' => ['nullable', 'integer'],
            'budget_type' => ['required', 'string', 'max:30', Rule::in([
                'Media',
                'Creative Production',
                'Testing',
                'Influencer',
                'Other',
            ])],
            'requested_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'currency' => ['required', 'string', 'size:3', Rule::in(['LKR', 'USD'])],
            'purpose' => ['required', 'string', 'max:255'],
            'date_required' => ['required', 'date'],
            'quotation_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx', 'max:10240'],
            'status' => ['required', 'string', 'max:20', Rule::in([
                'Draft',
                'Submitted',
                'Approved L1',
                'Approved L2',
                'Rejected',
                'Released',
            ])],
        ]);

        $oldAttachment = $budgetRequest->quotationAttachment;
        $budgetRequest->update([
            'campaign_id' => $validated['campaign_id'] ?? null,
            'budget_type' => $validated['budget_type'],
            'requested_amount' => $validated['requested_amount'],
            'currency' => $validated['currency'],
            'purpose' => $validated['purpose'],
            'date_required' => $validated['date_required'],
            'status' => $validated['status'],
        ]);
        if ($request->hasFile('quotation_attachment')) {
            $budgetRequest->update([
                'quotation_attachment_id' => $this->storeAttachment($request->file('quotation_attachment')),
            ]);
            if ($oldAttachment) {
                Storage::disk('public')->delete($oldAttachment->file_path);
                $oldAttachment->delete();
            }
        }

        return response()->json([
            'message' => 'Budget request updated successfully.',
            'id' => $budgetRequest->id,
        ]);
    }

    public function destroy(BudgetRequest $budgetRequest): JsonResponse
    {
        $attachment = $budgetRequest->quotationAttachment;
        $budgetRequest->delete();
        if ($attachment) {
            Storage::disk('public')->delete($attachment->file_path);
            $attachment->delete();
        }

        return response()->json([
            'message' => 'Budget request deleted successfully.',
            'id' => $budgetRequest->id,
        ]);
    }

    private function storeAttachment($file): int
    {
        $path = $file->store('attachments', 'public');
        $attachment = Attachment::create([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => Auth::id(),
        ]);
        return $attachment->id;
    }
}
