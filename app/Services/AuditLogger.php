<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuditLogger
{
    public function record(
        string $action,
        Model $record,
        ?array $previous,
        ?array $new,
        ?string $reason = null
    ): AuditLog {
        return AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'module' => $record->getTable(),
            'record_type' => Str::snake(class_basename($record)),
            'record_id' => $record->getKey(),
            'previous_value' => $previous,
            'new_value' => $new,
            'reason' => $reason !== null ? Str::limit($reason, 750, '') : null,
            'ip_address' => request()?->ip(),
        ]);
    }
}
