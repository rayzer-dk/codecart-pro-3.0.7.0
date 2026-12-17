<?php
namespace CodeCart\Core;

/** Pure preview helpers. No automatic attribute edits or inferred equivalences. */
final class AttributeManager {
    public static function cleanLabel(string $value): string {
        $value = preg_replace('/[\p{Z}\s]+/u', ' ', $value);
        return trim($value ?? '');
    }

    /** Normalize only explicit, unambiguous length values into millimeters. */
    public static function lengthMillimeters(string $value): ?string {
        $value = self::cleanLabel($value);
        if (!preg_match('/^([0-9]{1,9})(?:[.,]([0-9]{1,6}))?\s*(mm|мм|cm|см|m|м)$/iuD', $value, $m)) {
            return null;
        }
        $unit = mb_strtolower($m[3], 'UTF-8');
        $shift = in_array($unit, ['m', 'м'], true) ? 3 : (in_array($unit, ['cm', 'см'], true) ? 1 : 0);
        $fraction = $m[2] ?? '';
        $digits = $m[1] . $fraction . str_repeat('0', max(0, $shift - strlen($fraction)));
        $places = max(0, strlen($fraction) - $shift);
        $whole = $places ? substr($digits, 0, -$places) : $digits;
        $tail = $places ? rtrim(substr($digits, -$places), '0') : '';
        $whole = ltrim($whole, '0');
        return ($whole === '' ? '0' : $whole) . ($tail === '' ? '' : '.' . $tail);
    }
}
