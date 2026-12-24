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
            'previous_value' => $this->encodeValue($previous),
            'new_value' => $this->encodeValue($new),
            'reason' => $reason !== null ? Str::limit($reason, 750, '') : null,
            'ip_address' => request()?->ip(),
        ]);
    }

    protected function encodeValue(?array $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($json === false || strlen($json) <= 255) {
            return $json === false ? null : $json;
        }

        // Fit within the 255-character column while keeping valid JSON.
        $trimmed = $value;
        foreach ($trimmed as $key => $item) {
            if (is_string($item) && strlen($item) > 40) {
                $trimmed[$key] = substr($item, 0, 37).'...';
            }
        }

        $json = json_encode($trimmed, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json !== false && strlen($json) <= 255) {
            return $json;
        }

        while (count($trimmed) > 1) {
            array_pop($trimmed);
            $json = json_encode($trimmed, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($json !== false && strlen($json) <= 255) {
                return $json;
            }
        }

        return substr((string) $json, 0, 255);
    }
}
