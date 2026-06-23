<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use App\Models\AuditLog;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    public static function log(string $action, Model $model, ?array $oldValues = null, ?array $newValues = null): void
    {
        $exclude = static::excludedAttributes($model);

        if ($action === 'updated') {
            $changes = Arr::except($model->getChanges(), $exclude);

            if ($changes === []) {
                return;
            }

            $oldValues = Arr::only($model->getOriginal(), array_keys($changes));
            $newValues = $changes;
        }

        if ($action === 'created') {
            $newValues = Arr::except($model->getAttributes(), $exclude);
            $oldValues = null;
        }

        if ($action === 'deleted') {
            $oldValues = Arr::except($oldValues ?? $model->getOriginal(), $exclude);
            $newValues = null;
        }

        $oldValues = static::sanitize($oldValues, $model);
        $newValues = static::sanitize($newValues, $model);

        AuditLog::query()->create([
            'user_id' => Auth::id(),
            'action' => $action,
            'table_name' => $model->getTable(),
            'record_id' => $model->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'created_at' => now(),
        ]);
    }

    public static function logEvent(string $action, string $tableName, ?int $recordId = null, ?array $oldValues = null, ?array $newValues = null): void
    {
        AuditLog::query()->create([
            'user_id' => Auth::id(),
            'action' => $action,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'created_at' => now(),
        ]);
    }

    private static function excludedAttributes(Model $model): array
    {
        $modelExclude = property_exists($model, 'auditExclude')
            ? $model->auditExclude
            : (method_exists($model, 'getAuditExclude') ? $model->getAuditExclude() : []);

        return array_merge(['created_at', 'updated_at', 'remember_token'], $modelExclude);
    }

    private static function sanitize(?array $values, Model $model): ?array
    {
        if ($values === null) {
            return null;
        }

        $hidden = property_exists($model, 'auditHidden')
            ? $model->auditHidden
            : ['password'];

        foreach ($hidden as $field) {
            if (array_key_exists($field, $values)) {
                $values[$field] = '[REDACTED]';
            }
        }

        return $values;
    }
}
