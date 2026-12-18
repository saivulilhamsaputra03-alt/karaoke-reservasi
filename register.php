<?php
session_start();
error_reporting(0);
require_once 'config.php';
$db=new Database();

if($_POST['cdaftar']){
  $nama=$_POST['nama'];
  $no_hp=$_POST['no_hp'];
  $user=$_POST['tuser'];
  $pass=md5($_POST['tpass']);

  $ada=$db->countWhere("users",['user'=>$user]);
  if($ada>0){
    $pesan="Username sudah dipakai";
  }else{
    $db->insert("users",[
      'nama'=>$nama,
      'no_hp'=>$no_hp,
      'user'=>$user,
      'pass'=>$pass,
      'role'=>'pengguna'
    ]);
    header("location: ./");
    exit;
  }
}
?>

<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Karaoke | Daftar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/css/app.css">
</head><body class="auth-page"><main class="container d-flex justify-content-center"><section class="card auth-card"><div class="card-body p-4 p-md-5">
<div class="text-center mb-4"><div class="auth-brand fs-3"><i class="bi bi-mic-fill me-2"></i>KARAOKE</div><p class="auth-note mt-2 mb-0">Buat akun untuk mulai menggunakan layanan.</p></div>
<?php if(isset($pesan)){ ?><div class="alert alert-danger" role="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
<form method="post" action="">
<div class="mb-3"><label class="form-label" for="nama">Nama lengkap</label><input id="nama" name="nama" class="form-control" type="text" placeholder="Nama lengkap" required></div>
<div class="mb-3"><label class="form-label" for="no_hp">Nomor HP</label><input id="no_hp" name="no_hp" class="form-control" type="tel" placeholder="Nomor HP aktif" required></div>
<div class="mb-3"><label class="form-label" for="tuser">Username</label><input id="tuser" name="tuser" class="form-control" type="text" placeholder="Buat username" autocomplete="username" required></div>
<div class="mb-3"><label class="form-label" for="tpass">Password</label><input id="tpass" name="tpass" class="form-control" type="password" placeholder="Buat password" autocomplete="new-password" required></div>
<div class="d-grid"><button type="submit" name="cdaftar" value="1" class="btn btn-dark btn-lg">Daftar</button></div>
</form><div class="text-center mt-4 small"><a href="./">Sudah punya akun? Masuk</a></div>
</div></section></main><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script></body></html>