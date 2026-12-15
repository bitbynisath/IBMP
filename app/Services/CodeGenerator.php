<?php

namespace App\Services;

use App\Models\CodeSequence;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CodeGenerator
{
    public function peek(string $recordType): string
    {
        $sequence = CodeSequence::where('record_type', $recordType)->first();

        if (! $sequence) {
            throw new InvalidArgumentException("Code sequence not found for record type [{$recordType}].");
        }

        return $this->formatCode($sequence->prefix, $sequence->last_number + 1, $sequence->number_length);
    }

    public function next(string $recordType): string
    {
        return DB::transaction(function () use ($recordType): string {
            $sequence = CodeSequence::where('record_type', $recordType)
                ->lockForUpdate()
                ->first();

            if (! $sequence) {
                throw new InvalidArgumentException("Code sequence not found for record type [{$recordType}].");
            }

            $sequence->last_number += 1;
            $sequence->save();

            return $this->formatCode($sequence->prefix, $sequence->last_number, $sequence->number_length);
        });
    }

    public function registerCustom(string $recordType, string $code): void
    {
        DB::transaction(function () use ($recordType, $code): void {
            $sequence = CodeSequence::where('record_type', $recordType)
                ->lockForUpdate()
                ->first();

            if (! $sequence) {
                throw new InvalidArgumentException("Code sequence not found for record type [{$recordType}].");
            }

            $normalizedCode = strtoupper($code);
            $normalizedPrefix = strtoupper($sequence->prefix);

            if (! str_starts_with($normalizedCode, $normalizedPrefix)) {
                return;
            }

            $numericPart = substr($normalizedCode, strlen($normalizedPrefix));

            if ($numericPart !== '' && ctype_digit($numericPart)) {
                $number = (int) $numericPart;

                if ($number > $sequence->last_number) {
                    $sequence->last_number = $number;
                    $sequence->save();
                }
            }
        });
    }

    protected function formatCode(string $prefix, int $number, int $length): string
    {
        return $prefix.str_pad((string) $number, $length, '0', STR_PAD_LEFT);
    }
}
