<?php
require_once __DIR__ . '/../models/Parking.php';
require_once __DIR__ . '/../models/Kapal.php';
require_once __DIR__ . '/../helpers/ImageUpload.php';

class ParkingController
{
    public function index() { $parking=(new Parking())->getAll(); $kapal=(new Kapal())->dropdown(); require '../app/views/parking/index.php'; }
    public function create()
    {
        $this->ensureAdmin();
        try { $this->normalizeData($_POST); $_POST['foto_bukti']=ImageUpload::save('foto_bukti'); if (!(new Parking())->create($_POST)) { ImageUpload::delete($_POST['foto_bukti']); throw new RuntimeException('Data parking gagal disimpan.'); } $this->redirect('Data parking berhasil ditambahkan.'); }
        catch (RuntimeException $e) { $this->redirect(null,$e->getMessage()); }
    }
    public function update()
    {
        $this->ensureAdmin(); $model=new Parking(); $old=$model->getById((int)$_POST['id']); if(!$old)$this->redirect(null,'Data parking tidak ditemukan.');
        try { $this->normalizeData($_POST); $new=ImageUpload::save('foto_bukti'); $_POST['foto_bukti']=$new ?: $old['foto_bukti']; if(!$model->update($_POST)){ImageUpload::delete($new);throw new RuntimeException('Data parking gagal diperbarui.');} if($new)ImageUpload::delete($old['foto_bukti']); $this->redirect('Data parking berhasil diperbarui.'); }
        catch(RuntimeException $e){$this->redirect(null,$e->getMessage());}
    }
    public function delete() { $this->ensureAdmin(); $model=new Parking(); $old=$model->getById((int)($_GET['id']??0)); if($old&&$model->delete($old['id']))ImageUpload::delete($old['foto_bukti']); $this->redirect('Data parking berhasil dihapus.'); }
    private function normalizeData(&$data){$data['waktu_masuk']=str_replace('T',' ',$data['waktu_masuk']).(strlen($data['waktu_masuk'])===16?':00':'');if(!empty($data['waktu_keluar'])){$data['waktu_keluar']=str_replace('T',' ',$data['waktu_keluar']).(strlen($data['waktu_keluar'])===16?':00':'');}else{$data['waktu_keluar']=null;}$data['biaya']=$data['biaya']?:0;}
    private function ensureAdmin(){if(!isset($_SESSION['user_id'])||($_SESSION['role']??'')!=='admin'){header('Location: ?page=login');exit;}}
    private function redirect($success=null,$error=null){$q=['page'=>'parking'];if($success)$q['success']=$success;if($error)$q['error']=$error;header('Location: ?'.http_build_query($q));exit;}
}
