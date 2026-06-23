<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class BudgetItem extends Model
{
    use Auditable;

    protected $fillable = [
        'agency_id',
        'fiscal_year_id',
        'category_id',
        'title',
        'description',
        'approved_amount',
        'released_amount',
        'status',
        'created_by',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'approved_amount' => 'decimal:2',
            'released_amount' => 'decimal:2',
        ];
    }

    protected function remainingAmount(): Attribute
    {
        return Attribute::get(
            fn (): float => (float) $this->approved_amount - (float) $this->released_amount
        );
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function fiscalYear(): BelongsTo
    {
        return $this->belongsTo(FiscalYear::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BudgetCategory::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(BudgetApproval::class);
    }

    public function fundReleases(): HasMany
    {
        return $this->hasMany(FundRelease::class);
    }

    public function obligations(): HasMany
    {
        return $this->hasMany(Obligation::class);
    }

    public function expenditures(): HasMany
    {
        return $this->hasMany(Expenditure::class);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'reference');
    }
}
