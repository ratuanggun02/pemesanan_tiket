<?php
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../lib/Validator.php';
require_once __DIR__ . '/../config/Session.php';

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        if (Session::isLoggedIn()) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        require __DIR__ . '/../view/auth/login.php';
    }

    public function showRegister(): void
    {
        if (Session::isLoggedIn()) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        require __DIR__ . '/../view/auth/register.php';
    }

    public function login(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $v = new Validator();
        $v->required('username', $username, 'Username')
          ->required('password', $password, 'Password');

        if ($v->fails()) {
            $errors = $v->getErrors();
            require __DIR__ . '/../view/auth/login.php';
            return;
        }

        $user = $this->userModel->verify($username, $password);
        if (!$user) {
            $errors = ['login' => 'Username atau password salah.'];
            require __DIR__ . '/../view/auth/login.php';
            return;
        }

        Session::login($user);
        header('Location: index.php?page=dashboard');
        exit;
    }

    public function register(): void
    {
        $nim          = trim($_POST['nim'] ?? '');
        $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
        $username     = trim($_POST['username'] ?? '');
        $password     = $_POST['password'] ?? '';
        $konfirmasi   = $_POST['konfirmasi_password'] ?? '';

        $v = new Validator();
        $v->required('nim', $nim, 'NIM')
          ->digits('nim', $nim, 12, 'NIM')
          ->required('nama_lengkap', $nama_lengkap, 'Nama Lengkap')
          ->required('username', $username, 'Username')
          ->min('username', $username, 4, 'Username')
          ->required('password', $password, 'Password')
          ->min('password', $password, 6, 'Password');

        if ($password !== $konfirmasi) {
            $extraError = 'Konfirmasi password tidak cocok.';
        }

        if ($v->fails() || isset($extraError)) {
            $errors = $v->getErrors();
            if (isset($extraError)) { $errors['konfirmasi_password'] = $extraError; }
            require __DIR__ . '/../view/auth/register.php';
            return;
        }

        if ($this->userModel->usernameExists($username)) {
            $errors = ['username' => 'Username sudah digunakan.'];
            require __DIR__ . '/../view/auth/register.php';
            return;
        }
        if ($this->userModel->nimExists($nim)) {
            $errors = ['nim' => 'NIM sudah terdaftar.'];
            require __DIR__ . '/../view/auth/register.php';
            return;
        }

        $this->userModel->create([
            'nim'          => $nim,
            'nama_lengkap' => $nama_lengkap,
            'username'     => $username,
            'password'     => $password,
        ]);

        Session::flash('success', 'Registrasi berhasil! Silakan login.');
        header('Location: index.php?page=login');
        exit;
    }

    public function logout(): void
    {
        Session::logout();
        header('Location: index.php?page=login');
        exit;
    }
}
