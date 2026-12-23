<?php

namespace App\Services\MarketingFinance;

use App\Models\Attachment;
use App\Models\BudgetRequest;
use App\Models\FinanceRelease;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FinanceReleaseService
{
    public function create(BudgetRequest $budgetRequest, array $validated, ?UploadedFile $proofAttachment = null): FinanceRelease
    {
        return DB::transaction(function () use ($budgetRequest, $validated, $proofAttachment) {
            $attachmentId = $proofAttachment
                ? $this->storeAttachment($proofAttachment)
                : null;

            $release = FinanceRelease::create([
                'budget_request_id' => $budgetRequest->id,
                'released_amount' => $validated['released_amount'],
                'release_date' => $validated['release_date'],
                'payment_method' => $validated['payment_method'],
                'reference_no' => $validated['reference_no'] ?? null,
                'proof_attachment_id' => $attachmentId,
                'finance_officer_id' => Auth::id(),
                'notes' => $validated['notes'] ?? null,
                'reconciliation_status' => $validated['reconciliation_status'],
            ]);

            $budgetRequest->update(['status' => 'Released']);

            return $release;
        });
    }

    public function update(FinanceRelease $release, array $validated, ?UploadedFile $proofAttachment = null): FinanceRelease
    {
        return DB::transaction(function () use ($release, $validated, $proofAttachment) {
            $oldAttachment = $release->proofAttachment;

            $release->update([
                'released_amount' => $validated['released_amount'],
                'release_date' => $validated['release_date'],
                'payment_method' => $validated['payment_method'],
                'reference_no' => $validated['reference_no'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'reconciliation_status' => $validated['reconciliation_status'],
            ]);

            if ($proofAttachment) {
                $release->update([
                    'proof_attachment_id' => $this->storeAttachment($proofAttachment),
                ]);

                if ($oldAttachment) {
                    Storage::disk('public')->delete($oldAttachment->file_path);
                    $oldAttachment->delete();
                }
            }

            return $release;
        });
    }

    public function delete(FinanceRelease $release): void
    {
        DB::transaction(function () use ($release) {
            $budgetRequest = $release->budgetRequest;
            $attachment = $release->proofAttachment;

            $release->delete();

            if ($attachment) {
                Storage::disk('public')->delete($attachment->file_path);
                $attachment->delete();
            }

            if ($budgetRequest && ! $budgetRequest->financeReleases()->exists()) {
                $budgetRequest->update(['status' => 'Approved L2']);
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
