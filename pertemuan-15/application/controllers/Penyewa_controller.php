
<?php

require_once APPPATH . 'models/Transaksi_model.php';
require_once APPPATH . 'models/Penyewa_model.php';
require_once APPPATH . 'helpers/auth_helper.php';

class Penyewa_controller extends Controller
{
    private Penyewa_model $model;
    private Transaksi_model $transaksiModel;

    public function __construct()
    {
        $this->model = new Penyewa_model();
        $this->transaksiModel = new Transaksi_model();
    }

    // P8: Menampilkan halaman Manajemen Penyewa untuk Admin
    public function index(): void
    {
        require_admin_login();

        $data = [
            'penyewa' => $this->model->getAll(),
            'mode' => null,
            'penyewa_dipilih' => null,
            'flash' => null,
            'error' => null
        ];

        $this->view('penyewa/penyewa_view', $data);
    }

    // P8: Menampilkan form tambah data penyewa
    public function tambah(): void
    {
        require_admin_login();

        $data = [
            'penyewa' => $this->model->getAll(),
            'mode' => 'tambah',
            'penyewa_dipilih' => null,
            'flash' => null,
            'error' => null
        ];

        $this->view('penyewa/penyewa_view', $data);
    }

    // P8: Menampilkan dan memproses perubahan data penyewa oleh Admin
    public function ubah(string $userPlg): void
    {
        require_admin_login();

        $penyewaDipilih = $this->model->getByUserPlg($userPlg);

        if ($penyewaDipilih === null) {
            http_response_code(404);
            exit('Data penyewa tidak ditemukan.');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nik = trim((string) ($_POST['nik'] ?? ''));
            $nama = trim((string) ($_POST['nm_lngkp'] ?? ''));
            $noHp = trim((string) ($_POST['no_hp'] ?? ''));
            $alamat = trim((string) ($_POST['almt_lngkp'] ?? ''));
            $password = (string) ($_POST['sandi'] ?? '');

            $error = $this->validateProfilInput(
                $nik,
                $nama,
                $noHp,
                $alamat
            );

            if (
                $error === null &&
                $password !== '' &&
                (strlen($password) < 8 || strlen($password) > 72)
            ) {
                $error = 'Password minimal 8 karakter dan maksimal 72 byte.';
            }

            if ($error !== null) {
                $this->view('penyewa/penyewa_view', [
                    'penyewa' => $this->model->getAll(),
                    'mode' => 'ubah',
                    'penyewa_dipilih' => array_merge(
                        $penyewaDipilih,
                        [
                            'nik' => $nik,
                            'nm_lngkp' => $nama,
                            'no_hp' => $noHp,
                            'almt_lngkp' => $alamat
                        ]
                    ),
                    'flash' => null,
                    'error' => $error
                ]);

                return;
            }

            $uploadedFiles = [];

            try {
                $uploadKtp = $this->uploadFotoPenyewa('ft_ktp');

                if (!$uploadKtp['success']) {
                    throw new RuntimeException($uploadKtp['error']);
                }

                if ($uploadKtp['filename'] !== null) {
                    $uploadedFiles[] = $uploadKtp['filename'];
                }

                $uploadSim = $this->uploadFotoPenyewa('ft_sim_a');

                if (!$uploadSim['success']) {
                    throw new RuntimeException($uploadSim['error']);
                }

                if ($uploadSim['filename'] !== null) {
                    $uploadedFiles[] = $uploadSim['filename'];
                }

                $ftKtp = $uploadKtp['filename']
                    ?? ($penyewaDipilih['ft_ktp'] ?? null);

                $ftSimA = $uploadSim['filename']
                    ?? ($penyewaDipilih['ft_sim_a'] ?? null);

                $passwordHash = null;

                if ($password !== '') {
                    $passwordHash = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    if ($passwordHash === false) {
                        throw new RuntimeException(
                            'Password gagal diproses.'
                        );
                    }
                }

                $success = $this->model->updateAdmin(
                    $userPlg,
                    $nik,
                    $nama,
                    $noHp,
                    $alamat,
                    $ftKtp,
                    $ftSimA,
                    $passwordHash
                );

                if (!$success) {
                    throw new RuntimeException(
                        'Data penyewa gagal diperbarui.'
                    );
                }

                $fotoLama = [];

                if (
                    $uploadKtp['filename'] !== null &&
                    !empty($penyewaDipilih['ft_ktp'])
                ) {
                    $fotoLama[] = [
                        'ft_ktp',
                        $penyewaDipilih['ft_ktp']
                    ];
                }

                if (
                    $uploadSim['filename'] !== null &&
                    !empty($penyewaDipilih['ft_sim_a'])
                ) {
                    $fotoLama[] = [
                        'ft_sim_a',
                        $penyewaDipilih['ft_sim_a']
                    ];
                }

                $this->hapusFotoPenyewa($fotoLama);

                $_SESSION['flash_admin_penyewa'] =
                    'Data penyewa berhasil diperbarui.';

                header('Location: ' . site_url('admin/penyewa'));
                exit;

            } catch (Throwable $e) {
                $this->hapusFotoPenyewa($uploadedFiles);

                error_log(
                    'Update data penyewa gagal: ' . $e->getMessage()
                );

                $this->view('penyewa/penyewa_view', [
                    'penyewa' => $this->model->getAll(),
                    'mode' => 'ubah',
                    'penyewa_dipilih' => array_merge(
                        $penyewaDipilih,
                        [
                            'nik' => $nik,
                            'nm_lngkp' => $nama,
                            'no_hp' => $noHp,
                            'almt_lngkp' => $alamat
                        ]
                    ),
                    'flash' => null,
                    'error' => 'Data penyewa gagal diperbarui. Periksa kembali data dan foto yang dimasukkan.'
                ]);

                return;
            }
        }

        $this->view('penyewa/penyewa_view', [
            'penyewa' => $this->model->getAll(),
            'mode' => 'ubah',
            'penyewa_dipilih' => $penyewaDipilih,
            'flash' => null,
            'error' => null
        ]);
    }

    /**
     * P13: Menampilkan riwayat transaksi penyewa.
     */
    public function riwayatTransaksi(): void
    {
        if (empty($_SESSION['penyewa_user_plg'])) {
            $_SESSION['flash_penyewa_nav'] = [
                'type' => 'info',
                'message' => 'Silakan login terlebih dahulu untuk melihat riwayat transaksi.'
            ];

            header('Location: ' . site_url('auth/login-penyewa'));
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Method Not Allowed');
        }

        $userPlg = trim(
            (string) $_SESSION['penyewa_user_plg']
        );

        try {
            $riwayat = $this->transaksiModel
                ->getRiwayatTransaksi($userPlg);

            $jumlahKeranjang = $this->transaksiModel
                ->getJumlahMobilKeranjang($userPlg);

            $this->view('penyewa/riwayat_transaksi', [
                'riwayat' => $riwayat,
                'jumlahKeranjang' => $jumlahKeranjang
            ]);

        } catch (Throwable $e) {
            error_log(
                'Pengambilan riwayat transaksi penyewa gagal: '
                . $e->getMessage()
            );

            http_response_code(500);

            exit(
                'Riwayat transaksi belum dapat ditampilkan. '
                . 'Silakan coba kembali.'
            );
        }
    }

    // P8: Menampilkan dan memproses profil penyewa
    public function profil(): void
    {
        if (empty($_SESSION['penyewa_user_plg'])) {
            $_SESSION['flash_penyewa_nav'] =
                'Silakan login terlebih dahulu untuk mengakses profil.';

            header('Location: ' . site_url('auth/login-penyewa'));
            exit;
        }

        $userPlg = (string) $_SESSION['penyewa_user_plg'];

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            try {
                $profil = $this->model->getProfil($userPlg);

                if ($profil === null) {
                    unset($_SESSION['penyewa_user_plg']);

                    $_SESSION['flash_penyewa_nav'] =
                        'Data akun tidak ditemukan. Silakan login kembali.';

                    header('Location: ' . site_url('auth/login-penyewa'));
                    exit;
                }

                $flash = $_SESSION['flash_profil_penyewa'] ?? null;
                unset($_SESSION['flash_profil_penyewa']);

                $jumlahKeranjang = $this->transaksiModel
                    ->getJumlahMobilKeranjang($userPlg);

                $this->view('penyewa/profil', [
                    'profil' => $profil,
                    'flash' => $flash,
                    'error' => null,
                    'old' => [],
                    'jumlahKeranjang' => $jumlahKeranjang
                ]);

                return;

            } catch (Throwable $e) {
                error_log(
                    'Pengambilan profil penyewa gagal: '
                    . $e->getMessage()
                );

                http_response_code(500);
                exit('Profil belum dapat ditampilkan. Silakan coba kembali.');
            }
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: GET, POST');
            exit('Method Not Allowed');
        }

        $nik = trim((string) ($_POST['nik'] ?? ''));
        $nama = trim((string) ($_POST['nm_lngkp'] ?? ''));
        $noHp = trim((string) ($_POST['no_hp'] ?? ''));
        $alamat = trim((string) ($_POST['almt_lngkp'] ?? ''));

        $passwordSaatIni =
            (string) ($_POST['password_saat_ini'] ?? '');

        $passwordBaru =
            (string) ($_POST['password_baru'] ?? '');

        $konfirmasiPassword =
            (string) ($_POST['konfirmasi_password'] ?? '');

        $old = [
            'nik' => $nik,
            'nm_lngkp' => $nama,
            'no_hp' => $noHp,
            'almt_lngkp' => $alamat
        ];

        $error = $this->validateProfilInput(
            $nik,
            $nama,
            $noHp,
            $alamat
        );

        try {
            $profil = $this->model->getProfil($userPlg);

            if ($profil === null) {
                unset($_SESSION['penyewa_user_plg']);

                $_SESSION['flash_penyewa_nav'] =
                    'Data akun tidak ditemukan. Silakan login kembali.';

                header('Location: ' . site_url('auth/login-penyewa'));
                exit;
            }

            $passwordHashBaru = null;

            $inginGantiPassword =
                $passwordSaatIni !== '' ||
                $passwordBaru !== '' ||
                $konfirmasiPassword !== '';

            if ($inginGantiPassword) {
                if (
                    $passwordSaatIni === '' ||
                    $passwordBaru === '' ||
                    $konfirmasiPassword === ''
                ) {
                    $error = 'Untuk mengganti password, ketiga kolom password wajib diisi.';

                } elseif (strlen($passwordBaru) < 8) {
                    $error = 'Password baru minimal 8 karakter.';

                } elseif (strlen($passwordBaru) > 72) {
                    $error = 'Password baru maksimal 72 byte.';

                } elseif ($passwordBaru !== $konfirmasiPassword) {
                    $error = 'Konfirmasi password baru tidak sama.';

                } elseif (!$this->model->verifikasiPassword(
                    $userPlg,
                    $passwordSaatIni
                )) {
                    $error = 'Password saat ini tidak sesuai.';

                } else {
                    $passwordHashBaru = password_hash(
                        $passwordBaru,
                        PASSWORD_DEFAULT
                    );

                    if ($passwordHashBaru === false) {
                        throw new RuntimeException(
                            'Pembuatan hash password baru gagal.'
                        );
                    }
                }
            }

            $jumlahKeranjang = $this->transaksiModel
                ->getJumlahMobilKeranjang($userPlg);

            if ($error !== null) {
                $this->view('penyewa/profil', [
                    'profil' => $profil,
                    'flash' => null,
                    'error' => $error,
                    'old' => $old,
                    'jumlahKeranjang' => $jumlahKeranjang
                ]);

                return;
            }

            $uploadedFiles = [];

            $uploadKtp = $this->uploadFotoPenyewa('ft_ktp');

            if (!$uploadKtp['success']) {
                $this->renderProfilError(
                    $profil,
                    $old,
                    $uploadKtp['error']
                );

                return;
            }

            if ($uploadKtp['filename'] !== null) {
                $uploadedFiles[] = $uploadKtp['filename'];
            }

            $uploadSim = $this->uploadFotoPenyewa('ft_sim_a');

            if (!$uploadSim['success']) {
                $this->hapusFotoPenyewa($uploadedFiles);

                $this->renderProfilError(
                    $profil,
                    $old,
                    $uploadSim['error']
                );

                return;
            }

            if ($uploadSim['filename'] !== null) {
                $uploadedFiles[] = $uploadSim['filename'];
            }

            $ftKtpBaru = $uploadKtp['filename']
                ?? ($profil['ft_ktp'] ?? null);

            $ftSimBaru = $uploadSim['filename']
                ?? ($profil['ft_sim_a'] ?? null);

            $success = $this->model->updateProfil(
                $userPlg,
                $nik,
                $nama,
                $noHp,
                $alamat,
                $ftKtpBaru,
                $ftSimBaru,
                $passwordHashBaru
            );

            if (!$success) {
                $this->hapusFotoPenyewa($uploadedFiles);

                $this->renderProfilError(
                    $profil,
                    $old,
                    'Profil gagal diperbarui. Periksa kembali data Anda.'
                );

                return;
            }

            $fotoLama = [];

            if (
                $uploadKtp['filename'] !== null &&
                !empty($profil['ft_ktp'])
            ) {
                $fotoLama[] = [
                    'ft_ktp',
                    $profil['ft_ktp']
                ];
            }

            if (
                $uploadSim['filename'] !== null &&
                !empty($profil['ft_sim_a'])
            ) {
                $fotoLama[] = [
                    'ft_sim_a',
                    $profil['ft_sim_a']
                ];
            }

            $this->hapusFotoPenyewa($fotoLama);

            $_SESSION['flash_profil_penyewa'] =
                'Profil berhasil diperbarui.';

            header('Location: ' . site_url('penyewa/profil'));
            exit;

        } catch (Throwable $e) {
            error_log(
                'Update profil penyewa gagal: ' . $e->getMessage()
            );

            if (!empty($uploadedFiles)) {
                $this->hapusFotoPenyewa($uploadedFiles);
            }

            $this->renderProfilError(
                $profil ?? [],
                $old,
                'Profil belum berhasil diperbarui. Silakan coba kembali.'
            );
        }
    }

    // Validasi data profil penyewa
    private function validateProfilInput(
        string $nik,
        string $nama,
        string $noHp,
        string $alamat
    ): ?string {
        if (!preg_match('/\A[0-9]{16}\z/', $nik)) {
            return 'NIK wajib terdiri dari tepat 16 digit angka.';
        }

        if (
            $nama === '' ||
            mb_strlen($nama) > 100 ||
            !preg_match(
                "/\A[\p{L}\p{M}]+(?:[ .'-][\p{L}\p{M}]+)*\z/u",
                $nama
            )
        ) {
            return 'Nama lengkap wajib diisi, maksimal 100 karakter, dan hanya berisi huruf serta pemisah nama yang wajar.';
        }

        if (
            $noHp === '' ||
            strlen($noHp) > 15 ||
            !preg_match('/\A[0-9+(). -]+\z/', $noHp) ||
            !preg_match('/[0-9]/', $noHp)
        ) {
            return 'Nomor HP wajib diisi, maksimal 15 karakter, dan hanya boleh berisi angka serta tanda +, titik, kurung, spasi, atau tanda hubung.';
        }

        if (
            $alamat === '' ||
            mb_strlen($alamat) > 300 ||
            preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $alamat)
        ) {
            return 'Alamat wajib diisi, maksimal 300 karakter, dan tidak boleh mengandung karakter kontrol.';
        }

        return null;
    }

    // Menampilkan error pada halaman profil
    private function renderProfilError(
        array $profil,
        array $old,
        string $error
    ): void {
        $userPlg = trim(
            (string) ($_SESSION['penyewa_user_plg'] ?? '')
        );

        $jumlahKeranjang = $userPlg === ''
            ? 0
            : $this->transaksiModel
                ->getJumlahMobilKeranjang($userPlg);

        $this->view('penyewa/profil', [
            'profil' => $profil,
            'flash' => null,
            'error' => $error,
            'old' => $old,
            'jumlahKeranjang' => $jumlahKeranjang
        ]);
    }

    // Upload foto KTP dan SIM A
    private function uploadFotoPenyewa(string $field): array
    {
        if (!in_array($field, ['ft_ktp', 'ft_sim_a'], true)) {
            return [
                'success' => false,
                'filename' => null,
                'error' => 'Field foto tidak valid.'
            ];
        }

        if (
            !isset($_FILES[$field]) ||
            ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE)
                === UPLOAD_ERR_NO_FILE
        ) {
            return [
                'success' => true,
                'filename' => null,
                'error' => null
            ];
        }

        $file = $_FILES[$field];

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return [
                'success' => false,
                'filename' => null,
                'error' => 'Unggah foto gagal. Periksa ukuran file dan konfigurasi PHP.'
            ];
        }

        if (
            !isset($file['tmp_name'], $file['size']) ||
            !is_uploaded_file($file['tmp_name']) ||
            (int) $file['size'] < 1 ||
            (int) $file['size'] > 5 * 1024 * 1024
        ) {
            return [
                'success' => false,
                'filename' => null,
                'error' => 'Foto harus berukuran lebih dari 0 byte dan maksimal 5 MB.'
            ];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (
            !isset($allowed[$mime]) ||
            @getimagesize($file['tmp_name']) === false
        ) {
            return [
                'success' => false,
                'filename' => null,
                'error' => 'Format foto harus JPEG, PNG, atau WEBP yang valid.'
            ];
        }

        $projectRoot = dirname(APPPATH);

        $uploadDir = $projectRoot
            . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . 'penyewa'
            . DIRECTORY_SEPARATOR;

        if (
            !is_dir($uploadDir) &&
            !mkdir($uploadDir, 0755, true) &&
            !is_dir($uploadDir)
        ) {
            return [
                'success' => false,
                'filename' => null,
                'error' => 'Folder penyimpanan foto penyewa tidak dapat dibuat.'
            ];
        }

        if (!is_writable($uploadDir)) {
            return [
                'success' => false,
                'filename' => null,
                'error' => 'Folder penyimpanan foto penyewa tidak dapat ditulis.'
            ];
        }

        try {
            $filename = $field . '_' . date('YmdHis') . '_'
                . bin2hex(random_bytes(8))
                . '.' . $allowed[$mime];

        } catch (Throwable $e) {
            return [
                'success' => false,
                'filename' => null,
                'error' => 'Nama file foto gagal dibuat.'
            ];
        }

        if (!move_uploaded_file(
            $file['tmp_name'],
            $uploadDir . $filename
        )) {
            return [
                'success' => false,
                'filename' => null,
                'error' => 'Foto gagal dipindahkan ke folder penyimpanan.'
            ];
        }

        return [
            'success' => true,
            'filename' => $filename,
            'error' => null
        ];
    }

    // Menghapus foto penyewa
    private function hapusFotoPenyewa(array $files): void
    {
        $uploadDir = dirname(APPPATH)
            . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . 'penyewa'
            . DIRECTORY_SEPARATOR;

        foreach ($files as $item) {
            if (is_array($item)) {
                [$field, $filename] = $item;

            } else {
                $filename = $item;

                $field = is_string($filename)
                    ? (
                        str_starts_with($filename, 'ft_ktp_')
                            ? 'ft_ktp'
                            : 'ft_sim_a'
                    )
                    : '';
            }

            if (
                !in_array($field, ['ft_ktp', 'ft_sim_a'], true) ||
                !is_string($filename)
            ) {
                continue;
            }

            $pattern = '/^' . preg_quote($field, '/') .
                '_\d{10,14}_[a-f0-9]{12,16}\.(jpg|jpeg|png|webp)$/';

            if (!preg_match($pattern, $filename)) {
                continue;
            }

            $path = $uploadDir . $filename;

            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
