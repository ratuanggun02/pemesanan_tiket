<?php $error = $errors['login'] ?? null; $success = Session::flash('success'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login — Museum Ticket</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-side">
            <div class="brand-icon">🏛️</div>
            <h1>Museum Ticket Booking</h1>
            <p>Kelola data pemesanan tiket kunjungan museum secara digital, rapi, dan mudah dipantau dalam satu dashboard.</p>
            <span class="tag">★ UAS Pemrograman Web</span>
        </div>
        <div class="auth-form">
            <h2>Selamat Datang Kembali</h2>
            <p class="sub">Masuk untuk mengelola data pemesanan tiket museum.</p>

            <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

            <form method="POST" action="index.php?page=login">
                <div class="form-group">
                    <label>Username</label>
                    <input class="form-control" type="text" name="username" placeholder="Masukkan username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                    <?php if (!empty($errors['username'])): ?><div class="field-error"><?= $errors['username'] ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input class="form-control" type="password" name="password" placeholder="Masukkan password">
                    <?php if (!empty($errors['password'])): ?><div class="field-error"><?= $errors['password'] ?></div><?php endif; ?>
                </div>
                <button type="submit" class="btn btn-gold">Masuk</button>
            </form>
            <p class="auth-switch">Belum punya akun? <a href="index.php?page=register">Daftar di sini</a></p>
        </div>
    </div>
</div>
</body>
</html>
