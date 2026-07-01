<?php $pageTitle = 'Laporan — Museum Ticket'; require __DIR__ . '/../layout/header.php';
$status = $_GET['status'] ?? 'Semua';
$bulan  = $_GET['bulan'] ?? 'Semua';
$tahun  = $_GET['tahun'] ?? date('Y');
$bulanNama = ['Semua'=>'Semua Bulan',1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
$grandTotal = array_sum(array_column($data, 'total_harga'));
?>

<div class="topbar">
    <div>
        <h1>Laporan Data Pemesanan</h1>
        <div class="date">Filter dan cetak laporan pemesanan tiket museum</div>
    </div>
    <div class="export-actions">
        <a class="btn btn-navy" href="index.php?page=laporan&action=export_pdf&status=<?= urlencode($status) ?>&bulan=<?= urlencode($bulan) ?>&tahun=<?= urlencode($tahun) ?>">📄 Export PDF</a>
        <a class="btn btn-gold" href="index.php?page=laporan&action=export_excel&status=<?= urlencode($status) ?>&bulan=<?= urlencode($bulan) ?>&tahun=<?= urlencode($tahun) ?>">📊 Export Excel</a>
    </div>
</div>

<div class="panel">
    <form class="filter-bar" method="GET" action="index.php">
        <input type="hidden" name="page" value="laporan">
        <div class="form-group">
            <label>Status Pembayaran</label>
            <select class="form-control" name="status">
                <option value="Semua" <?= $status==='Semua'?'selected':'' ?>>Semua Status</option>
                <option value="Sudah Bayar" <?= $status==='Sudah Bayar'?'selected':'' ?>>Sudah Bayar</option>
                <option value="Belum Bayar" <?= $status==='Belum Bayar'?'selected':'' ?>>Belum Bayar</option>
            </select>
        </div>
        <div class="form-group">
            <label>Bulan Kunjungan</label>
            <select class="form-control" name="bulan">
                <?php foreach ($bulanNama as $k => $v): ?>
                    <option value="<?= $k ?>" <?= ((string)$bulan === (string)$k) ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Tahun</label>
            <select class="form-control" name="tahun">
                <?php for ($y = date('Y') + 1; $y >= 2023; $y--): ?>
                    <option value="<?= $y ?>" <?= ((string)$tahun === (string)$y) ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <button class="btn btn-navy" type="submit">🔍 Terapkan Filter</button>
    </form>

    <div class="panel-head">
        <h3>Data Pemesanan (<?= count($data) ?> records)</h3>
        <div style="font-weight:700;color:var(--navy-900);">Total: Rp<?= number_format($grandTotal, 0, ',', '.') ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th><th>ID/NIM</th><th>Nama Pemesan</th><th>Email</th><th>Museum</th>
                <th>Tgl Kunjungan</th><th>Jml Tiket</th><th>Total</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach ($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nama_pemesan']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['nama_museum']) ?></td>
                <td><?= date('d-m-Y', strtotime($row['tanggal_kunjungan'])) ?></td>
                <td><?= $row['jumlah_tiket'] ?></td>
                <td>Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                <td>
                    <?php if ($row['status_pembayaran'] === 'Sudah Bayar'): ?>
                        <span class="badge badge-success">Sudah Bayar</span>
                    <?php else: ?>
                        <span class="badge badge-warning">Belum Bayar</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($data)): ?>
            <tr><td colspan="9" class="empty-state">Tidak ada data sesuai filter.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
