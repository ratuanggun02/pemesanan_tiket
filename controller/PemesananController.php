<?php
require_once __DIR__ . '/../model/Pemesanan.php';
require_once __DIR__ . '/../lib/Validator.php';
require_once __DIR__ . '/../config/Session.php';

class PemesananController
{
    private Pemesanan $model;

    public function __construct()
    {
        Session::requireLogin();
        $this->model = new Pemesanan();
    }

    public function dashboard(): void
    {
        $stats = $this->model->getStats();
        $data  = $this->model->getAll();
        require __DIR__ . '/../view/dashboard/index.php';
    }

    public function index(): void
    {
        $keyword = trim($_GET['q'] ?? '');
        $data = $this->model->getAll($keyword);
        require __DIR__ . '/../view/pemesanan/list.php';
    }

    public function create(): void
    {
        $item = null;
        require __DIR__ . '/../view/pemesanan/form.php';
    }

    public function edit(): void
    {
        $id = $_GET['id'] ?? '';
        $item = $this->model->find($id);
        if (!$item) {
            Session::flash('error', 'Data tidak ditemukan.');
            header('Location: index.php?page=pemesanan');
            exit;
        }
        require __DIR__ . '/../view/pemesanan/form.php';
    }

    public function store(): void
    {
        [$data, $errors, $isEdit] = $this->validateAndPrepare();

        if (!empty($errors)) {
            $item = $isEdit ? $this->model->find($_POST['id']) : null;
            require __DIR__ . '/../view/pemesanan/form.php';
            return;
        }

        if ($isEdit) {
            $this->model->update($_POST['id'], $data);
            Session::flash('success', 'Data pemesanan berhasil diperbarui.');
        } else {
            if ($this->model->idExists($data['id'])) {
                $errors = ['id' => 'ID / NIM sudah digunakan, gunakan ID lain.'];
                $item = null;
                require __DIR__ . '/../view/pemesanan/form.php';
                return;
            }
            $this->model->create($data);
            Session::flash('success', 'Data pemesanan berhasil ditambahkan.');
        }

        header('Location: index.php?page=pemesanan');
        exit;
    }

    public function delete(): void
    {
        $id = $_GET['id'] ?? '';
        if ($id !== '') {
            $item = $this->model->find($id);
            if ($item && !empty($item['bukti_pembayaran'])) {
                $path = __DIR__ . '/../uploads/' . $item['bukti_pembayaran'];
                if (file_exists($path)) { unlink($path); }
            }
            $this->model->delete($id);
            Session::flash('success', 'Data pemesanan berhasil dihapus.');
        }
        header('Location: index.php?page=pemesanan');
        exit;
    }

    private function validateAndPrepare(): array
    {
        $isEdit = !empty($_POST['id']) && $_POST['mode'] === 'edit';

        $id                = trim($_POST['id'] ?? '');
        $nama_pemesan      = trim($_POST['nama_pemesan'] ?? '');
        $email             = trim($_POST['email'] ?? '');
        $no_telp           = trim($_POST['no_telp'] ?? '');
        $nama_museum       = trim($_POST['nama_museum'] ?? '');
        $tanggal_kunjungan = trim($_POST['tanggal_kunjungan'] ?? '');
        $jumlah_tiket      = trim($_POST['jumlah_tiket'] ?? '');
        $harga_satuan      = trim($_POST['harga_satuan'] ?? '');
        $status_pembayaran = trim($_POST['status_pembayaran'] ?? 'Belum Bayar');

        $v = new Validator();
        if (!$isEdit) {
            $v->required('id', $id, 'ID/NIM')->digits('id', $id, 12, 'ID/NIM');
        }
        $v->required('nama_pemesan', $nama_pemesan, 'Nama Pemesan')
          ->required('email', $email, 'Email')->email('email', $email, 'Email')
          ->required('no_telp', $no_telp, 'No. Telepon')
          ->required('nama_museum', $nama_museum, 'Nama Museum')
          ->required('tanggal_kunjungan', $tanggal_kunjungan, 'Tanggal Kunjungan')
          ->required('jumlah_tiket', $jumlah_tiket, 'Jumlah Tiket')->numeric('jumlah_tiket', $jumlah_tiket, 'Jumlah Tiket')
          ->required('harga_satuan', $harga_satuan, 'Harga Satuan')->numeric('harga_satuan', $harga_satuan, 'Harga Satuan');

        $errors = $v->getErrors();

        $filename = null;
        if (!empty($_FILES['bukti_pembayaran']['name'])) {
            $uploadErrors = Validator::validateUpload($_FILES['bukti_pembayaran']);
            if (!empty($uploadErrors)) {
                $errors['bukti_pembayaran'] = implode(' ', $uploadErrors);
            } else {
                $ext = pathinfo($_FILES['bukti_pembayaran']['name'], PATHINFO_EXTENSION);
                $filename = 'bukti_' . ($id ?: $_POST['id']) . '_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], __DIR__ . '/../uploads/' . $filename);
            }
        }

        $total = (is_numeric($jumlah_tiket) && is_numeric($harga_satuan))
            ? ((int) $jumlah_tiket) * ((int) $harga_satuan)
            : 0;

        $data = [
            'id'                 => $id,
            'nama_pemesan'       => $nama_pemesan,
            'email'              => $email,
            'no_telp'            => $no_telp,
            'nama_museum'        => $nama_museum,
            'tanggal_kunjungan'  => $tanggal_kunjungan,
            'jumlah_tiket'       => $jumlah_tiket,
            'harga_satuan'       => $harga_satuan,
            'total_harga'        => $total,
            'status_pembayaran'  => $status_pembayaran,
            'bukti_pembayaran'   => $filename,
        ];

        return [$data, $errors, $isEdit];
    }
}
