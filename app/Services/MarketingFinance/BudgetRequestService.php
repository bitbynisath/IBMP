<?php

namespace App\Services\MarketingFinance;

use App\Models\Attachment;
use App\Models\BudgetRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BudgetRequestService
{
    public function create(array $validated, ?UploadedFile $quotationAttachment = null): BudgetRequest
    {
        return DB::transaction(function () use ($validated, $quotationAttachment) {
            $attachmentId = $quotationAttachment
                ? $this->storeAttachment($quotationAttachment)
                : null;

            return BudgetRequest::create([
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
        });
    }

    public function update(BudgetRequest $budgetRequest, array $validated, ?UploadedFile $quotationAttachment = null): BudgetRequest
    {
        return DB::transaction(function () use ($budgetRequest, $validated, $quotationAttachment) {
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

            if ($quotationAttachment) {
                $budgetRequest->update([
                    'quotation_attachment_id' => $this->storeAttachment($quotationAttachment),
                ]);

                if ($oldAttachment) {
                    Storage::disk('public')->delete($oldAttachment->file_path);
                    $oldAttachment->delete();
                }
            }

            return $budgetRequest;
        });
    }

    public function delete(BudgetRequest $budgetRequest): void
    {
        DB::transaction(function () use ($budgetRequest) {
            $attachment = $budgetRequest->quotationAttachment;
            $budgetRequest->delete();

            if ($attachment) {
                Storage::disk('public')->delete($attachment->file_path);
                $attachment->delete();
            }
        });
    }

    private function storeAttachment(UploadedFile $file): int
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
