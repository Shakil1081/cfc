<?php

namespace App\Models\Concerns;

/**
 * Phone numbers are always stored as digits only.
 * Mobile numbers become 01XXXXXXXXX (spaces, dashes, "+88"/"88" removed; a missing leading 0 added).
 * Other numbers (hotline, landline) keep their digits only.
 * Models list their phone columns in protected array $phoneFields.
 */
trait CleansPhoneNumbers
{
    public static function cleanPhone($value): ?string
    {
        if ($value === null) {
            return null;
        }
        $d = preg_replace('/\D+/', '', (string) $value);
        if ($d === '') {
            return null;
        }
        if (str_starts_with($d, '880') && strlen($d) === 13) {
            $d = substr($d, 2);
        } elseif (strlen($d) === 10 && $d[0] === '1') {
            $d = '0' . $d;
        }
        return $d;
    }

    public static function bootCleansPhoneNumbers(): void
    {
        static::saving(function ($model) {
            foreach ($model->phoneFields ?? [] as $field) {
                if ($model->isDirty($field)) {
                    $model->attributes[$field] = static::cleanPhone($model->attributes[$field] ?? null);
                }
            }
        });
    }
}
