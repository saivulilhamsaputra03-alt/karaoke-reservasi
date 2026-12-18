<?php
session_start(); if(!isset($_SESSION['admin'])){ header('location: ../'); exit; }
require_once '../config.php'; require_once '../tampil.php'; $db=new Database(); $pesan='';
if(isset($_POST['cverifikasi'])){
  $id=(int)$_POST['id']; $aksi=$_POST['aksi'] ?? ''; $cat=trim($_POST['catatan'] ?? '');
  $pemb=$db->sql("SELECT pb.*, r.status AS status_reservasi FROM pembayaran pb JOIN reservasi r ON r.id=pb.reservasi_id WHERE pb.id=$id LIMIT 1");
  if($pemb && $pemb[0]['status']==='menunggu_verifikasi' && $pemb[0]['status_reservasi']!=='batal' && in_array($aksi,['terima','tolak'],true)){
    if($aksi==='terima'){
      $db->save('pembayaran',['status'=>'lunas','catatan_admin'=>null,'waktu_verifikasi'=>date('Y-m-d H:i:s')],['id'=>$id]);
      $db->save('reservasi',['status'=>'dikonfirmasi'],['id'=>(int)$pemb[0]['reservasi_id']]);
    }else{
      $db->save('pembayaran',['status'=>'ditolak','catatan_admin'=>substr($cat,0,500),'waktu_verifikasi'=>date('Y-m-d H:i:s')],['id'=>$id]);
    }
  }
  header('location: pembayaran.php'); exit;
}
$data=$db->sql("SELECT pb.*, r.tanggal,r.jam_mulai,r.durasi_jam,r.status AS status_reservasi,g.nama_ruangan,u.nama,u.no_hp FROM pembayaran pb JOIN reservasi r ON r.id=pb.reservasi_id JOIN ruangan g ON g.id=r.ruangan_id JOIN users u ON u.id=r.user_id ORDER BY FIELD(pb.status,'menunggu_verifikasi','ditolak','lunas','belum_bayar'),pb.id DESC");
head('Verifikasi Pembayaran','admin');
?>
<div class="alert alert-info">Periksa mutasi rekening terlebih dahulu. Jangan menyetujui hanya berdasarkan gambar bukti transfer.</div>
<div class="table-responsive"><table class="table table-bordered bg-body align-middle"><thead><tr><th>Pelanggan / Reservasi</th><th>Nominal</th><th>Bukti</th><th>Status</th><th>Verifikasi</th></tr></thead><tbody>
<?php if(!$data){ ?><tr><td colspan="5" class="text-center">Belum ada bukti pembayaran.</td></tr><?php } foreach($data as $r){ ?><tr><td><b><?= h($r['nama']) ?></b><br><?= h($r['no_hp']) ?><br><?= h($r['nama_ruangan']) ?><br><small><?= h($r['tanggal']) ?> · <?= (int)$r['jam_mulai'] ?>:00 (<?= (int)$r['durasi_jam'] ?> jam)</small></td><td><?= rp($r['nominal']) ?></td><td><?php if($r['bukti']){ ?><a target="_blank" href="../uploads/bukti_pembayaran/<?= rawurlencode($r['bukti']) ?>"><img src="../uploads/bukti_pembayaran/<?= rawurlencode($r['bukti']) ?>" alt="Bukti transfer" style="max-width:130px;max-height:110px;object-fit:contain"></a><?php }else{ ?>Belum ada<?php } ?></td><td><?= h(str_replace('_',' ',$r['status'])) ?></td><td><?php if($r['status']==='menunggu_verifikasi' && $r['status_reservasi']!=='batal'){ ?><form method="post"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><textarea name="catatan" class="form-control form-control-sm mb-2" placeholder="Catatan jika ditolak"></textarea><button name="cverifikasi" value="1" class="btn btn-sm btn-success" onclick="this.form.aksi.value='terima'">Terima</button> <button name="cverifikasi" value="1" class="btn btn-sm btn-danger" onclick="this.form.aksi.value='tolak'">Tolak</button><input type="hidden" name="aksi" value=""></form><?php }elseif($r['status_reservasi']==='batal'){ ?>Reservasi dibatalkan<?php }else{ ?>—<?php } ?></td></tr><?php } ?></tbody></table></div>
<?php foot(); ?>
