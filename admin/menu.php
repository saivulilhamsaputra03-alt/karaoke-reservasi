<?php
session_start();
if(!isset($_SESSION['admin'])){ header("location: ../"); exit; }
require_once '../config.php';
require_once '../tampil.php';
$db=new Database();
$pesan="";

if(isset($_POST['ctambah'])){
  $db->insert("menu",['nama_menu'=>trim($_POST['nama']),'harga'=>(int)$_POST['harga']]);
  header("location: menu.php"); exit;
}
if(isset($_POST['cubah'])){
  $db->save("menu",['harga'=>(int)$_POST['harga']],['id'=>(int)$_POST['id']]);
  header("location: menu.php"); exit;
}
if(isset($_POST['chapus'])){
  $id=(int)$_POST['id'];
  $dipakai=$db->sql("SELECT id FROM pesanan WHERE menu_id=$id");
  if($dipakai){ $pesan="Menu sudah pernah dipesan, tidak bisa dihapus"; }
  else{ $db->del("menu",['id'=>$id]); header("location: menu.php"); exit; }
}
$data=$db->show("menu");
head("Menu Makanan","admin");
if($pesan){ echo '<div class="alert alert-danger">'.h($pesan).'</div>'; }
?>
<div class="card mb-3"><div class="card-body">
  <form method="post" class="row g-2">
    <div class="col-md-6"><input name="nama" class="form-control" placeholder="Nama menu" required></div>
    <div class="col-md-4"><input name="harga" type="number" min="0" class="form-control" placeholder="Harga" required></div>
    <div class="col-md-2 d-grid"><button name="ctambah" class="btn btn-primary">Tambah</button></div>
  </form>
</div></div>
<div class="card"><div class="card-body p-0"><table class="table table-striped mb-0 align-middle">
  <tr><th>Menu</th><th style="width:330px">Harga</th></tr>
  <?php foreach($data as $m){ ?>
  <tr><td><?= h($m['nama_menu']) ?></td>
    <td>
      <form method="post" class="d-flex gap-1">
        <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
        <input name="harga" type="number" min="0" value="<?= (int)$m['harga'] ?>" class="form-control form-control-sm">
        <button name="cubah" class="btn btn-sm btn-outline-primary">Ubah</button>
        <button name="chapus" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus menu ini?')">Hapus</button>
      </form>
    </td></tr>
  <?php } ?>
</table></div></div>
<?php foot(); ?>
