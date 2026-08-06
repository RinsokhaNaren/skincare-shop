<?php

namespace App\Services;

use App\Models\AuditLog;

class AuditLogger
{
    public static function log(
        string $action,
        string $entityType,
        ?int $entityId = null,
        array $meta = []
    ): void {
        $req = request();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'meta' => $meta,
            'ip' => $req?->ip(),
            'user_agent' => substr((string)$req?->userAgent(), 0, 500),
        ]);
    }
}