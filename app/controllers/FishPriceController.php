<?php
require_once __DIR__ . '/../models/FishPrice.php';
require_once __DIR__ . '/../helpers/ImageUpload.php';

class FishPriceController
{
    public function index(){ $prices=(new FishPrice())->getAll(); require '../app/views/fish_price/index.php'; }
    public function create(){ $this->ensureAdmin(); try{$_POST['foto']=ImageUpload::save('foto');if(!(new FishPrice())->create($_POST)){ImageUpload::delete($_POST['foto']);throw new RuntimeException('Harga ikan gagal disimpan.');}$this->redirect('Harga ikan berhasil ditambahkan.');}catch(RuntimeException $e){$this->redirect(null,$e->getMessage());} }
    public function update(){ $this->ensureAdmin();$model=new FishPrice();$old=$model->getById((int)$_POST['id']);if(!$old)$this->redirect(null,'Data harga tidak ditemukan.');try{$new=ImageUpload::save('foto');$_POST['foto']=$new?:$old['foto'];if(!$model->update($_POST)){ImageUpload::delete($new);throw new RuntimeException('Harga ikan gagal diperbarui.');}if($new)ImageUpload::delete($old['foto']);$this->redirect('Harga ikan berhasil diperbarui.');}catch(RuntimeException $e){$this->redirect(null,$e->getMessage());} }
    public function delete(){ $this->ensureAdmin();$model=new FishPrice();$old=$model->getById((int)($_GET['id']??0));if($old&&$model->delete($old['id']))ImageUpload::delete($old['foto']);$this->redirect('Harga ikan berhasil dihapus.'); }
    private function ensureAdmin(){if(!isset($_SESSION['user_id'])||($_SESSION['role']??'')!=='admin'){header('Location: ?page=login');exit;}}
    private function redirect($success=null,$error=null){$q=['page'=>'fish-price'];if($success)$q['success']=$success;if($error)$q['error']=$error;header('Location: ?'.http_build_query($q));exit;}
}
