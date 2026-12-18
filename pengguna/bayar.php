<?php
session_start();
if(!isset($_SESSION['pengguna'])){ header('location: ../'); exit; }
require_once '../config.php'; require_once '../tampil.php';
$db=new Database(); $uid=(int)$_SESSION['id']; $id=(int)($_GET['id'] ?? $_POST['id'] ?? 0); $pesan='';
$rows=$db->sql("SELECT r.*, g.nama_ruangan, g.harga_per_jam, $SQL_TOTAL AS total,
  COALESCE(pb.status,'belum_bayar') AS status_bayar, pb.bukti, pb.catatan_admin
  FROM reservasi r JOIN ruangan g ON g.id=r.ruangan_id LEFT JOIN pembayaran pb ON pb.reservasi_id=r.id
  WHERE r.id=$id AND r.user_id=$uid LIMIT 1");
$r=$rows[0] ?? null;
if($r && $r['status']==='batal'){ $pesan='Reservasi ini sudah dibatalkan.'; }
elseif($r && $r['status_bayar']==='lunas'){ $pesan='Pembayaran sudah lunas dan dikonfirmasi admin.'; }
elseif($r && isset($_POST['ckirim'])){
  if(!isset($_FILES['bukti']) || $_FILES['bukti']['error']!==UPLOAD_ERR_OK){ $pesan='Pilih bukti transfer terlebih dahulu.'; }
  elseif($_FILES['bukti']['size']>3*1024*1024){ $pesan='Ukuran file maksimal 3 MB.'; }
  else{
    $finfo=new finfo(FILEINFO_MIME_TYPE); $mime=$finfo->file($_FILES['bukti']['tmp_name']);
    $exts=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if(!isset($exts[$mime])){ $pesan='Bukti harus berupa gambar JPG, PNG, atau WEBP.'; }
    else{
      $dir=__DIR__.'/../uploads/bukti_pembayaran';
      if(!is_dir($dir)){ mkdir($dir,0755,true); }
      $nama='bukti_'.$id.'_'.bin2hex(random_bytes(12)).'.'.$exts[$mime];
      if(move_uploaded_file($_FILES['bukti']['tmp_name'],$dir.'/'.$nama)){
        $lama=$db->sql("SELECT bukti FROM pembayaran WHERE reservasi_id=$id LIMIT 1");
        if($lama && !empty($lama[0]['bukti']) && is_file($dir.'/'.$lama[0]['bukti'])){ @unlink($dir.'/'.$lama[0]['bukti']); }
        $ada=$db->sql("SELECT id FROM pembayaran WHERE reservasi_id=$id LIMIT 1");
        if($ada){ $db->save('pembayaran',['nominal'=>(int)$r['total'],'status'=>'menunggu_verifikasi','bukti'=>$nama,'catatan_admin'=>'','waktu_kirim'=>date('Y-m-d H:i:s')],['reservasi_id'=>$id]); }
        else{ $db->insert('pembayaran',['reservasi_id'=>$id,'nominal'=>(int)$r['total'],'status'=>'menunggu_verifikasi','bukti'=>$nama,'waktu_kirim'=>date('Y-m-d H:i:s')]); }
        header('location: bayar.php?id='.$id); exit;
      } else { $pesan='Gagal menyimpan file. Periksa izin folder uploads.'; }
    }
  }
}
$r=$db->sql("SELECT r.*, g.nama_ruangan, $SQL_TOTAL AS total, COALESCE(pb.status,'belum_bayar') AS status_bayar, pb.bukti, pb.catatan_admin FROM reservasi r JOIN ruangan g ON g.id=r.ruangan_id LEFT JOIN pembayaran pb ON pb.reservasi_id=r.id WHERE r.id=$id AND r.user_id=$uid LIMIT 1")[0] ?? $r;
head('Pembayaran Reservasi','pengguna');
if($pesan) echo '<div class="alert alert-info">'.h($pesan).'</div>';
if(!$r){ echo '<div class="alert alert-danger">Reservasi tidak ditemukan.</div>'; }
else{ ?>
<div class="row g-3"><div class="col-lg-7"><div class="card"><div class="card-body">
<h5>Detail pembayaran</h5><p class="mb-1">Reservasi: <b><?= h($r['nama_ruangan']) ?></b></p><p class="mb-1">Tanggal: <?= h($r['tanggal']) ?> · <?= (int)$r['jam_mulai'] ?>:00</p><p class="mb-2">Durasi: <?= (int)$r['durasi_jam'] ?> jam</p>
<div class="border rounded p-3 mb-3"><div class="text-secondary small">Total yang harus ditransfer</div><div class="fs-3 fw-bold text-success"><?= rp($r['total']) ?></div></div>
<div class="alert alert-light border"><b>Transfer ke rekening</b><div><?= h(BANK_NAMA) ?></div><div class="fs-4 fw-bold"><?= h(BANK_REKENING) ?></div><div>Atas nama: <?= h(BANK_PEMILIK) ?></div><small class="text-danger">Pastikan admin sudah mengganti rekening contoh dengan rekening resmi sebelum menerima pembayaran.</small></div>
<p>Status pembayaran: <b><?= h(str_replace('_',' ',$r['status_bayar'])) ?></b></p>
<?php if($r['status_bayar']==='ditolak' && !empty($r['catatan_admin'])) echo '<div class="alert alert-warning">Catatan admin: '.h($r['catatan_admin']).'</div>'; ?>
<?php if(!in_array($r['status_bayar'],['lunas','menunggu_verifikasi'],true) && $r['status']!=='batal'){ ?>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="id" value="<?= $id ?>"><label class="form-label">Upload bukti transfer (JPG/PNG/WEBP, maks. 3 MB)</label><input class="form-control mb-3" type="file" name="bukti" accept="image/jpeg,image/png,image/webp" required><button class="btn btn-primary" name="ckirim">Kirim Bukti Transfer</button></form>
<?php } elseif($r['status_bayar']==='menunggu_verifikasi'){ ?><div class="alert alert-warning mb-0">Bukti sudah dikirim. Tunggu admin memeriksa pembayaran.</div><?php } elseif($r['status_bayar']==='lunas'){ ?><div class="alert alert-success mb-0">Pembayaran sudah disetujui admin. Reservasi kamu dikonfirmasi.</div><?php } ?>
</div></div></div><div class="col-lg-5"><div class="card"><div class="card-body"><h6>Informasi</h6><p class="mb-0">Setelah mengirim bukti, tunggu admin memeriksa uang masuk ke rekening. Reservasi baru dikonfirmasi setelah pembayaran benar-benar diterima.</p><?php if(!empty($r['bukti'])){ ?><hr><a target="_blank" href="../uploads/bukti_pembayaran/<?= rawurlencode($r['bukti']) ?>">Lihat bukti yang dikirim</a><?php } ?></div></div></div></div>
<a class="btn btn-secondary mt-3" href="reservasi.php">Kembali ke reservasi</a>
<?php } foot(); ?>
