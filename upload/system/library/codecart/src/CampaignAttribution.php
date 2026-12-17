<?php
namespace CodeCart\Core;

/** Bounded campaign metadata. Caller must enforce consent and store isolation. */
final class CampaignAttribution {
    private const KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'utm_id'];
    private const TTL = 2592000;

    public static function capture(array $query, array $previous, bool $consent, int $now): array {
        if (!$consent) {
            return [];
        }
        $first = self::validTouch($previous['first'] ?? [], $now);
        $last = self::validTouch($previous['last'] ?? [], $now);
        $values = self::clean($query);
        if (!empty($values['utm_source'])) {
            $last = ['at' => $now, 'values' => $values];
            if (!$first) {
                $first = $last;
            }
        }
        return $first || $last ? ['first' => $first, 'last' => $last] : [];
    }

    private static function clean(array $query): array {
        $values = [];
        foreach (self::KEYS as $key) {
            if (!isset($query[$key]) || !is_string($query[$key])) {
                continue;
            }
            $value = trim($query[$key]);
            // Strict allowlist avoids URLs, email addresses, control characters and markup.
            if ($value !== '' && strlen($value) <= 160 && preg_match('/^[\p{L}\p{N} _.-]+$/uD', $value)) {
                $values[$key] = $value;
            }
        }
        return $values;
    }

    private static function validTouch($touch, int $now): array {
        if (!is_array($touch) || !is_int($touch['at'] ?? null) || $touch['at'] > $now || $touch['at'] < $now - self::TTL || !is_array($touch['values'] ?? null)) {
            return [];
        }
        $values = self::clean($touch['values']);
        return !empty($values['utm_source']) ? ['at' => $touch['at'], 'values' => $values] : [];
    }
}
