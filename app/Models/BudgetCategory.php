<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BudgetCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function budgetItems(): HasMany
    {
        return $this->hasMany(BudgetItem::class, 'category_id');
    }
}
