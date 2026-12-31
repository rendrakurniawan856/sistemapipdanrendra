<?php

namespace App\Libraries;

final class ProductModerationPolicy
{
    private const PROHIBITED_ALCOHOL_TERMS = [
        'alkohol',
        'arak',
        'beer',
        'bir',
        'ciu',
        'miras',
        'minuman keras',
        'rum',
        'sake',
        'soju',
        'tuak',
        'vodka',
        'whiskey',
        'whisky',
        'wine',
        'wiski',
    ];

    public static function isProhibited(array $product): bool
    {
        $content = strtolower(implode(' ', [
            (string) ($product['name'] ?? ''),
            (string) ($product['description'] ?? ''),
        ]));
        $normalizedContent = preg_replace('/[^a-z0-9]+/', ' ', $content) ?: '';

        foreach (self::PROHIBITED_ALCOHOL_TERMS as $term) {
            if (preg_match('/(?:^|\s)' . preg_quote($term, '/') . '(?:\s|$)/', $normalizedContent) === 1) {
                return true;
            }
        }

        return false;
    }
}
