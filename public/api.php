<?php
// Terapkan CORS untuk mempermudah development
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

session_start();

// Load models & helpers
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Kapal.php';
require_once __DIR__ . '/../app/models/Tangkapan.php';
require_once __DIR__ . '/../app/models/Parking.php';
require_once __DIR__ . '/../app/models/FishPrice.php';
require_once __DIR__ . '/../app/models/Cuaca.php';
require_once __DIR__ . '/../app/models/Monitoring.php';
require_once __DIR__ . '/../app/helpers/ImageUpload.php';

$action = $_GET['action'] ?? '';

// Helper untuk membaca request JSON
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);
if (is_array($input)) {
    $_POST = array_merge($_POST, $input);
}

// Helper Response JSON
function jsonResponse($success, $message, $data = null, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Helper untuk memastikan user login
function ensureLoggedIn() {
    if (!isset($_SESSION['user_id'])) {
        jsonResponse(false, 'Unauthorized. Silakan login terlebih dahulu.', null, 401);
    }
}

// Helper untuk memastikan user adalah admin
function ensureAdmin() {
    ensureLoggedIn();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        jsonResponse(false, 'Forbidden. Halaman ini hanya untuk Administrator.', null, 403);
    }
}

try {
    switch ($action) {
        // --- AUTH ACTION ---
        case 'auth-status':
            if (isset($_SESSION['user_id'])) {
                jsonResponse(true, 'User terautentikasi.', [
                    'loggedIn' => true,
                    'user' => [
                        'id' => $_SESSION['user_id'],
                        'nama' => $_SESSION['nama'],
                        'role' => $_SESSION['role']
                    ]
                ]);
            } else {
                jsonResponse(true, 'User belum login.', [
                    'loggedIn' => false,
                    'user' => null
                ]);
            }
            break;

        case 'login':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                jsonResponse(false, 'Method not allowed.', null, 405);
            }
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                jsonResponse(false, 'Username/Email dan Password wajib diisi.');
            }

            $userModel = new User();
            $user = $userModel->login($username);

            if ($user && $password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];

                jsonResponse(true, 'Login berhasil.', [
                    'id' => $user['id'],
                    'nama' => $user['nama_lengkap'],
                    'role' => $user['role']
                ]);
            }
            jsonResponse(false, 'Username atau password salah.');
            break;

        case 'register':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                jsonResponse(false, 'Method not allowed.', null, 405);
            }
            if (($_POST['password'] ?? '') !== ($_POST['confirm_password'] ?? '')) {
                jsonResponse(false, 'Konfirmasi password tidak cocok.');
            }

            $userModel = new User();
            $data = [
                'nama_lengkap'   => $_POST['nama_lengkap'] ?? '',
                'username'       => $_POST['username'] ?? '',
                'email'          => $_POST['email'] ?? '',
                'password'       => $_POST['password'] ?? '',
                'jenis_kelamin'  => $_POST['jenis_kelamin'] ?? 'L',
                'tanggal_lahir'  => $_POST['tanggal_lahir'] ?? null,
                'no_hp'          => $_POST['no_hp'] ?? ''
            ];

            if (empty($data['nama_lengkap']) || empty($data['username']) || empty($data['email']) || empty($data['password'])) {
                jsonResponse(false, 'Mohon isi semua field wajib.');
            }

            if ($userModel->register($data)) {
                jsonResponse(true, 'Registrasi berhasil. Silakan login.');
            }
            jsonResponse(false, 'Registrasi gagal. Username atau Email mungkin sudah terdaftar.');
            break;

        case 'logout':
            session_destroy();
            jsonResponse(true, 'Logout berhasil.');
            break;

        // --- DASHBOARD ACTION ---
        case 'dashboard':
            ensureLoggedIn();
            $kapalModel = new Kapal();
            $tangkapanModel = new Tangkapan();
            $monitoringModel = new Monitoring();
            $cuacaModel = new Cuaca();

            $totalKapal = $kapalModel->countKapal() ?: 0;
            $kapalAktif = $kapalModel->countAktif() ?: 0;
            $totalTangkapan = $tangkapanModel->countTangkapan() ?: 0;

            // Get latest catch
            $latestCatchQuery = $tangkapanModel->latest(5);
            $latestCatch = [];
            if ($latestCatchQuery) {
                while ($row = $latestCatchQuery->fetch_assoc()) {
                    $latestCatch[] = $row;
                }
            }

            // Get latest monitoring
            $latestMonitoringQuery = $monitoringModel->latest();
            $latestMonitoring = [];
            if ($latestMonitoringQuery) {
                while ($row = $latestMonitoringQuery->fetch_assoc()) {
                    $latestMonitoring[] = $row;
                }
            }

            // Get weather
            $cuaca = $cuacaModel->latest();

            jsonResponse(true, 'Data dashboard berhasil diambil.', [
                'totalKapal' => (int)$totalKapal,
                'kapalAktif' => (int)$kapalAktif,
                'totalTangkapan' => (float)$totalTangkapan,
                'latestCatch' => $latestCatch,
                'latestMonitoring' => $latestMonitoring,
                'cuaca' => $cuaca
            ]);
            break;

        // --- KAPAL ACTION ---
        case 'kapal':
            ensureLoggedIn();
            $kapalModel = new Kapal();
            $res = $kapalModel->getAll();
            $list = [];
            if ($res) {
                while ($row = $res->fetch_assoc()) {
                    $list[] = $row;
                }
            }
            jsonResponse(true, 'Data kapal berhasil diambil.', $list);
            break;

        case 'kapal-detail':
            ensureLoggedIn();
            $id = (int)($_GET['id'] ?? 0);
            $kapalModel = new Kapal();
            $data = $kapalModel->getById($id);
            if ($data) {
                jsonResponse(true, 'Data kapal ditemukan.', $data);
            }
            jsonResponse(false, 'Data kapal tidak ditemukan.', null, 404);
            break;

        case 'kapal-create':
            ensureAdmin();
            try {
                $_POST['foto'] = ImageUpload::save('foto');
                $_POST['status'] = $_POST['status'] ?? 'Bersandar';
                if (empty($_POST['nama_kapal']) || empty($_POST['jenis_kapal']) || empty($_POST['nama_kapten'])) {
                    if ($_POST['foto']) ImageUpload::delete($_POST['foto']);
                    jsonResponse(false, 'Semua field wajib diisi.');
                }
                
                $kapalModel = new Kapal();
                if ($kapalModel->create($_POST)) {
                    jsonResponse(true, 'Kapal berhasil ditambahkan.');
                }
                if ($_POST['foto']) ImageUpload::delete($_POST['foto']);
                jsonResponse(false, 'Gagal menyimpan kapal.');
            } catch (RuntimeException $e) {
                jsonResponse(false, $e->getMessage());
            }
            break;

        case 'kapal-update':
            ensureAdmin();
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) {
                jsonResponse(false, 'ID kapal tidak valid.');
            }
            $kapalModel = new Kapal();
            $lama = $kapalModel->getById($id);
            if (!$lama) {
                jsonResponse(false, 'Data kapal tidak ditemukan.', null, 404);
            }

            try {
                $fotoBaru = ImageUpload::save('foto');
                $_POST['foto'] = $fotoBaru ?: $lama['foto'];
                $_POST['id'] = $id;
                $_POST['nama_kapal'] = $_POST['nama_kapal'] ?? $lama['nama_kapal'];
                $_POST['jenis_kapal'] = $_POST['jenis_kapal'] ?? $lama['jenis_kapal'];
                $_POST['nama_kapten'] = $_POST['nama_kapten'] ?? $lama['nama_kapten'];
                $_POST['status'] = $_POST['status'] ?? $lama['status'];

                if ($kapalModel->update($_POST)) {
                    if ($fotoBaru && $lama['foto']) {
                        ImageUpload::delete($lama['foto']);
                    }
                    jsonResponse(true, 'Kapal berhasil diperbarui.');
                }
                if ($fotoBaru) ImageUpload::delete($fotoBaru);
                jsonResponse(false, 'Gagal memperbarui kapal.');
            } catch (RuntimeException $e) {
                jsonResponse(false, $e->getMessage());
            }
            break;

        case 'kapal-delete':
            ensureAdmin();
            $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
            if (!$id) {
                jsonResponse(false, 'ID kapal tidak valid.');
            }
            $kapalModel = new Kapal();
            $kapal = $kapalModel->getById($id);
            if (!$kapal) {
                jsonResponse(false, 'Kapal tidak ditemukan.', null, 404);
            }

            if ($kapalModel->delete($id)) {
                if ($kapal['foto']) {
                    ImageUpload::delete($kapal['foto']);
                }
                jsonResponse(true, 'Kapal berhasil dihapus.');
            }
            jsonResponse(false, 'Gagal menghapus kapal.');
            break;

        // --- TANGKAPAN ACTION ---
        case 'tangkapan':
            ensureLoggedIn();
            $tangkapanModel = new Tangkapan();
            $res = $tangkapanModel->getAll();
            $list = [];
            if ($res) {
                while ($row = $res->fetch_assoc()) {
                    $list[] = $row;
                }
            }
            jsonResponse(true, 'Data tangkapan berhasil diambil.', $list);
            break;

        case 'tangkapan-detail':
            ensureLoggedIn();
            $id = (int)($_GET['id'] ?? 0);
            $tangkapanModel = new Tangkapan();
            $data = $tangkapanModel->getById($id);
            if ($data) {
                jsonResponse(true, 'Data tangkapan ditemukan.', $data);
            }
            jsonResponse(false, 'Data tangkapan tidak ditemukan.', null, 404);
            break;

        case 'tangkapan-create':
            ensureAdmin();
            try {
                $_POST['foto_bukti'] = ImageUpload::save('foto_bukti');
                if (empty($_POST['kapal_id']) || empty($_POST['jenis_ikan']) || empty($_POST['berat']) || empty($_POST['tanggal_tangkap'])) {
                    if ($_POST['foto_bukti']) ImageUpload::delete($_POST['foto_bukti']);
                    jsonResponse(false, 'Semua field wajib diisi.');
                }
                $tangkapanModel = new Tangkapan();
                if ($tangkapanModel->create($_POST)) {
                    jsonResponse(true, 'Tangkapan berhasil ditambahkan.');
                }
                if ($_POST['foto_bukti']) ImageUpload::delete($_POST['foto_bukti']);
                jsonResponse(false, 'Gagal menyimpan tangkapan.');
            } catch (RuntimeException $e) {
                jsonResponse(false, $e->getMessage());
            }
            break;

        case 'tangkapan-update':
            ensureAdmin();
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) {
                jsonResponse(false, 'ID tangkapan tidak valid.');
            }
            $tangkapanModel = new Tangkapan();
            $lama = $tangkapanModel->getById($id);
            if (!$lama) {
                jsonResponse(false, 'Data tangkapan tidak ditemukan.', null, 404);
            }

            try {
                $fotoBaru = ImageUpload::save('foto_bukti');
                $_POST['foto_bukti'] = $fotoBaru ?: $lama['foto_bukti'];
                $_POST['id'] = $id;
                $_POST['kapal_id'] = $_POST['kapal_id'] ?? $lama['kapal_id'];
                $_POST['jenis_ikan'] = $_POST['jenis_ikan'] ?? $lama['jenis_ikan'];
                $_POST['berat'] = $_POST['berat'] ?? $lama['berat'];
                $_POST['tanggal_tangkap'] = $_POST['tanggal_tangkap'] ?? $lama['tanggal_tangkap'];
                $_POST['lokasi_tangkap'] = $_POST['lokasi_tangkap'] ?? $lama['lokasi_tangkap'];

                if ($tangkapanModel->update($_POST)) {
                    if ($fotoBaru && $lama['foto_bukti']) {
                        ImageUpload::delete($lama['foto_bukti']);
                    }
                    jsonResponse(true, 'Tangkapan berhasil diperbarui.');
                }
                if ($fotoBaru) ImageUpload::delete($fotoBaru);
                jsonResponse(false, 'Gagal memperbarui tangkapan.');
            } catch (RuntimeException $e) {
                jsonResponse(false, $e->getMessage());
            }
            break;

        case 'tangkapan-delete':
            ensureAdmin();
            $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
            if (!$id) {
                jsonResponse(false, 'ID tangkapan tidak valid.');
            }
            $tangkapanModel = new Tangkapan();
            $tangkapan = $tangkapanModel->getById($id);
            if (!$tangkapan) {
                jsonResponse(false, 'Tangkapan tidak ditemukan.', null, 404);
            }

            if ($tangkapanModel->delete($id)) {
                if ($tangkapan['foto_bukti']) {
                    ImageUpload::delete($tangkapan['foto_bukti']);
                }
                jsonResponse(true, 'Tangkapan berhasil dihapus.');
            }
            jsonResponse(false, 'Gagal menghapus tangkapan.');
            break;

        // --- PARKING ACTION ---
        case 'parking':
            ensureLoggedIn();
            $parkingModel = new Parking();
            $res = $parkingModel->getAll();
            $list = [];
            if ($res) {
                while ($row = $res->fetch_assoc()) {
                    $list[] = $row;
                }
            }
            jsonResponse(true, 'Data parkir berhasil diambil.', $list);
            break;

        case 'parking-detail':
            ensureLoggedIn();
            $id = (int)($_GET['id'] ?? 0);
            $parkingModel = new Parking();
            $data = $parkingModel->getById($id);
            if ($data) {
                jsonResponse(true, 'Data parkir ditemukan.', $data);
            }
            jsonResponse(false, 'Data parkir tidak ditemukan.', null, 404);
            break;

        case 'parking-create':
            ensureAdmin();
            try {
                $_POST['foto_bukti'] = ImageUpload::save('foto_bukti');
                if (empty($_POST['kapal_id']) || empty($_POST['lokasi_parkir']) || empty($_POST['waktu_masuk'])) {
                    if ($_POST['foto_bukti']) ImageUpload::delete($_POST['foto_bukti']);
                    jsonResponse(false, 'Semua field wajib diisi.');
                }
                $_POST['waktu_keluar'] = !empty($_POST['waktu_keluar']) ? $_POST['waktu_keluar'] : null;
                $_POST['status'] = $_POST['status'] ?? 'Parkir';
                $_POST['biaya'] = $_POST['biaya'] ?? 0;

                $parkingModel = new Parking();
                if ($parkingModel->create($_POST)) {
                    jsonResponse(true, 'Data parkir berhasil ditambahkan.');
                }
                if ($_POST['foto_bukti']) ImageUpload::delete($_POST['foto_bukti']);
                jsonResponse(false, 'Gagal menyimpan data parkir.');
            } catch (RuntimeException $e) {
                jsonResponse(false, $e->getMessage());
            }
            break;

        case 'parking-update':
            ensureAdmin();
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) {
                jsonResponse(false, 'ID parkir tidak valid.');
            }
            $parkingModel = new Parking();
            $lama = $parkingModel->getById($id);
            if (!$lama) {
                jsonResponse(false, 'Data parkir tidak ditemukan.', null, 404);
            }

            try {
                $fotoBaru = ImageUpload::save('foto_bukti');
                $_POST['foto_bukti'] = $fotoBaru ?: $lama['foto_bukti'];
                $_POST['id'] = $id;
                $_POST['kapal_id'] = $_POST['kapal_id'] ?? $lama['kapal_id'];
                $_POST['lokasi_parkir'] = $_POST['lokasi_parkir'] ?? $lama['lokasi_parkir'];
                $_POST['waktu_masuk'] = $_POST['waktu_masuk'] ?? $lama['waktu_masuk'];
                $_POST['waktu_keluar'] = !empty($_POST['waktu_keluar']) ? $_POST['waktu_keluar'] : null;
                $_POST['status'] = $_POST['status'] ?? $lama['status'];
                $_POST['biaya'] = $_POST['biaya'] ?? $lama['biaya'];

                if ($parkingModel->update($_POST)) {
                    if ($fotoBaru && $lama['foto_bukti']) {
                        ImageUpload::delete($lama['foto_bukti']);
                    }
                    jsonResponse(true, 'Data parkir berhasil diperbarui.');
                }
                if ($fotoBaru) ImageUpload::delete($fotoBaru);
                jsonResponse(false, 'Gagal memperbarui data parkir.');
            } catch (RuntimeException $e) {
                jsonResponse(false, $e->getMessage());
            }
            break;

        case 'parking-delete':
            ensureAdmin();
            $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
            if (!$id) {
                jsonResponse(false, 'ID parkir tidak valid.');
            }
            $parkingModel = new Parking();
            $parking = $parkingModel->getById($id);
            if (!$parking) {
                jsonResponse(false, 'Data parkir tidak ditemukan.', null, 404);
            }

            if ($parkingModel->delete($id)) {
                if ($parking['foto_bukti']) {
                    ImageUpload::delete($parking['foto_bukti']);
                }
                jsonResponse(true, 'Data parkir berhasil dihapus.');
            }
            jsonResponse(false, 'Gagal menghapus data parkir.');
            break;

        // --- FISH PRICE ACTION ---
        case 'fish-price':
            ensureLoggedIn();
            $fishModel = new FishPrice();
            $res = $fishModel->getAll();
            $list = [];
            if ($res) {
                while ($row = $res->fetch_assoc()) {
                    $list[] = $row;
                }
            }
            jsonResponse(true, 'Data harga ikan berhasil diambil.', $list);
            break;

        case 'fish-price-detail':
            ensureLoggedIn();
            $id = (int)($_GET['id'] ?? 0);
            $fishModel = new FishPrice();
            $data = $fishModel->getById($id);
            if ($data) {
                jsonResponse(true, 'Data harga ikan ditemukan.', $data);
            }
            jsonResponse(false, 'Data harga ikan tidak ditemukan.', null, 404);
            break;

        case 'fish-price-create':
            ensureAdmin();
            try {
                $_POST['foto'] = ImageUpload::save('foto');
                if (empty($_POST['jenis_ikan']) || empty($_POST['harga_per_kg']) || empty($_POST['lokasi_pasar']) || empty($_POST['tanggal_update'])) {
                    if ($_POST['foto']) ImageUpload::delete($_POST['foto']);
                    jsonResponse(false, 'Semua field wajib diisi.');
                }
                $fishModel = new FishPrice();
                if ($fishModel->create($_POST)) {
                    jsonResponse(true, 'Harga ikan berhasil ditambahkan.');
                }
                if ($_POST['foto']) ImageUpload::delete($_POST['foto']);
                jsonResponse(false, 'Gagal menyimpan harga ikan.');
            } catch (RuntimeException $e) {
                jsonResponse(false, $e->getMessage());
            }
            break;

        case 'fish-price-update':
            ensureAdmin();
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) {
                jsonResponse(false, 'ID harga ikan tidak valid.');
            }
            $fishModel = new FishPrice();
            $lama = $fishModel->getById($id);
            if (!$lama) {
                jsonResponse(false, 'Data harga ikan tidak ditemukan.', null, 404);
            }

            try {
                $fotoBaru = ImageUpload::save('foto');
                $_POST['foto'] = $fotoBaru ?: $lama['foto'];
                $_POST['id'] = $id;
                $_POST['jenis_ikan'] = $_POST['jenis_ikan'] ?? $lama['jenis_ikan'];
                $_POST['harga_per_kg'] = $_POST['harga_per_kg'] ?? $lama['harga_per_kg'];
                $_POST['lokasi_pasar'] = $_POST['lokasi_pasar'] ?? $lama['lokasi_pasar'];
                $_POST['tanggal_update'] = $_POST['tanggal_update'] ?? $lama['tanggal_update'];

                if ($fishModel->update($_POST)) {
                    if ($fotoBaru && $lama['foto']) {
                        ImageUpload::delete($lama['foto']);
                    }
                    jsonResponse(true, 'Harga ikan berhasil diperbarui.');
                }
                if ($fotoBaru) ImageUpload::delete($fotoBaru);
                jsonResponse(false, 'Gagal memperbarui harga ikan.');
            } catch (RuntimeException $e) {
                jsonResponse(false, $e->getMessage());
            }
            break;

        case 'fish-price-delete':
            ensureAdmin();
            $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
            if (!$id) {
                jsonResponse(false, 'ID harga ikan tidak valid.');
            }
            $fishModel = new FishPrice();
            $fish = $fishModel->getById($id);
            if (!$fish) {
                jsonResponse(false, 'Harga ikan tidak ditemukan.', null, 404);
            }

            if ($fishModel->delete($id)) {
                if ($fish['foto']) {
                    ImageUpload::delete($fish['foto']);
                }
                jsonResponse(true, 'Harga ikan berhasil dihapus.');
            }
            jsonResponse(false, 'Gagal menghapus harga ikan.');
            break;

        default:
            jsonResponse(false, 'Action not found: ' . $action, null, 404);
    }
} catch (Exception $e) {
    jsonResponse(false, 'Terjadi kesalahan server: ' . $e->getMessage(), null, 500);
}
