<?php

namespace App\Support;

/**
 * Formats Indonesian phone numbers for PDF display only.
 * The value stored in the database is never modified.
 */
final class IndonesianPdfPhoneFormatter
{
    public static function format(mixed $phone): string
    {
        $original = trim((string) ($phone ?? ''));

        if ($original === '') {
            return '';
        }

        // Keep placeholders such as "+62 XXX-XXXX-XXXX" unchanged.
        if (preg_match('/[A-Za-z]/', $original)) {
            return $original;
        }

        $digits = preg_replace('/\D+/', '', $original) ?? '';

        if ($digits === '') {
            return $original;
        }

        // Convert 0062... to 62..., then normalize Indonesian local numbers.
        if (str_starts_with($digits, '0062')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62') && str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        // Leave non-Indonesian international numbers unchanged apart from spacing.
        if (!str_starts_with($digits, '62')) {
            return $original;
        }

        $nationalNumber = substr($digits, 2);

        if ($nationalNumber === '') {
            return '+62';
        }

        // Mobile numbers: use the same visual grouping as the SC MoU example.
        if (str_starts_with($nationalNumber, '8') && strlen($nationalNumber) > 3) {
            $groups = [substr($nationalNumber, 0, 3)];
            $remaining = substr($nationalNumber, 3);

            while (strlen($remaining) > 4) {
                $groups[] = substr($remaining, 0, 4);
                $remaining = substr($remaining, 4);
            }

            if ($remaining !== '') {
                $groups[] = $remaining;
            }

            return '+62 ' . implode('-', $groups);
        }

        // Landline or other Indonesian number: add country code without guessing area-code grouping.
        return '+62 ' . $nationalNumber;
    }
}
