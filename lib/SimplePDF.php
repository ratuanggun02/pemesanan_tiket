<?php
/**
 * Class SimplePDF — versi tabel rapih
 * Menggunakan grid kolom tetap dengan Tm untuk posisi absolut per sel.
 */
class SimplePDF
{
    private array  $rows  = [];
    private string $title = 'Laporan';
    private string $subtitle = '';

    public function setTitle(string $t): void    { $this->title = $t; }
    public function setSubtitle(string $t): void { $this->subtitle = $t; }
    public function addRow(array $row): void     { $this->rows[] = $row; }

    private function esc(string $t): string
    {
        $t = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $t) ?: '';
        return str_replace(['\\','(',')'], ['\\\\','\\(','\\)'], $t);
    }

    /** Gambar teks di posisi absolut (x, y) dari pojok kiri-bawah halaman */
    private function text(float $x, float $y, string $txt, int $size, bool $bold = false): string
    {
        $font = $bold ? '/F2' : '/F1';
        return "{$font} {$size} Tf\n1 0 0 1 {$x} {$y} Tm\n({$this->esc($txt)}) Tj\n";
    }

    /** Gambar garis horizontal */
    private function hline(float $x1, float $y, float $x2, float $w = 0.5): string
    {
        return "{$w} w\n{$x1} {$y} m\n{$x2} {$y} l\nS\n";
    }

    /** Gambar persegi panjang isi (untuk header tabel) */
    private function rect(float $x, float $y, float $w, float $h, string $fillHex): string
    {
        [$r,$g,$b] = sscanf($fillHex, "%02x%02x%02x");
        $rf = round($r/255,3); $gf = round($g/255,3); $bf = round($b/255,3);
        return "{$rf} {$gf} {$bf} rg\n{$x} {$y} {$w} {$h} re\nf\n0 0 0 rg\n";
    }

    public function output(string $filename = 'laporan.pdf'): void
    {
        // ── Dimensi halaman (A4 landscape) ──────────────────────────────
        $pw = 842; $ph = 595;
        $ml = 28; $mt = 28;
        $colW = [70, 100, 115, 140, 82, 72, 46, 72, 72]; // No,ID,Nama,Email,Telp,Museum*,Tgl,Jml,Total,Status
        // Museum dipotong, bagi kolom tersisa
        // Kolom: No | ID/NIM | Nama | Email | No.Telp | Museum | Tgl | Jml | Total | Status
        $cols = ['No','ID/NIM','Nama Pemesan','Email','No. Telp','Museum','Tgl Kunjungan','Jml','Total','Status'];
        $colW = [24, 80, 90, 130, 82, 115, 76, 28, 65, 60];
        $totalW = array_sum($colW); // = 750

        $content = '';
        $y = $ph - $mt;

        // ── Judul ───────────────────────────────────────────────────────
        $content .= $this->text($ml, $y, 'LAPORAN DATA PEMESANAN TIKET MUSEUM', 13, true);
        $y -= 16;
        $content .= $this->text($ml, $y, $this->subtitle, 8);
        $y -= 10;
        $content .= $this->hline($ml, $y, $ml + $totalW, 1.0);
        $y -= 12;

        // ── Header tabel ────────────────────────────────────────────────
        $rowH = 15;
        $content .= $this->rect($ml, $y - $rowH + 4, $totalW, $rowH, '0A1F44');
        $cx = $ml + 2;
        foreach ($cols as $i => $col) {
            $content .= "1 1 1 rg\n"; // teks putih
            $content .= $this->text($cx, $y - 8, $col, 7, true);
            $content .= "0 0 0 rg\n"; // reset hitam
            $cx += $colW[$i];
        }
        $y -= $rowH;

        // ── Baris data ──────────────────────────────────────────────────
        foreach ($this->rows as $idx => $row) {
            // Warna baris selang-seling
            if ($idx % 2 === 0) {
                $content .= $this->rect($ml, $y - $rowH + 4, $totalW, $rowH, 'F4F6FB');
            }
            $cx = $ml + 2;
            foreach ($row as $ci => $cell) {
                $cell = (string)$cell;
                // Potong teks agar muat di kolom
                $maxLen = (int)($colW[$ci] / 5.5);
                if (mb_strlen($cell) > $maxLen) {
                    $cell = mb_substr($cell, 0, $maxLen - 1) . '.';
                }
                $content .= $this->text($cx, $y - 8, $cell, 7);
                $cx += $colW[$ci];
            }
            // Garis bawah baris
            $content .= $this->hline($ml, $y - $rowH + 4, $ml + $totalW, 0.3);
            $y -= $rowH;
        }

        // ── Garis bawah tabel & total ────────────────────────────────
        $content .= $this->hline($ml, $y, $ml + $totalW, 1.0);
        $y -= 14;
        $content .= $this->text($ml, $y, 'Total data: ' . count($this->rows), 9, true);
        $y -= 14;
        $content .= $this->text($ml, $y, 'Dicetak pada: ' . date('d-m-Y H:i'), 8);

        // ── Susun file PDF ────────────────────────────────────────────
        $stream = "BT\n{$content}ET";
        $objects = [];
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objects[2] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
        $objects[3] = "<< /Type /Page /Parent 2 0 R "
                    . "/MediaBox [0 0 {$pw} {$ph}] "
                    . "/Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> "
                    . "/Contents 4 0 R >>";
        $objects[4] = "<< /Length " . strlen($stream) . " >>\nstream\n{$stream}\nendstream";
        $objects[5] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>";
        $objects[6] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>";

        $pdf = "%PDF-1.4\n"; $offsets = [];
        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }
        $xs = strlen($pdf);
        $cnt = count($objects) + 1;
        $pdf .= "xref\n0 {$cnt}\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) { $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]); }
        $pdf .= "trailer\n<< /Size {$cnt} /Root 1 0 R >>\nstartxref\n{$xs}\n%%EOF";

        while (ob_get_level()) { ob_end_clean(); }
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . rawurlencode($filename) . '"');
        header('Content-Length: ' . strlen($pdf));
        header('Cache-Control: private, max-age=0, must-revalidate');
        echo $pdf;
        exit;
    }
}
