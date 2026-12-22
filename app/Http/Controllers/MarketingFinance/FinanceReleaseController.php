<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\BudgetRequest;
use App\Models\FinanceRelease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FinanceReleaseController extends Controller
{
    public function index(BudgetRequest $budgetRequest)
    {
        $releases = $budgetRequest->financeReleases()
            ->with(['financeOfficer', 'proofAttachment'])
            ->latest('release_date')
            ->latest()
            ->get();

        return view('marketing_finance.finance_releases.index', [
            'budgetRequest' => $budgetRequest,
            'releases' => $releases,
        ]);
    }

    public function create(BudgetRequest $budgetRequest)
    {
        return view('marketing_finance.finance_releases.create', [
            'budgetRequest' => $budgetRequest,
        ]);
    }

    public function store(Request $request, BudgetRequest $budgetRequest)
    {
        $validated = $request->validate([
            'released_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'release_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'max:20', Rule::in([
                'Bank Transfer',
                'Cheque',
                'Cash',
                'Card',
            ])],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'proof_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:255'],
            'reconciliation_status' => ['required', 'string', 'max:20', Rule::in([
                'Pending',
                'Reconciled',
            ])],
        ]);

        DB::transaction(function () use ($request, $validated, $budgetRequest) {
            $attachmentId = null;

            if ($request->hasFile('proof_attachment')) {
                $attachmentId = $this->storeAttachment($request->file('proof_attachment'));
            }

            FinanceRelease::create([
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

            $budgetRequest->update([
                'status' => 'Released',
            ]);
        });

        return redirect()
            ->route('budget-requests.show', $budgetRequest)
            ->with('success', 'Finance release created successfully.');
    }

    public function show(FinanceRelease $financeRelease)
    {
        $financeRelease->load([
            'budgetRequest',
            'proofAttachment',
            'financeOfficer',
            'expenseReconciliations',
        ]);

        return view('marketing_finance.finance_releases.show', [
            'financeRelease' => $financeRelease,
        ]);
    }

    public function edit(FinanceRelease $financeRelease)
    {
        $financeRelease->load(['budgetRequest', 'proofAttachment']);

        return view('marketing_finance.finance_releases.edit', [
            'financeRelease' => $financeRelease,
        ]);
    }

    public function update(Request $request, FinanceRelease $financeRelease)
    {
        $validated = $request->validate([
            'released_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'release_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'max:20', Rule::in([
                'Bank Transfer',
                'Cheque',
                'Cash',
                'Card',
            ])],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'proof_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:255'],
            'reconciliation_status' => ['required', 'string', 'max:20', Rule::in([
                'Pending',
                'Reconciled',
            ])],
        ]);

        DB::transaction(function () use ($request, $validated, $financeRelease) {
            $oldAttachment = $financeRelease->proofAttachment;

            $financeRelease->update([
                'released_amount' => $validated['released_amount'],
                'release_date' => $validated['release_date'],
                'payment_method' => $validated['payment_method'],
                'reference_no' => $validated['reference_no'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'reconciliation_status' => $validated['reconciliation_status'],
            ]);

            if ($request->hasFile('proof_attachment')) {
                $newAttachmentId = $this->storeAttachment($request->file('proof_attachment'));

                $financeRelease->update([
                    'proof_attachment_id' => $newAttachmentId,
                ]);

                if ($oldAttachment) {
                    Storage::disk('public')->delete($oldAttachment->file_path);
                    $oldAttachment->delete();
                }
            }
        });

        return redirect()
            ->route('finance-releases.show', $financeRelease)
            ->with('success', 'Finance release updated successfully.');
    }

    public function destroy(FinanceRelease $financeRelease)
    {
        DB::transaction(function () use ($financeRelease) {
            $budgetRequest = $financeRelease->budgetRequest;
            $attachment = $financeRelease->proofAttachment;

            $financeRelease->delete();

            if ($attachment) {
                Storage::disk('public')->delete($attachment->file_path);
                $attachment->delete();
            }

            if ($budgetRequest && ! $budgetRequest->financeReleases()->exists()) {
                $budgetRequest->update([
                    'status' => 'Approved L2',
                ]);
            }
        });

        return redirect()
            ->route('budget-requests.show', $financeRelease->budget_request_id)
            ->with('success', 'Finance release deleted successfully.');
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
