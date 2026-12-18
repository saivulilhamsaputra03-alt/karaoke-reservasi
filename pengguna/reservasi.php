<?php
session_start();
if(!isset($_SESSION['pengguna'])){ header("location: ../"); exit; }
require_once '../config.php';
require_once '../tampil.php';
$db=new Database();
$uid=(int)$_SESSION['id'];
$pesan="";

// Apakah jadwal bentrok dengan reservasi lain di ruangan yang sama?
function bentrok($db,$ruang,$tgl,$mulai,$selesai,$abaikan=0){
  $r=$db->sql("SELECT id FROM reservasi WHERE ruangan_id=$ruang AND tanggal='$tgl' AND status<>'batal'
    AND id<>$abaikan AND jam_mulai<$selesai AND (jam_mulai+durasi_jam)>$mulai");
  return count($r)>0;
}

if(isset($_POST['cbuat'])){
  $ruang=(int)$_POST['ruangan_id']; $tgl=$_POST['tanggal'];
  $mulai=(int)$_POST['jam_mulai'];  $durasi=(int)$_POST['durasi'];
  $ada=$db->sql("SELECT id FROM ruangan WHERE id=$ruang AND status<>'perawatan'");
  if(!$ada){ $pesan="Ruangan tidak tersedia"; }
  elseif(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$tgl) || $tgl<date('Y-m-d')){ $pesan="Tanggal tidak valid"; }
  elseif($mulai<10 || $mulai>23 || $durasi<1 || $durasi>6 || $mulai+$durasi>24){ $pesan="Jam atau durasi tidak valid"; }
  elseif(bentrok($db,$ruang,$tgl,$mulai,$mulai+$durasi)){ $pesan="Ruangan sudah dipesan pada jam itu"; }
  else{
    $db->insert("reservasi",['user_id'=>$uid,'ruangan_id'=>$ruang,'tanggal'=>$tgl,'jam_mulai'=>$mulai,'durasi_jam'=>$durasi,'status'=>'menunggu']);
    header("location: reservasi.php"); exit;
  }
}
if(isset($_POST['cbatal'])){ // pelanggan hanya bisa membatalkan sebelum bukti dikirim atau jika pembayaran ditolak
  $id=(int)$_POST['id'];
  $r=$db->sql("SELECT r.id, COALESCE(pb.status,'belum_bayar') AS status_bayar
    FROM reservasi r LEFT JOIN pembayaran pb ON pb.reservasi_id=r.id
    WHERE r.id=$id AND r.user_id=$uid AND r.status IN ('menunggu','dikonfirmasi')");
  if($r && !in_array($r[0]['status_bayar'],['menunggu_verifikasi','lunas'],true)){
    $db->save("reservasi",['status'=>'batal'],['id'=>$id]);
    header("location: reservasi.php"); exit;
  } elseif($r){
    $pesan="Reservasi tidak bisa dibatalkan karena pembayaran sedang diverifikasi atau sudah lunas. Hubungi admin jika ada kendala.";
  }
}
if(isset($_POST['ctambah'])){ // tambah 1 jam hanya sebelum bukti pembayaran dikirim
  $id=(int)$_POST['id'];
  $r=$db->sql("SELECT r.*, COALESCE(pb.status,'belum_bayar') AS status_bayar FROM reservasi r LEFT JOIN pembayaran pb ON pb.reservasi_id=r.id WHERE r.id=$id AND r.user_id=$uid AND r.status IN ('menunggu','dikonfirmasi')");
  if($r && !in_array($r[0]['status_bayar'],['menunggu_verifikasi','lunas'],true)){
    $r=$r[0]; $baru=$r['durasi_jam']+1;
    if($r['jam_mulai']+$baru>24 || bentrok($db,$r['ruangan_id'],$r['tanggal'],$r['jam_mulai'],$r['jam_mulai']+$baru,$id)){
      $pesan="Tidak bisa menambah jam, ruangan sudah dipesan setelahnya";
    }else{ $db->save("reservasi",['durasi_jam'=>$baru],['id'=>$id]); header("location: reservasi.php"); exit; }
  }
}
$ruang=$db->sql("SELECT * FROM ruangan WHERE id IN (1,2,3) AND status<>'perawatan' ORDER BY id");
$riwayat=$db->sql("SELECT r.*, g.nama_ruangan, $SQL_TOTAL AS total, COALESCE(pb.status,'belum_bayar') AS status_bayar
  FROM reservasi r JOIN ruangan g ON g.id=r.ruangan_id LEFT JOIN pembayaran pb ON pb.reservasi_id=r.id WHERE r.user_id=$uid ORDER BY r.id DESC");
head("Reservasi Ruangan","pengguna");
if($pesan){ echo '<div class="alert alert-danger">'.h($pesan).'</div>'; }
?>
<div class="card mb-4"><div class="card-body">
  <form method="post" class="row g-2">
    <div class="col-md-3"><select name="ruangan_id" class="form-select" required>
      <?php foreach($ruang as $g){ ?>
        <option value="<?= (int)$g['id'] ?>"><?= h($g['nama_ruangan']) ?> (<?= h($g['tipe']) ?> · <?= (int)$g['kapasitas'] ?> orang · <?= rp($g['harga_per_jam']) ?>/jam)</option>
      <?php } ?></select></div>
    <div class="col-md-3"><input type="date" name="tanggal" min="<?= date('Y-m-d') ?>" class="form-control" required></div>
    <div class="col-md-2"><select name="jam_mulai" class="form-select">
      <?php for($j=10;$j<=23;$j++){ echo "<option value='$j'>$j:00</option>"; } ?></select></div>
    <div class="col-md-2"><select name="durasi" class="form-select">
      <?php for($d=1;$d<=6;$d++){ echo "<option value='$d'>$d jam</option>"; } ?></select></div>
    <div class="col-md-2 d-grid"><button name="cbuat" class="btn btn-primary">Reservasi</button></div>
  </form>
</div></div>

<h5>Riwayat Reservasi</h5>
<div class="table-responsive"><table class="table table-bordered bg-body align-middle">
  <tr><th>Ruangan</th><th>Jadwal</th><th>Status Reservasi</th><th>Pembayaran</th><th>Total</th><th>Aksi</th></tr>
  <?php foreach($riwayat as $r){ $aktif=in_array($r['status'],['menunggu','dikonfirmasi']); $terkunci=in_array($r['status_bayar'],['menunggu_verifikasi','lunas'],true); ?>
  <tr>
    <td><?= h($r['nama_ruangan']) ?></td>
    <td><?= h($r['tanggal']) ?><br><?= (int)$r['jam_mulai'] ?>:00 - <?= (int)$r['jam_mulai']+(int)$r['durasi_jam'] ?>:00</td>
    <td><?= h($r['status']) ?></td>
    <td><?= h(str_replace('_',' ',$r['status_bayar'])) ?></td>
    <td><?= rp($r['total']) ?></td>
    <td>
      <?php if($aktif){ ?>
      <?php if(!in_array($r['status_bayar'],['lunas','menunggu_verifikasi'],true)){ ?><a class="btn btn-sm btn-success mb-1" href="bayar.php?id=<?= (int)$r['id'] ?>">Bayar / Upload Bukti</a><?php } ?>
      <?php if(!$terkunci){ ?>
      <form method="post" class="d-flex gap-1 flex-wrap">
        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
        <button name="ctambah" class="btn btn-sm btn-outline-primary">+1 jam</button>
        <a class="btn btn-sm btn-outline-success" href="pesan.php?id=<?= (int)$r['id'] ?>">Pesan makanan</a>
        <button name="cbatal" formmethod="post" onclick="return confirm('Yakin ingin membatalkan reservasi ini?')" class="btn btn-sm btn-outline-danger">Batalkan</button>
      </form>
      <?php } else { ?><div class="small text-success mb-1">Pesanan dan durasi terkunci setelah bukti pembayaran dikirim.</div><div class="small text-muted">Pembatalan oleh pelanggan tidak tersedia saat pembayaran diverifikasi atau sudah lunas.</div><?php } ?>
      <?php } ?>
    </td>
  </tr>
  <?php } ?>
</table></div>
<a class="btn btn-success" target="_blank" href="https://wa.me/<?= WA_ADMIN ?>?text=<?= urlencode('Halo admin, saya ingin mengajukan pengaduan.') ?>">Pengaduan via WhatsApp</a>
<?php foot(); ?>
