<?php $pageTitle = 'Dashboard — Museum Ticket'; require __DIR__ . '/../layout/header.php'; ?>

<div class="topbar">
    <div>
        <h1>Dashboard</h1>
        <div class="date">Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?> · <?= date('d F Y') ?></div>
    </div>
    <a href="index.php?page=pemesanan&action=create" class="btn btn-navy">+ Tambah Pemesanan</a>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="label">Total Pemesanan</div>
        <div class="value"><?= $stats['total'] ?></div>
    </div>
    <div class="stat-card alt">
        <div class="label">Sudah Bayar</div>
        <div class="value"><?= $stats['lunas'] ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Belum Bayar</div>
        <div class="value"><?= $stats['belum'] ?></div>
    </div>
    <div class="stat-card alt">
        <div class="label">Pemesanan Bulan Ini</div>
        <div class="value"><?= $stats['bulan_ini'] ?></div>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>Data Pemesanan Terbaru</h3>
        <a href="index.php?page=pemesanan" class="btn btn-outline btn-sm">Lihat Semua →</a>
    </div>
    <table>
        <thead>
            <tr><th>ID</th><th>Nama Pemesan</th><th>Museum</th><th>Tgl Kunjungan</th><th>Total</th><th>Status</th></tr>
        </thead>
        <tbody>
        <?php foreach (array_slice($data, 0, 5) as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nama_pemesan']) ?></td>
                <td><?= htmlspecialchars($row['nama_museum']) ?></td>
                <td><?= date('d-m-Y', strtotime($row['tanggal_kunjungan'])) ?></td>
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
            <tr><td colspan="6" class="empty-state">Belum ada data pemesanan.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
