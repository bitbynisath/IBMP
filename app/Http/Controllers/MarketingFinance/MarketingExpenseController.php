<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\MarketingExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MarketingExpenseController extends Controller
{
    public function index()
    {
        $expenses = MarketingExpense::query()
            ->with(['recorder', 'receiptAttachment', 'reconciliations'])
            ->latest('spent_on')
            ->latest()
            ->paginate(15);

        return view('marketing_finance.marketing_expenses.index', [
            'expenses' => $expenses,
        ]);
    }

    public function create()
    {
        return view('marketing_finance.marketing_expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'campaign_id' => ['nullable', 'integer'],
            'category' => ['required', 'string', 'max:20', Rule::in([
                'Ad Spend',
                'Boosting',
                'Printing',
                'Production',
                'Influencer',
                'Other',
            ])],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'currency' => ['required', 'string', 'size:3', Rule::in(['LKR', 'USD'])],
            'spent_on' => ['required', 'date'],
            'receipt_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $attachmentId = null;

            if ($request->hasFile('receipt_attachment')) {
                $attachmentId = $this->storeAttachment($request->file('receipt_attachment'));
            }

            MarketingExpense::create([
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

        return redirect()
            ->route('marketing-expenses.index')
            ->with('success', 'Marketing expense created successfully.');
    }

    public function show(MarketingExpense $marketingExpense)
    {
        $marketingExpense->load([
            'recorder',
            'receiptAttachment',
            'reconciliations.financeRelease',
            'reconciliations.reconciledBy',
        ]);

        return view('marketing_finance.marketing_expenses.show', [
            'marketingExpense' => $marketingExpense,
        ]);
    }

    public function edit(MarketingExpense $marketingExpense)
    {
        $marketingExpense->load('receiptAttachment');

        return view('marketing_finance.marketing_expenses.edit', [
            'marketingExpense' => $marketingExpense,
        ]);
    }

    public function update(Request $request, MarketingExpense $marketingExpense)
    {
        $validated = $request->validate([
            'campaign_id' => ['nullable', 'integer'],
            'category' => ['required', 'string', 'max:20', Rule::in([
                'Ad Spend',
                'Boosting',
                'Printing',
                'Production',
                'Influencer',
                'Other',
            ])],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'currency' => ['required', 'string', 'size:3', Rule::in(['LKR', 'USD'])],
            'spent_on' => ['required', 'date'],
            'receipt_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        DB::transaction(function () use ($request, $validated, $marketingExpense) {
            $oldAttachment = $marketingExpense->receiptAttachment;

            $marketingExpense->update([
                'campaign_id' => $validated['campaign_id'] ?? null,
                'category' => $validated['category'],
                'description' => $validated['description'],
                'amount' => $validated['amount'],
                'currency' => $validated['currency'],
                'spent_on' => $validated['spent_on'],
            ]);

            if ($request->hasFile('receipt_attachment')) {
                $newAttachmentId = $this->storeAttachment($request->file('receipt_attachment'));

                $marketingExpense->update([
                    'receipt_attachment_id' => $newAttachmentId,
                ]);

                if ($oldAttachment) {
                    Storage::disk('public')->delete($oldAttachment->file_path);
                    $oldAttachment->delete();
                }
            }
        });

        return redirect()
            ->route('marketing-expenses.index')
            ->with('success', 'Marketing expense updated successfully.');
    }

    public function destroy(MarketingExpense $marketingExpense)
    {
        DB::transaction(function () use ($marketingExpense) {
            $attachment = $marketingExpense->receiptAttachment;

            $marketingExpense->delete();

            if ($attachment) {
                Storage::disk('public')->delete($attachment->file_path);
                $attachment->delete();
            }
        });

        return redirect()
            ->route('marketing-expenses.index')
            ->with('success', 'Marketing expense deleted successfully.');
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
