<?php

require_once __DIR__ . '/../models/Tangkapan.php';
require_once __DIR__ . '/../helpers/ImageUpload.php';

class TangkapanController
{
    public function index()
    {
        $tangkapanModel = new Tangkapan();

        $tangkapan = $tangkapanModel->getAll();
        require_once __DIR__ . '/../models/Kapal.php';
        $kapal = (new Kapal())->dropdown();

        require '../app/views/tangkapan/index.php';
    }

    public function create()
    {
        require_once __DIR__ . '/../models/Kapal.php';
        $kapalModel = new Kapal();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->ensureAdmin();
            try {
                $_POST['foto_bukti'] = ImageUpload::save('foto_bukti');
                $tangkapanModel = new Tangkapan();
                if (!$tangkapanModel->create($_POST)) {
                    ImageUpload::delete($_POST['foto_bukti']);
                    throw new RuntimeException('Data tangkapan gagal disimpan.');
                }
                $this->redirect('Tangkapan berhasil ditambahkan.');
            } catch (RuntimeException $e) {
                $this->redirect(null, $e->getMessage());
            }
        }
        $kapal = $kapalModel->dropdown();
        require '../app/views/tangkapan/create.php';
    }

    public function edit()
    {
        require_once __DIR__ . '/../models/Kapal.php';
        $kapalModel = new Kapal();
        $tangkapanModel = new Tangkapan();
        $kapal = $kapalModel->dropdown();

        $id = $_GET['id'];
        $tangkapan = $tangkapanModel->getById($id);
        require '../app/views/tangkapan/edit.php';
    }

    public function update()
    {
        $this->ensureAdmin();
        $tangkapanModel = new Tangkapan();
        $lama = $tangkapanModel->getById((int) $_POST['id']);
        if (!$lama) {
            $this->redirect(null, 'Data tangkapan tidak ditemukan.');
        }

        try {
            $fotoBaru = ImageUpload::save('foto_bukti');
            $_POST['foto_bukti'] = $fotoBaru ?: $lama['foto_bukti'];
            if (!$tangkapanModel->update($_POST)) {
                ImageUpload::delete($fotoBaru);
                throw new RuntimeException('Data tangkapan gagal diperbarui.');
            }
            if ($fotoBaru) ImageUpload::delete($lama['foto_bukti']);
            $this->redirect('Data tangkapan berhasil diperbarui.');
        } catch (RuntimeException $e) {
            $this->redirect(null, $e->getMessage());
        }
    }

    public function delete()
    {
        $this->ensureAdmin();
        $id = (int) ($_GET['id'] ?? 0);

        $tangkapanModel = new Tangkapan();
        $tangkapan = $tangkapanModel->getById($id);
        if ($tangkapan && $tangkapanModel->delete($id)) {
            ImageUpload::delete($tangkapan['foto_bukti']);
        }

        $this->redirect('Data tangkapan berhasil dihapus.');
    }

    private function ensureAdmin(): void
    {
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
            header('Location: ?page=login');
            exit;
        }
    }

    private function redirect(?string $success = null, ?string $error = null): void
    {
        $query = ['page' => 'tangkapan'];
        if ($success) $query['success'] = $success;
        if ($error) $query['error'] = $error;
        header('Location: ?' . http_build_query($query));
        exit;
    }
}
