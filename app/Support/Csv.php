<?php

namespace App\Support;

class Csv
{
    /**
     * Neutralize CSV/formula injection: if a cell starts with a character a
     * spreadsheet app (Excel, Sheets, LibreOffice) would interpret as the
     * start of a formula (=, +, -, @, tab, CR), prefix it with a single
     * quote so it's opened as plain text instead of evaluated.
     */
    public static function sanitize(mixed $value): mixed
    {
        if (!is_string($value) || $value === '') {
            return $value;
        }

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }

    /**
     * @param array<int, mixed> $row
     * @return array<int, mixed>
     */
    public static function sanitizeRow(array $row): array
    {
        return array_map([self::class, 'sanitize'], $row);
    }
}
