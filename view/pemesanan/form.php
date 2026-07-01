<?php
$isEdit = isset($item) && $item !== null;
$pageTitle = ($isEdit ? 'Ubah' : 'Tambah') . ' Pemesanan — Museum Ticket';
require __DIR__ . '/../layout/header.php';
$d = $isEdit ? $item : ($_POST ?? []);
?>

<div class="topbar">
    <div>
        <h1><?= $isEdit ? 'Ubah Data Pemesanan' : 'Tambah Data Pemesanan' ?></h1>
        <div class="date">Lengkapi form berikut dengan data yang valid</div>
    </div>
    <a href="index.php?page=pemesanan" class="btn btn-outline">← Kembali</a>
</div>

<div class="panel">
    <form method="POST" action="index.php?page=pemesanan&action=store" enctype="multipart/form-data">
        <input type="hidden" name="mode" value="<?= $isEdit ? 'edit' : 'create' ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= htmlspecialchars($item['id']) ?>"><?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label>ID / NIM Pemesan <?= $isEdit ? '' : '*' ?></label>
                <?php if ($isEdit): ?>
                    <input class="form-control" type="text" value="<?= htmlspecialchars($item['id']) ?>" disabled>
                <?php else: ?>
                    <input class="form-control" type="text" name="id" maxlength="12" placeholder="Contoh: 251011700044" value="<?= htmlspecialchars($d['id'] ?? '') ?>">
                    <?php if (!empty($errors['id'])): ?><div class="field-error"><?= $errors['id'] ?></div><?php endif; ?>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Nama Pemesan *</label>
                <input class="form-control" type="text" name="nama_pemesan" value="<?= htmlspecialchars($d['nama_pemesan'] ?? '') ?>">
                <?php if (!empty($errors['nama_pemesan'])): ?><div class="field-error"><?= $errors['nama_pemesan'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>Email *</label>
                <input class="form-control" type="email" name="email" value="<?= htmlspecialchars($d['email'] ?? '') ?>">
                <?php if (!empty($errors['email'])): ?><div class="field-error"><?= $errors['email'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>No. Telepon *</label>
                <input class="form-control" type="text" name="no_telp" value="<?= htmlspecialchars($d['no_telp'] ?? '') ?>">
                <?php if (!empty($errors['no_telp'])): ?><div class="field-error"><?= $errors['no_telp'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>Nama Museum *</label>
                <input class="form-control" type="text" name="nama_museum" placeholder="Contoh: Museum Nasional Indonesia" value="<?= htmlspecialchars($d['nama_museum'] ?? '') ?>">
                <?php if (!empty($errors['nama_museum'])): ?><div class="field-error"><?= $errors['nama_museum'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>Tanggal Kunjungan *</label>
                <input class="form-control" type="date" name="tanggal_kunjungan" value="<?= htmlspecialchars($d['tanggal_kunjungan'] ?? '') ?>">
                <?php if (!empty($errors['tanggal_kunjungan'])): ?><div class="field-error"><?= $errors['tanggal_kunjungan'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>Jumlah Tiket *</label>
                <input class="form-control" type="number" min="1" name="jumlah_tiket" value="<?= htmlspecialchars($d['jumlah_tiket'] ?? '1') ?>">
                <?php if (!empty($errors['jumlah_tiket'])): ?><div class="field-error"><?= $errors['jumlah_tiket'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>Harga Satuan (Rp) *</label>
                <input class="form-control" type="number" min="0" name="harga_satuan" value="<?= htmlspecialchars($d['harga_satuan'] ?? '25000') ?>">
                <?php if (!empty($errors['harga_satuan'])): ?><div class="field-error"><?= $errors['harga_satuan'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>Status Pembayaran</label>
                <select class="form-control" name="status_pembayaran">
                    <?php $st = $d['status_pembayaran'] ?? 'Belum Bayar'; ?>
                    <option value="Belum Bayar" <?= $st === 'Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                    <option value="Sudah Bayar" <?= $st === 'Sudah Bayar' ? 'selected' : '' ?>>Sudah Bayar</option>
                </select>
            </div>

            <div class="form-group">
                <label>Bukti Pembayaran (JPG/PNG, max 2MB)</label>
                <input class="form-control" type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png">
                <?php if (!empty($errors['bukti_pembayaran'])): ?><div class="field-error"><?= $errors['bukti_pembayaran'] ?></div><?php endif; ?>
                <?php if ($isEdit && !empty($item['bukti_pembayaran'])): ?>
                    <div style="font-size:12px;color:var(--gray-500);margin-top:6px;">File saat ini: <?= htmlspecialchars($item['bukti_pembayaran']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group full">
                <button type="submit" class="btn btn-navy"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
            </div>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
