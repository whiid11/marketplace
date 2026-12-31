<?php

namespace App\Support;

class Money
{
    /**
     * Format a numeric amount into Indonesian Rupiah (e.g., "Rp 1.200.000").
     */
    public static function format(float|int|string|null $amount): string
    {
        $numeric = is_numeric($amount) ? (float) $amount : 0.0;

        return 'Rp '.number_format($numeric, 0, ',', '.');
    }

    /**
     * Safely parse a localized or decimal currency string into a numeric value.
     *
     * Handles formats such as:
     * - "1200000" -> 1200000.0
     * - "1200000.00" -> 1200000.0 (does NOT strip decimal point into 120000000!)
     * - "Rp 1.200.000" -> 1200000.0
     * - "Rp 1.200.000,50" -> 1200000.5
     */
    public static function parse(float|int|string|null $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $cleaned = trim(str_ireplace(['Rp', 'IDR', ' '], '', $value));

        if ($cleaned === '') {
            return null;
        }

        // Indonesian format with thousands dots and decimal comma: "1.200.000,50"
        if (preg_match('/^-?\d{1,3}(\.\d{3})+(,\d{1,2})?$/', $cleaned)) {
            $normalized = str_replace('.', '', $cleaned);
            $normalized = str_replace(',', '.', $normalized);

            return (float) $normalized;
        }

        // Standard decimal with dot: "1200000.00" or "1200000.5"
        if (preg_match('/^-?\d+(\.\d{1,2})?$/', $cleaned)) {
            return (float) $cleaned;
        }

        // Comma-only decimal: "1200000,50"
        if (preg_match('/^-?\d+(,\d{1,2})?$/', $cleaned)) {
            return (float) str_replace(',', '.', $cleaned);
        }

        // US thousands format with comma: "1,200,000.00"
        if (preg_match('/^-?\d{1,3}(,\d{3})+(\.\d{1,2})?$/', $cleaned)) {
            return (float) str_replace(',', '', $cleaned);
        }

        return is_numeric($cleaned) ? (float) $cleaned : null;
    }
}
