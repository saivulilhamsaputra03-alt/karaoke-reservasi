<?php
session_start();
if(!isset($_SESSION['admin'])){ header("location: ../"); exit; }
require_once '../config.php';
require_once '../tampil.php';
$db=new Database();

if(isset($_POST['csimpan'])){
  if(in_array($_POST['status'],['menunggu','dikonfirmasi','selesai','batal'])){
    $id=(int)$_POST['id']; $boleh=true;
    // Reservasi hanya boleh dikonfirmasi jika pembayaran sudah diverifikasi lunas.
    if($_POST['status']==='dikonfirmasi'){
      $cek=$db->sql("SELECT status FROM pembayaran WHERE reservasi_id=$id LIMIT 1");
      $boleh=($cek && $cek[0]['status']==='lunas');
    }
    if($boleh){ $db->save("reservasi",['status'=>$_POST['status'],'catatan_kerusakan'=>addslashes($_POST['catatan'])],['id'=>$id]); }
  }
  header("location: reservasi.php"); exit;
}
$f=(int)($_GET['ruangan'] ?? 0);
$where=$f ? "WHERE r.ruangan_id=$f" : "";
$data=$db->sql("SELECT r.*, g.nama_ruangan, u.nama, u.no_hp, $SQL_TOTAL AS total
  FROM reservasi r JOIN ruangan g ON g.id=r.ruangan_id JOIN users u ON u.id=r.user_id
  $where ORDER BY r.tanggal DESC, r.jam_mulai DESC");
$ruang=$db->show("ruangan");
head("Data Reservasi dan Penyewa","admin");
?>
<form method="get" class="mb-3 d-flex gap-2" style="max-width:320px">
  <select name="ruangan" class="form-select">
    <option value="0">Semua ruangan</option>
    <?php foreach($ruang as $g){ ?>
      <option value="<?= (int)$g['id'] ?>" <?= $f==$g['id']?'selected':'' ?>><?= h($g['nama_ruangan']) ?></option>
    <?php } ?>
  </select>
  <button class="btn btn-secondary">Filter</button>
</form>
<div class="table-responsive"><table class="table table-bordered bg-body align-middle">
  <tr><th>Ruangan</th><th>Penyewa</th><th>Jadwal</th><th>Total</th><th>Status / Catatan kerusakan</th></tr>
  <?php foreach($data as $r){
    $hp=preg_replace('/\D/','',$r['no_hp']); $hp=preg_replace('/^0/','62',$hp);
    $wa="https://wa.me/$hp?text=".urlencode("Halo ".$r['nama'].", kami dari Karaoke mengenai reservasi ".$r['nama_ruangan']." tanggal ".$r['tanggal'].".");
  ?>
  <tr>
    <td><?= h($r['nama_ruangan']) ?></td>
    <td><?= h($r['nama']) ?><br><small><?= h($r['no_hp']) ?></small><br>
        <a class="btn btn-sm btn-success mt-1" target="_blank" href="<?= h($wa) ?>">Hubungi WhatsApp</a></td>
    <td><?= h($r['tanggal']) ?><br><?= (int)$r['jam_mulai'] ?>:00 - <?= (int)$r['jam_mulai']+(int)$r['durasi_jam'] ?>:00</td>
    <td><?= rp($r['total']) ?></td>
    <td>
      <form method="post">
        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
        <select name="status" class="form-select form-select-sm mb-1">
          <?php foreach(['menunggu','dikonfirmasi','selesai','batal'] as $s){ ?>
            <option <?= $r['status']==$s?'selected':'' ?>><?= $s ?></option>
          <?php } ?>
        </select>
        <textarea name="catatan" rows="2" class="form-control form-control-sm mb-1" placeholder="Catatan kerusakan (jika ada)"><?= h($r['catatan_kerusakan']) ?></textarea>
        <button name="csimpan" class="btn btn-sm btn-primary">Simpan</button>
      </form>
    </td>
  </tr>
  <?php } ?>
</table></div>
<?php foot(); ?>
