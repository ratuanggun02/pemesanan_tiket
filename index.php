<?php
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/PemesananController.php';
require_once __DIR__ . '/controller/LaporanController.php';

$page   = $_GET['page'] ?? 'login';
$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($page) {

    case 'login':
        $auth = new AuthController();
        ($method === 'POST') ? $auth->login() : $auth->showLogin();
        break;

    case 'register':
        $auth = new AuthController();
        ($method === 'POST') ? $auth->register() : $auth->showRegister();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    case 'dashboard':
        (new PemesananController())->dashboard();
        break;

    case 'pemesanan':
        $ctrl = new PemesananController();
        switch ($action) {
            case 'create': $ctrl->create(); break;
            case 'edit':   $ctrl->edit();   break;
            case 'store':  $ctrl->store();  break;
            case 'delete': $ctrl->delete(); break;
            default:       $ctrl->index();  break;
        }
        break;

    case 'laporan':
        $ctrl = new LaporanController();
        switch ($action) {
            case 'export_pdf':   $ctrl->exportPdf();   break;
            case 'export_excel': $ctrl->exportExcel(); break;
            default:              $ctrl->index();       break;
        }
        break;

    default:
        header('Location: index.php?page=login');
        exit;
}
