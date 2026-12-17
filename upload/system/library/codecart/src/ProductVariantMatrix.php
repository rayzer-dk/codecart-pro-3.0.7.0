<?php
namespace CodeCart\Core;

/** Validate explicit product families before any database mutation. */
final class ProductVariantMatrix {
    public static function validate(array $axes, array $members): array {
        if (!$axes || count($axes) > 5 || count($members) < 2 || count($members) > 200) {
            throw new \InvalidArgumentException('Invalid variant family size');
        }
        foreach ($axes as $axis) {
            if (!is_int($axis) || $axis < 1) {
                throw new \InvalidArgumentException('Invalid axis ID');
            }
        }
        if (count(array_unique($axes)) !== count($axes)) {
            throw new \InvalidArgumentException('Duplicate axis');
        }
        sort($axes, SORT_NUMERIC);
        $ids = $seen = [];
        foreach ($members as $member) {
            $id = $member['product_id'] ?? null;
            $values = $member['values'] ?? null;
            if (!is_int($id) || $id < 1 || isset($ids[$id]) || !is_array($values) || count($values) !== count($axes)) {
                throw new \InvalidArgumentException('Invalid or duplicate product');
            }
            $tuple = [];
            foreach ($axes as $axis) {
                $value = $values[$axis] ?? null;
                if (!is_string($value) || trim($value) === '' || strlen($value) > 200 || !mb_check_encoding($value, 'UTF-8')) {
                    throw new \InvalidArgumentException('Invalid variant value');
                }
                $tuple[] = mb_strtolower(trim($value), 'UTF-8');
            }
            $key = json_encode($tuple, JSON_THROW_ON_ERROR);
            if (isset($seen[$key])) {
                throw new \InvalidArgumentException('Duplicate variant combination');
            }
            $seen[$key] = $ids[$id] = true;
        }
        return $axes;
    }
}
