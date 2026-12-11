<?php

namespace App\Models;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'employee_code',
        'organization_id',
        'join_date',
        'status',
        'last_login_at',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'join_date' => 'date',
            'last_login_at' => 'datetime',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Marketing Finance Relationships
    |--------------------------------------------------------------------------
    */

    public function budgetRequests(): HasMany
    {
        return $this->hasMany(BudgetRequest::class, 'created_by');
    }

    public function reviewedBudgetRequests(): HasMany
    {
        return $this->hasMany(BudgetRequest::class, 'reviewed_by');
    }

    public function approvedBudgetRequests(): HasMany
    {
        return $this->hasMany(BudgetRequest::class, 'approved_by');
    }

    public function budgetApprovals(): HasMany
    {
        return $this->hasMany(BudgetApproval::class, 'reviewer_id');
    }

    public function financeReleases(): HasMany
    {
        return $this->hasMany(FinanceRelease::class, 'released_by');
    }

    public function marketingExpenses(): HasMany
    {
        return $this->hasMany(MarketingExpense::class, 'recorded_by');
    }

    public function expenseReconciliations(): HasMany
    {
        return $this->hasMany(ExpenseReconciliation::class, 'reconciled_by');
    }

    public function reportedDiscrepancies(): HasMany
    {
        return $this->hasMany(ReconciliationDiscrepancy::class, 'reported_by');
    }

    public function resolvedDiscrepancies(): HasMany
    {
        return $this->hasMany(ReconciliationDiscrepancy::class, 'resolved_by');
    }

    public function generatedCampaignFinancialSummaries(): HasMany
    {
        return $this->hasMany(CampaignFinancialSummary::class, 'generated_by');
    }
}
