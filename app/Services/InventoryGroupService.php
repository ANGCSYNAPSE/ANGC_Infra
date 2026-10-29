<?php

namespace App\Services;

/** A quantity always belongs to one exact size; never distribute it implicitly. */
final class InventoryGroupService
{
    public static function numbers(string $value): array
    {
        $parts = preg_split('/[,\s]+/', trim($value), -1, PREG_SPLIT_NO_EMPTY);
        if (!$parts || count($parts) > 2000) {
            throw new \InvalidArgumentException('Enter 1 to 2,000 plot or house numbers, separated by commas.');
        }
        $numbers = [];
        foreach ($parts as $part) {
            if (!ctype_digit($part) || (float) $part < 1 || (float) $part > 999999999) {
                throw new \InvalidArgumentException('Use whole numbers from 1 to 999999999, separated by commas.');
            }
            $number = (int) $part;
            if (isset($numbers[$number])) {
                throw new \InvalidArgumentException('Number ' . $number . ' is repeated. Enter each number only once.');
            }
            $numbers[$number] = $number;
        }
        return array_values($numbers);
    }

    public static function size(string $value): float
    {
        $value = trim($value);
        if (!is_numeric($value) || !is_finite((float) $value) || (float) $value <= 0
            || round((float) $value, 2) != (float) $value) {
            throw new \InvalidArgumentException('Enter one positive size with up to two decimal places. Add another size group for a different size.');
        }
        return (float) $value;
    }

    /** Validate ranges before saving any inventory, including overlaps within the form. */
    public static function validateRanges(array $runs, array $existingNumbers = []): void
    {
        $keyFor = static fn (string $value): string => preg_replace_callback('/(^|-)0*(\d+)$/', static fn ($m) => $m[1] . (int) $m[2], strtolower(trim($value)));
        $seen = array_fill_keys(array_map($keyFor, $existingNumbers), true);
        foreach ($runs as $run) {
            $numbers = $run['numbers'] ?? range($run['start_no'], $run['start_no'] + $run['count'] - 1);
            foreach ($numbers as $n) {
                $number = str_pad((string) $n, 3, '0', STR_PAD_LEFT);
                $number = ($run['block'] !== '' ? $run['block'] . '-' : '') . $number;
                $key = $keyFor($number);
                if (isset($seen[$key])) {
                    throw new \InvalidArgumentException('Number ' . $number . ' is already saved or used in another row. Use it only once.');
                }
                $seen[$key] = true;
            }
        }
    }
}
