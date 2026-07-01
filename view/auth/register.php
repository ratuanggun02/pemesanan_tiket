<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Registrasi — Museum Ticket</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-side">
            <div class="brand-icon">🎟️</div>
            <h1>Buat Akun Baru</h1>
            <p>Daftarkan dirimu untuk mulai mengelola data pemesanan tiket museum: tambah, ubah, hapus, cari, dan cetak laporan.</p>
            <span class="tag">★ Ratu Anggun — 251011700044</span>
        </div>
        <div class="auth-form">
            <h2>Registrasi Akun</h2>
            <p class="sub">Lengkapi data di bawah untuk membuat akun.</p>

            <form method="POST" action="index.php?page=register">
                <div class="form-group">
                    <label>NIM</label>
                    <input class="form-control" type="text" name="nim" maxlength="12" placeholder="Contoh: 251011700044" value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>">
                    <?php if (!empty($errors['nim'])): ?><div class="field-error"><?= $errors['nim'] ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input class="form-control" type="text" name="nama_lengkap" placeholder="Nama lengkap mahasiswa" value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>">
                    <?php if (!empty($errors['nama_lengkap'])): ?><div class="field-error"><?= $errors['nama_lengkap'] ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input class="form-control" type="text" name="username" placeholder="Buat username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                    <?php if (!empty($errors['username'])): ?><div class="field-error"><?= $errors['username'] ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input class="form-control" type="password" name="password" placeholder="Minimal 6 karakter">
                    <?php if (!empty($errors['password'])): ?><div class="field-error"><?= $errors['password'] ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input class="form-control" type="password" name="konfirmasi_password" placeholder="Ulangi password">
                    <?php if (!empty($errors['konfirmasi_password'])): ?><div class="field-error"><?= $errors['konfirmasi_password'] ?></div><?php endif; ?>
                </div>
                <button type="submit" class="btn btn-gold">Daftar</button>
            </form>
            <p class="auth-switch">Sudah punya akun? <a href="index.php?page=login">Login di sini</a></p>
        </div>
    </div>
</div>
</body>
</html>
