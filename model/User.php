<?php
require_once __DIR__ . '/../config/Database.php';

class User
{
    private PDO $db;
    private string $table = 'users';

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function usernameExists(string $username): bool
    {
        return $this->findByUsername($username) !== null;
    }

    public function nimExists(string $nim): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE nim = :nim LIMIT 1");
        $stmt->execute([':nim' => $nim]);
        return (bool) $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (nim, nama_lengkap, username, password, role)
             VALUES (:nim, :nama_lengkap, :username, :password, 'petugas')"
        );
        return $stmt->execute([
            ':nim'          => $data['nim'],
            ':nama_lengkap' => $data['nama_lengkap'],
            ':username'     => $data['username'],
            ':password'     => password_hash($data['password'], PASSWORD_BCRYPT),
        ]);
    }

    public function verify(string $username, string $password): ?array
    {
        $user = $this->findByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }
}
