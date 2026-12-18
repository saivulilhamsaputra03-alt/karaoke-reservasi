<?php
session_start();
if(!isset($_SESSION['admin'])){ header("location: ../"); exit; }
require_once '../config.php';
require_once '../tampil.php';
$db=new Database();

$hariini=$db->sql("SELECT COUNT(*) n FROM reservasi WHERE tanggal=CURDATE() AND status<>'batal'")[0]['n'];
$menunggu=$db->sql("SELECT COUNT(*) n FROM reservasi WHERE status='menunggu'")[0]['n'];
$kosong=$db->sql("SELECT COUNT(*) n FROM ruangan WHERE status='kosong'")[0]['n'];
$pendapatan=$db->sql("SELECT COALESCE(SUM($SQL_TOTAL),0) n FROM reservasi r JOIN ruangan g ON g.id=r.ruangan_id WHERE r.status='selesai'")[0]['n'];
$terbaru=$db->sql("SELECT r.*, g.nama_ruangan, u.nama, $SQL_TOTAL AS total
  FROM reservasi r JOIN ruangan g ON g.id=r.ruangan_id JOIN users u ON u.id=r.user_id ORDER BY r.id DESC LIMIT 5");
head("Dashboard","admin");
?>
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body"><div class="text-secondary small">Reservasi hari ini</div><div class="stat-number"><?= (int)$hariini ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body"><div class="text-secondary small">Menunggu konfirmasi</div><div class="stat-number"><?= (int)$menunggu ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body"><div class="text-secondary small">Ruangan kosong</div><div class="stat-number"><?= (int)$kosong ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body"><div class="text-secondary small">Pendapatan selesai</div><div class="stat-number fs-4"><?= rp($pendapatan) ?></div></div></div></div>
</div>
<div class="card">
  <div class="card-header bg-white"><h2 class="h6 mb-0">Reservasi terbaru</h2></div>
  <div class="card-body p-0"><table class="table table-striped mb-0">
    <tr><th>Penyewa</th><th>Ruangan</th><th>Jadwal</th><th>Status</th><th>Total</th></tr>
    <?php foreach($terbaru as $r){ ?>
    <tr><td><?= h($r['nama']) ?></td><td><?= h($r['nama_ruangan']) ?></td>
        <td><?= h($r['tanggal']) ?> <?= (int)$r['jam_mulai'] ?>:00</td><td><?= h($r['status']) ?></td><td><?= rp($r['total']) ?></td></tr>
    <?php } ?>
  </table></div>
  <div class="card-footer"><a href="reservasi.php">Lihat semua reservasi</a></div>
</div>
<?php foot(); ?>
