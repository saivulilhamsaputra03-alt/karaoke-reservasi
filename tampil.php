<?php
// Layout bersama berbasis Bootstrap 5 untuk halaman admin dan pengguna.
define('WA_ADMIN','6281234567890'); // Ganti dengan nomor WhatsApp admin (awali 62).
// GANTI data contoh ini dengan rekening resmi usaha sebelum website dipakai pelanggan.
define('BANK_NAMA','BCA');
define('BANK_REKENING','123456'); // CONTOH SAJA, bukan rekening sungguhan.
define('BANK_PEMILIK','Pemilik Karaoke');
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n){ return 'Rp '.number_format((float)$n,0,',','.'); }
function head($judul,$role){
  $menu = $role=='admin'
    ? ['dashboard.php'=>['Dashboard','bi-speedometer2'],'ruangan.php'=>['Ruangan','bi-door-open'],'reservasi.php'=>['Reservasi','bi-calendar-check'],'pembayaran.php'=>['Pembayaran','bi-wallet2'],'menu.php'=>['Menu Makanan','bi-cup-hot']]
    : ['reservasi.php'=>['Reservasi','bi-calendar-check'],'pesan.php'=>['Pesan Makanan','bi-cup-hot']];
  $aktif=basename($_SERVER['PHP_SELF']);
  $nama = isset($_SESSION['pengguna']) ? 'pengguna' : h($_SESSION['nama'] ?? '');
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>KARAOKE | <?= h($judul) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"><link rel="stylesheet" href="../assets/css/app.css"></head><body>
<nav class="navbar navbar-expand-lg navbar-karaoke"><div class="container-fluid px-lg-4"><a class="navbar-brand fw-semibold" href="./"><i class="bi bi-mic-fill me-2"></i>KARAOKE</a><button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav me-auto mb-2 mb-lg-0">
<?php foreach($menu as $file=>$m){ ?><li class="nav-item"><a href="<?= h($file) ?>" class="nav-link px-3 <?= $aktif==$file?'active':'' ?>"><i class="bi <?= h($m[1]) ?> me-1"></i><?= h($m[0]) ?></a></li><?php } ?>
</ul><div class="d-flex align-items-center gap-3 text-white"><span class="small"><i class="bi bi-person-circle me-1"></i><?= $nama ?></span><a class="btn btn-outline-light btn-sm" href="../logout.php">Keluar</a></div></div></div></nav>
<main class="container-fluid page-wrap px-3 px-lg-4"><div class="mb-4"><h1 class="h3 page-title mb-1"><?= h($judul) ?></h1><div class="text-secondary small">Sistem Reservasi Ruangan Karaoke</div></div>
<?php }
function foot(){ ?>
</main><footer class="container-fluid px-3 px-lg-4"><div class="app-footer">KARAOKE <span class="mx-1">·</span> Sistem Reservasi Ruangan</div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script></body></html>
<?php }
$SQL_TOTAL="(r.durasi_jam*g.harga_per_jam + COALESCE((SELECT SUM(p.jumlah*m.harga) FROM pesanan p JOIN menu m ON m.id=p.menu_id WHERE p.reservasi_id=r.id),0))";
?>
