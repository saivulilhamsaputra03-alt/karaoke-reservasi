<?php
session_start();
if(!isset($_SESSION['admin'])){ header("location: ../"); exit; }
require_once '../config.php';
require_once '../tampil.php';
$db=new Database();

if(isset($_POST['cstatus'])){
  if(in_array($_POST['status'],['kosong','terpakai','perawatan'])){
    $db->save("ruangan",['status'=>$_POST['status']],['id'=>(int)$_POST['id']]);
  }
  header("location: ruangan.php"); exit;
}
$data=$db->sql("SELECT * FROM ruangan WHERE id IN (1,2,3) ORDER BY id");
head("Kelola Ruangan","admin");
?>
<div class="alert alert-info">Daftar 3 ruangan aktif. Tipe, kapasitas, dan harga per jam mengikuti pengaturan masing-masing ruangan.</div>
<table class="table table-bordered bg-body">
  <tr><th>No</th><th>Nama</th><th>Tipe</th><th>Kapasitas</th><th>Harga/Jam</th><th>Status</th></tr>
  <?php $no=1; foreach($data as $r){ ?>
  <tr>
    <td><?= $no++ ?></td><td><?= h($r['nama_ruangan']) ?></td><td><?= h($r['tipe']) ?></td>
    <td><?= (int)$r['kapasitas'] ?> orang</td><td><?= rp($r['harga_per_jam']) ?></td>
    <td>
      <form method="post" class="d-flex gap-1">
        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
        <select name="status" class="form-select form-select-sm">
          <?php foreach(['kosong','terpakai','perawatan'] as $s){ ?>
            <option <?= $r['status']==$s?'selected':'' ?>><?= $s ?></option>
          <?php } ?>
        </select>
        <button name="cstatus" class="btn btn-sm btn-outline-primary">Ubah</button>
      </form>
    </td>
  </tr>
  <?php } ?>
</table>
<?php foot(); ?>
