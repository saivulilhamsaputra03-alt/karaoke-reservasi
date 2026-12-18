<?php
session_start();
error_reporting(0);
require_once 'config.php';
$db=new Database();

if(isset($_SESSION['admin'])){
  header("location: ./admin");
  exit;
}elseif(isset($_SESSION['pengguna'])){
  header("location: ./pengguna");
  exit;
}

if($_POST['clogin']){
  $user=$_POST['tuser'];
  // Username hanya boleh huruf, angka, underscore, dan titik (mencegah SQL injection)
  if(!preg_match('/^[A-Za-z0-9_.]+$/',$user)){ $user=""; }
  $pass=md5($_POST['tpass']);

  $ada=$db->countWhere("users",['user'=>$user,'pass'=>$pass]);
  if($ada>0){
    $data=$db->get("users",['user'=>$user]);
    $role=$data['role'];
    $_SESSION['id']=$data['id'];
    $_SESSION['nama']=$data['nama'];

    if($role=="admin"){
      $_SESSION['admin']=true;
      header("location: ./admin");
      exit;
    }elseif($role=="pengguna"){
      $_SESSION['pengguna']=true;
      header("location: ./pengguna");
      exit;
    }
  }
  // Sampai di sini berarti login gagal
  $pesan="Username atau password salah";
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Karaoke | Masuk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="auth-page">
  <main class="container d-flex justify-content-center">
    <section class="card auth-card">
      <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
          <div class="auth-brand fs-3"><i class="bi bi-mic-fill me-2"></i>KARAOKE</div>
          <p class="auth-note mb-0 mt-2">Masuk untuk mengelola reservasi dan layanan karaoke.</p>
        </div>
        <?php if(isset($pesan)){ ?><div class="alert alert-danger" role="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
        <?php if(isset($_GET['reset'])){ ?><div class="alert alert-success" role="alert">Password berhasil diubah. Silakan masuk kembali.</div><?php } ?>
        <form method="post" action="">
          <div class="mb-3"><label for="tuser" class="form-label">Username</label><input id="tuser" name="tuser" type="text" class="form-control form-control-lg" placeholder="Masukkan username" autocomplete="username" required></div>
          <div class="mb-3"><label for="tpass" class="form-label">Password</label><input id="tpass" name="tpass" type="password" class="form-control form-control-lg" placeholder="Masukkan password" autocomplete="current-password" required></div>
          <div class="d-grid"><button type="submit" name="clogin" value="1" class="btn btn-dark btn-lg">Masuk</button></div>
        </form>
        <div class="d-flex justify-content-between flex-wrap gap-2 mt-4 small"><a href="forgot-password.php">Lupa password?</a><a href="register.php">Buat akun baru</a></div>
      </div>
    </section>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>
