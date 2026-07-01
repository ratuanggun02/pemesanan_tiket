<?php
require_once __DIR__ . '/../config/Database.php';

$db = (new Database())->getConnection();
$hash = password_hash('admin123', PASSWORD_BCRYPT);

$stmt = $db->prepare("UPDATE users SET password = :p WHERE username = 'ratuanggun'");
$stmt->execute([':p' => $hash]);

echo "Password admin berhasil di-reset. Silakan login dengan username 'ratuanggun' dan password 'admin123'.";
