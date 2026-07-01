<?php
require_once __DIR__ . '/../../config/Session.php';
$currentPage = $_GET['page'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $pageTitle ?? 'Museum Ticket Booking' ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="app-sidebar">
        <div class="sidebar-brand">
            <div class="icon">🏛️</div>
            <div>
                <div class="name">Museum Ticket</div>
                <div class="sub">Booking System</div>
            </div>
        </div>
        <div class="sidebar-user">
            <b><?= htmlspecialchars($_SESSION['nama'] ?? '-') ?></b>
            <span>NIM: <?= htmlspecialchars($_SESSION['nim'] ?? '-') ?></span>
        </div>
        <ul class="nav-menu">
            <li><a href="index.php?page=dashboard" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a></li>
            <li><a href="index.php?page=pemesanan" class="<?= $currentPage === 'pemesanan' ? 'active' : '' ?>">🎫 Data Pemesanan</a></li>
            <li><a href="index.php?page=laporan" class="<?= $currentPage === 'laporan' ? 'active' : '' ?>">📑 Laporan</a></li>
            <li class="divider"></li>
            <li><a href="index.php?page=logout">🚪 Logout</a></li>
        </ul>
    </aside>
    <main class="app-main">
