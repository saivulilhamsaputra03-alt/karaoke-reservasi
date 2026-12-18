<?php
session_start();
if(!isset($_SESSION['pengguna'])){ header("location: ../"); exit; }
require_once '../config.php';
require_once '../tampil.php';
$db=new Database();
$uid=(int)$_SESSION['id'];
$id=(int)($_GET['id'] ?? $_POST['id'] ?? 0);

$aktif=$db->sql("SELECT r.id, r.tanggal, r.jam_mulai, g.nama_ruangan, COALESCE(pb.status,'belum_bayar') AS status_bayar FROM reservasi r JOIN ruangan g ON g.id=r.ruangan_id LEFT JOIN pembayaran pb ON pb.reservasi_id=r.id
  WHERE r.user_id=$uid AND r.status IN ('menunggu','dikonfirmasi') ORDER BY r.id DESC");
$pilih=null;
foreach($aktif as $a){ if($a['id']==$id){ $pilih=$a; } }

$terkunci=$pilih && in_array($pilih['status_bayar'],['menunggu_verifikasi','lunas'],true);
if($pilih && !$terkunci && isset($_POST['csimpan'])){
  foreach($_POST['qty'] as $mid=>$q){
    $q=(int)$q;
    if($q>0 && $q<=20){ $db->insert("pesanan",['reservasi_id'=>$id,'menu_id'=>(int)$mid,'jumlah'=>$q]); }
  }
  header("location: pesan.php?id=$id"); exit;
}
head("Pesan Makanan","pengguna");
if(!$pilih){
  echo '<p>Pilih reservasi yang aktif:</p>';
  if(!$aktif){ echo '<div class="alert alert-info">Belum ada reservasi aktif. Buat reservasi dulu.</div>'; }
  foreach($aktif as $a){
    echo '<a class="btn btn-outline-primary me-2 mb-2" href="pesan.php?id='.(int)$a['id'].'">'.h($a['nama_ruangan']).' - '.h($a['tanggal']).' '.(int)$a['jam_mulai'].':00</a>';
  }
}else{
  $menu=$db->show("menu");
  $isi=$db->sql("SELECT m.nama_menu,p.jumlah,m.harga FROM pesanan p JOIN menu m ON m.id=p.menu_id WHERE p.reservasi_id=$id");
  echo '<p>Reservasi: <b>'.h($pilih['nama_ruangan']).'</b>, '.h($pilih['tanggal']).' jam '.(int)$pilih['jam_mulai'].':00</p>';
  if($terkunci){ echo '<div class="alert alert-info">Pembayaran sudah dikirim untuk verifikasi atau sudah lunas. Penambahan makanan/minuman dikunci.</div>'; }
?>
<?php if(!$terkunci){ ?><form method="post">
  <input type="hidden" name="id" value="<?= $id ?>">
  <table class="table table-bordered bg-body" style="max-width:520px">
    <tr><th>Menu</th><th>Harga</th><th style="width:110px">Jumlah</th></tr>
    <?php foreach($menu as $m){ ?>
    <tr><td><?= h($m['nama_menu']) ?></td><td><?= rp($m['harga']) ?></td>
        <td><input type="number" min="0" max="20" value="0" name="qty[<?= (int)$m['id'] ?>]" class="form-control form-control-sm"></td></tr>
    <?php } ?>
  </table>
  <button name="csimpan" class="btn btn-primary">Tambah ke pesanan</button>
</form><?php } ?>
<h5 class="mt-4">Pesanan saat ini</h5>
<table class="table table-bordered bg-body" style="max-width:520px">
  <tr><th>Menu</th><th>Jumlah</th><th>Subtotal</th></tr>
  <?php $t=0; foreach($isi as $i){ $s=$i['jumlah']*$i['harga']; $t+=$s; ?>
  <tr><td><?= h($i['nama_menu']) ?></td><td><?= (int)$i['jumlah'] ?></td><td><?= rp($s) ?></td></tr>
  <?php } ?>
  <tr><th colspan="2">Total makanan</th><th><?= rp($t) ?></th></tr>
</table>
<a href="reservasi.php" class="btn btn-secondary">Kembali ke reservasi</a>
<?php }
foot(); ?>
