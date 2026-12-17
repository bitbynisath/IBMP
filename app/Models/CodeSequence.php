<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CodeSequence extends Model
{
    use HasFactory;

    protected $fillable = [
        'record_type',
        'prefix',
        'number_length',
        'last_number',
    ];

    public static function nextCode(string $recordType): string
    {
        return DB::transaction(function () use ($recordType) {

            $sequence = self::where('record_type', $recordType)
                ->lockForUpdate()
                ->first();

            if (!$sequence) {
                throw new RuntimeException(
                    "Code sequence not configured: {$recordType}"
                );
            }

            $sequence->last_number =
                (int) $sequence->last_number + 1;

            $sequence->save();

            return $sequence->prefix . '-' .
                str_pad(
                    (string) $sequence->last_number,
                    (int) $sequence->number_length,
                    '0',
                    STR_PAD_LEFT
                );
        });
    }
}
