<?php
require_once __DIR__ . '/../model/Pemesanan.php';
require_once __DIR__ . '/../lib/SimplePDF.php';
require_once __DIR__ . '/../lib/SimpleExcel.php';
require_once __DIR__ . '/../config/Session.php';

class LaporanController
{
    private Pemesanan $model;

    public function __construct()
    {
        Session::requireLogin();
        $this->model = new Pemesanan();
    }

    private function getFilters(): array
    {
        return [
            'status' => $_GET['status'] ?? 'Semua',
            'bulan'  => $_GET['bulan']  ?? 'Semua',
            'tahun'  => $_GET['tahun']  ?? date('Y'),
        ];
    }

    public function index(): void
    {
        $f    = $this->getFilters();
        $data = $this->model->getFiltered($f['status'], $f['bulan'], $f['tahun']);
        require __DIR__ . '/../view/laporan/index.php';
    }

    public function exportPdf(): void
    {
        $f    = $this->getFilters();
        $data = $this->model->getFiltered($f['status'], $f['bulan'], $f['tahun']);

        $pdf = new SimplePDF();
        $pdf->setTitle('Laporan Data Pemesanan Tiket Museum');
        $pdf->setSubtitle(
            'Status: ' . $f['status'] .
            '  |  Bulan: ' . $f['bulan'] .
            '  |  Tahun: ' . $f['tahun'] .
            '  |  Total: ' . count($data) . ' data'
        );

        $no = 1;
        foreach ($data as $row) {
            $pdf->addRow([
                $no++,
                $row['id'],
                $row['nama_pemesan'],
                $row['email'],
                $row['no_telp'],
                $row['nama_museum'],
                date('d-m-Y', strtotime($row['tanggal_kunjungan'])),
                $row['jumlah_tiket'],
                'Rp' . number_format($row['total_harga'], 0, ',', '.'),
                $row['status_pembayaran'],
            ]);
        }

        $pdf->output('laporan_tiket_museum_' . date('Ymd_His') . '.pdf');
    }

    public function exportExcel(): void
    {
        $f    = $this->getFilters();
        $data = $this->model->getFiltered($f['status'], $f['bulan'], $f['tahun']);

        $headers = ['No', 'ID/NIM', 'Nama Pemesan', 'Email', 'No. Telepon',
                    'Museum', 'Tgl Kunjungan', 'Jumlah Tiket', 'Total Harga', 'Status'];
        $rows = [];
        $no   = 1;
        foreach ($data as $row) {
            $rows[] = [
                $no++,
                // Prefix ' agar Excel tidak mengubah angka panjang ke notasi ilmiah
                "'" . $row['id'],
                $row['nama_pemesan'],
                $row['email'],
                // Prefix ' agar nomor telepon tampil sebagai teks
                "'" . $row['no_telp'],
                $row['nama_museum'],
                date('d-m-Y', strtotime($row['tanggal_kunjungan'])),
                $row['jumlah_tiket'],
                $row['total_harga'],
                $row['status_pembayaran'],
            ];
        }

        SimpleExcel::export('laporan_tiket_museum_' . date('Ymd_His') . '.csv', $headers, $rows);
    }
}
