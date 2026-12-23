<?php

namespace App\Services\MarketingFinance;

use App\Models\Attachment;
use App\Models\MarketingExpense;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MarketingExpenseService
{
    public function create(array $validated, ?UploadedFile $receiptAttachment = null): MarketingExpense
    {
        return DB::transaction(function () use ($validated, $receiptAttachment) {
            $attachmentId = $receiptAttachment
                ? $this->storeAttachment($receiptAttachment)
                : null;

            return MarketingExpense::create([
                'campaign_id' => $validated['campaign_id'] ?? null,
                'category' => $validated['category'],
                'description' => $validated['description'],
                'amount' => $validated['amount'],
                'currency' => $validated['currency'],
                'spent_on' => $validated['spent_on'],
                'receipt_attachment_id' => $attachmentId,
                'recorded_by' => Auth::id(),
            ]);
        });
    }

    public function update(MarketingExpense $expense, array $validated, ?UploadedFile $receiptAttachment = null): MarketingExpense
    {
        return DB::transaction(function () use ($expense, $validated, $receiptAttachment) {
            $oldAttachment = $expense->receiptAttachment;

            $expense->update([
                'campaign_id' => $validated['campaign_id'] ?? null,
                'category' => $validated['category'],
                'description' => $validated['description'],
                'amount' => $validated['amount'],
                'currency' => $validated['currency'],
                'spent_on' => $validated['spent_on'],
            ]);

            if ($receiptAttachment) {
                $expense->update([
                    'receipt_attachment_id' => $this->storeAttachment($receiptAttachment),
                ]);

                if ($oldAttachment) {
                    Storage::disk('public')->delete($oldAttachment->file_path);
                    $oldAttachment->delete();
                }
            }

            return $expense;
        });
    }

    public function delete(MarketingExpense $expense): void
    {
        DB::transaction(function () use ($expense) {
            $attachment = $expense->receiptAttachment;
            $expense->delete();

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
