<?php
session_start();
require_once 'config.php';
$db = new Database();
$pesan = '';
$berhasil = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $phone = trim($_POST['no_hp'] ?? '');
    $password = $_POST['password_baru'] ?? '';
    $confirm = $_POST['konfirmasi_password'] ?? '';

    if ($username === '' || $phone === '' || $password === '' || $confirm === '') {
        $pesan = 'Semua kolom wajib diisi.';
    } elseif (strlen($password) < 8) {
        $pesan = 'Password baru minimal 8 karakter.';
    } elseif ($password !== $confirm) {
        $pesan = 'Konfirmasi password belum sama.';
    } else {
        // Gunakan MD5 agar tetap cocok dengan sistem login lama pada project ini.
        $updated = $db->resetPasswordByUsernameAndPhone($username, $phone, md5($password));
        if ($updated > 0) {
            $berhasil = true;
        } else {
            $pesan = 'Data akun tidak cocok atau password tidak berubah. Periksa username dan nomor HP.';
        }
    }
}
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Karaoke | Atur Ulang Password</title>
<link rel="stylesheet" href="assets/css/adminlte.min.css">
<link rel="stylesheet" href="assets/css/app.css">
</head><body class="auth-page"><main class="container d-flex justify-content-center"><section class="card auth-card"><div class="card-body p-4 p-md-5">
<div class="text-center mb-4"><div class="auth-brand fs-3">KARAOKE</div><h1 class="h4 mt-3 mb-2">Atur ulang password</h1><p class="auth-note mb-0">Gunakan username dan nomor HP yang terdaftar.</p></div>
<?php if ($berhasil) { ?><div class="alert alert-success" role="alert">Password berhasil diperbarui. Silakan masuk menggunakan password baru.</div><div class="d-grid"><a class="btn btn-dark" href="./">Kembali ke halaman masuk</a></div><?php } else { ?>
<?php if ($pesan !== '') { ?><div class="alert alert-danger" role="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
<form method="post" action="">
<div class="mb-3"><label for="username" class="form-label">Username</label><input id="username" name="username" class="form-control" type="text" autocomplete="username" required></div>
<div class="mb-3"><label for="no_hp" class="form-label">Nomor HP terdaftar</label><input id="no_hp" name="no_hp" class="form-control" type="tel" autocomplete="tel" required></div>
<div class="mb-3"><label for="password_baru" class="form-label">Password baru</label><input id="password_baru" name="password_baru" class="form-control" type="password" minlength="8" autocomplete="new-password" required></div>
<div class="mb-3"><label for="konfirmasi_password" class="form-label">Ulangi password baru</label><input id="konfirmasi_password" name="konfirmasi_password" class="form-control" type="password" minlength="8" autocomplete="new-password" required></div>
<div class="d-grid"><button class="btn btn-dark btn-lg" type="submit">Simpan password baru</button></div>
</form><div class="text-center mt-4 small"><a href="./">Kembali ke halaman masuk</a><span class="mx-2 text-secondary">·</span><a href="register.php">Daftar akun</a></div>
<?php } ?>
<p class="auth-note small mt-4 mb-0">Catatan: pemulihan ini memeriksa data pada database lokal, bukan mengirim email atau kode verifikasi.</p>
</div></section></main></body></html>