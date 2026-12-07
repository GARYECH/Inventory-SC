<?php

namespace App\Support;

/**
 * Normalizes the Student Council office address in generated PDF documents.
 * This is display-only: the address stored in the database is never changed.
 */
final class DocumentAddressFormatter
{
    private const STUDENT_COUNCIL_ADDRESS = 'Citraland CBD Boulevard, RT: 04/RW: 01, Kelurahan Made, Kec. Sambikerep, Kota Surabaya, Jawa Timur - 60219';

    public static function format(mixed $address): string
    {
        $original = trim((string) ($address ?? ''));

        if ($original === '') {
            return '';
        }

        // Compare using normalized whitespace, but preserve all other input as-is.
        $normalized = preg_replace('/\s+/u', ' ', $original) ?? $original;

        if (stripos($normalized, 'universitas ciputra') !== false) {
            return self::STUDENT_COUNCIL_ADDRESS;
        }

        return $original;
    }
}
