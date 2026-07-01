<?php
require_once __DIR__ . '/../config/Database.php';

class Pemesanan
{
    private PDO $db;
    private string $table = 'pemesanan';

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function getAll(string $keyword = ''): array
    {
        if ($keyword !== '') {
            $stmt = $this->db->prepare(
                "SELECT * FROM {$this->table}
                 WHERE id LIKE :kw OR nama_pemesan LIKE :kw OR email LIKE :kw OR nama_museum LIKE :kw
                 ORDER BY created_at DESC"
            );
            $stmt->execute([':kw' => "%{$keyword}%"]);
        } else {
            $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        }
        return $stmt->fetchAll();
    }

    public function getFiltered(string $status = 'Semua', string $bulan = '', string $tahun = ''): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if ($status !== 'Semua' && $status !== '') {
            $sql .= " AND status_pembayaran = :status";
            $params[':status'] = $status;
        }
        if ($bulan !== '' && $bulan !== 'Semua') {
            $sql .= " AND MONTH(tanggal_kunjungan) = :bulan";
            $params[':bulan'] = (int) $bulan;
        }
        if ($tahun !== '') {
            $sql .= " AND YEAR(tanggal_kunjungan) = :tahun";
            $params[':tahun'] = (int) $tahun;
        }
        $sql .= " ORDER BY tanggal_kunjungan ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(string $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function idExists(string $id): bool
    {
        return $this->find($id) !== null;
    }

    /** CREATE */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table}
             (id, nama_pemesan, email, no_telp, nama_museum, tanggal_kunjungan, jumlah_tiket, harga_satuan, total_harga, status_pembayaran, bukti_pembayaran)
             VALUES (:id, :nama_pemesan, :email, :no_telp, :nama_museum, :tanggal_kunjungan, :jumlah_tiket, :harga_satuan, :total_harga, :status_pembayaran, :bukti_pembayaran)"
        );
        return $stmt->execute([
            ':id'                 => $data['id'],
            ':nama_pemesan'       => $data['nama_pemesan'],
            ':email'              => $data['email'],
            ':no_telp'            => $data['no_telp'],
            ':nama_museum'        => $data['nama_museum'],
            ':tanggal_kunjungan'  => $data['tanggal_kunjungan'],
            ':jumlah_tiket'       => $data['jumlah_tiket'],
            ':harga_satuan'       => $data['harga_satuan'],
            ':total_harga'        => $data['total_harga'],
            ':status_pembayaran'  => $data['status_pembayaran'],
            ':bukti_pembayaran'   => $data['bukti_pembayaran'] ?? null,
        ]);
    }

    public function update(string $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} SET
                    nama_pemesan = :nama_pemesan,
                    email = :email,
                    no_telp = :no_telp,
                    nama_museum = :nama_museum,
                    tanggal_kunjungan = :tanggal_kunjungan,
                    jumlah_tiket = :jumlah_tiket,
                    harga_satuan = :harga_satuan,
                    total_harga = :total_harga,
                    status_pembayaran = :status_pembayaran";
        $params = [
            ':nama_pemesan'      => $data['nama_pemesan'],
            ':email'             => $data['email'],
            ':no_telp'           => $data['no_telp'],
            ':nama_museum'       => $data['nama_museum'],
            ':tanggal_kunjungan' => $data['tanggal_kunjungan'],
            ':jumlah_tiket'      => $data['jumlah_tiket'],
            ':harga_satuan'      => $data['harga_satuan'],
            ':total_harga'       => $data['total_harga'],
            ':status_pembayaran' => $data['status_pembayaran'],
            ':id'                => $id,
        ];
        if (!empty($data['bukti_pembayaran'])) {
            $sql .= ", bukti_pembayaran = :bukti_pembayaran";
            $params[':bukti_pembayaran'] = $data['bukti_pembayaran'];
        }
        $sql .= " WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getStats(): array
    {
        $total   = $this->db->query("SELECT COUNT(*) c FROM {$this->table}")->fetch()['c'];
        $lunas   = $this->db->query("SELECT COUNT(*) c FROM {$this->table} WHERE status_pembayaran='Sudah Bayar'")->fetch()['c'];
        $belum   = $this->db->query("SELECT COUNT(*) c FROM {$this->table} WHERE status_pembayaran='Belum Bayar'")->fetch()['c'];
        $bulanIni = $this->db->query(
            "SELECT COUNT(*) c FROM {$this->table} WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())"
        )->fetch()['c'];

        return [
            'total'     => (int) $total,
            'lunas'     => (int) $lunas,
            'belum'     => (int) $belum,
            'bulan_ini' => (int) $bulanIni,
        ];
    }
}
