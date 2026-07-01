<?php
/**
 * Class SimpleExcel
 * Export data ke CSV (.csv) — format universal tanpa warning di Excel/LibreOffice.
 */
class SimpleExcel
{
    public static function export(string $filename, array $headers, array $rows): void
    {
        // Ganti ekstensi jadi .csv
        $filename = preg_replace('/\.xls$/i', '.csv', $filename);

        while (ob_get_level()) { ob_end_clean(); }
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . rawurlencode($filename) . '"');
        header('Cache-Control: private, max-age=0, must-revalidate');
        echo "\xEF\xBB\xBF"; // BOM UTF-8 agar Excel baca karakter dengan benar

        $output = fopen('php://output', 'w');

        // Baris header kolom
        fputcsv($output, $headers, ';');

        // Baris data
        foreach ($rows as $row) {
            fputcsv($output, array_map('strval', $row), ';');
        }

        fclose($output);
        exit;
    }
}
