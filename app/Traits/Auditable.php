<?php

namespace App\Traits;

use App\Services\AuditLogger;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function (self $model): void {
            AuditLogger::log('created', $model);
        });

        static::updated(function (self $model): void {
            AuditLogger::log('updated', $model);
        });

        static::deleted(function (self $model): void {
            AuditLogger::log('deleted', $model);
        });
    }
}
