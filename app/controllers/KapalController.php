<?php

require_once __DIR__ . '/../models/Kapal.php';
require_once __DIR__ . '/../helpers/ImageUpload.php';

class KapalController
{
    public function index()
    {
        $kapalModel = new Kapal();

        $kapal = $kapalModel->getAll();

        require '../app/views/kapal/index.php';
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->ensureAdmin();
            try {
                $_POST['foto'] = ImageUpload::save('foto');
                $kapalModel = new Kapal();
                if (!$kapalModel->create($_POST)) {
                    ImageUpload::delete($_POST['foto']);
                    throw new RuntimeException('Data kapal gagal disimpan.');
                }
                $this->redirect('Kapal berhasil ditambahkan.');
            } catch (RuntimeException $e) {
                $this->redirect(null, $e->getMessage());
            }
        }
    }

    public function edit()
    {
        $kapalModel = new Kapal();
        $id = $_GET['id'];
        $kapal = $kapalModel->getById($id);

        require '../app/views/kapal/edit.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->ensureAdmin();
            $kapalModel = new Kapal();
            $lama = $kapalModel->getById((int) $_POST['id']);
            if (!$lama) {
                $this->redirect(null, 'Data kapal tidak ditemukan.');
            }

            try {
                $fotoBaru = ImageUpload::save('foto');
                $_POST['foto'] = $fotoBaru ?: $lama['foto'];
                if (!$kapalModel->update($_POST)) {
                    ImageUpload::delete($fotoBaru);
                    throw new RuntimeException('Data kapal gagal diperbarui.');
                }
                if ($fotoBaru) {
                    ImageUpload::delete($lama['foto']);
                }
                $this->redirect('Data kapal berhasil diperbarui.');
            } catch (RuntimeException $e) {
                $this->redirect(null, $e->getMessage());
            }
        }
    }

    public function delete()
    {
        $this->ensureAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        $kapalModel = new Kapal();
        $kapal = $kapalModel->getById($id);
        if ($kapal && $kapalModel->delete($id)) {
            ImageUpload::delete($kapal['foto']);
        }

        $this->redirect('Data kapal berhasil dihapus.');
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
        $query = ['page' => 'kapal'];
        if ($success) $query['success'] = $success;
        if ($error) $query['error'] = $error;
        header('Location: ?' . http_build_query($query));
        exit;
    }
}
