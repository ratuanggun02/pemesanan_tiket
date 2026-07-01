<?php $pageTitle = 'Data Pemesanan — Museum Ticket'; require __DIR__ . '/../layout/header.php'; $success = Session::flash('success'); $error = Session::flash('error'); ?>

<div class="topbar">
    <div>
        <h1>Data Pemesanan Tiket</h1>
        <div class="date">Kelola seluruh data pemesanan tiket museum</div>
    </div>
    <a href="index.php?page=pemesanan&action=create" class="btn btn-navy">+ Tambah Data</a>
</div>

<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <h3>Daftar Pemesanan (<?= count($data) ?> data)</h3>
        <form class="search-box" method="GET" action="index.php">
            <input type="hidden" name="page" value="pemesanan">
            <input type="text" name="q" placeholder="Cari ID, nama, email, museum..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
            <button class="btn btn-navy btn-sm" type="submit">Cari</button>
        </form>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID/NIM</th><th>Nama Pemesan</th><th>Museum</th><th>Tgl Kunjungan</th>
                <th>Jml Tiket</th><th>Total</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($data as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nama_pemesan']) ?></td>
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
                <td class="actions">
                    <a class="btn btn-outline btn-sm" href="index.php?page=pemesanan&action=edit&id=<?= urlencode($row['id']) ?>">Ubah</a>
                    <a class="btn btn-danger btn-sm" href="index.php?page=pemesanan&action=delete&id=<?= urlencode($row['id']) ?>"
                       onclick="return confirm('Hapus data pemesanan ini?');">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($data)): ?>
            <tr><td colspan="8" class="empty-state">Tidak ada data yang ditemukan.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
