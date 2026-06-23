<?php

namespace App\Models;

use App\Traits\Auditable;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role_id', 'agency_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use Auditable, HasFactory, Notifiable;

    protected array $auditHidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function createdBudgetItems(): HasMany
    {
        return $this->hasMany(BudgetItem::class, 'created_by');
    }

    public function approvedBudgetItems(): HasMany
    {
        return $this->hasMany(BudgetItem::class, 'approved_by');
    }

    public function budgetApprovals(): HasMany
    {
        return $this->hasMany(BudgetApproval::class, 'approved_by');
    }

    public function fundReleases(): HasMany
    {
        return $this->hasMany(FundRelease::class, 'released_by');
    }

    public function obligations(): HasMany
    {
        return $this->hasMany(Obligation::class, 'obligated_by');
    }

    public function expenditures(): HasMany
    {
        return $this->hasMany(Expenditure::class, 'created_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'uploaded_by');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
