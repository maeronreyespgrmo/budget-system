<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Obligation extends Model
{
    use Auditable;

    protected $fillable = [
        'budget_item_id',
        'amount',
        'description',
        'obligated_by',
        'date_obligated',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date_obligated' => 'date',
        ];
    }

    public function budgetItem(): BelongsTo
    {
        return $this->belongsTo(BudgetItem::class);
    }

    public function obliger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'obligated_by');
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
