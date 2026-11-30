<?php
// process_contact.php - Pemrosesan form POST di sisi server
$pageTitle  = 'Konfirmasi Pesan';
$activePage = 'contact';

// Fungsi kustom: bersihkan input dari spasi & karakter HTML (cegah XSS)
function bersihkan(string $v): string {
  return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$nama = $email = $subjek = $pesan = '';
$errors = [];
if ($isPost) {
  $nama   = bersihkan($_POST['nama']   ?? '');
  $email  = bersihkan($_POST['email']  ?? '');
  $subjek = bersihkan($_POST['subjek'] ?? '');
  $pesan  = bersihkan($_POST['pesan']  ?? '');
  // Validasi ulang di server (JS bisa dilewati)
  if (mb_strlen($nama) < 3) $errors[] = 'Nama minimal 3 karakter.';
  if (!filter_var(html_entity_decode($email), FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
  if (mb_strlen($pesan) < 10) $errors[] = 'Pesan minimal 10 karakter.';
}
include_once 'includes/header.php';
?>
<header class="page-head reveal">
  <p class="eyebrow mono">Konfirmasi</p>
  <h1 class="page-title">Status <span class="grad">pesan</span>.</h1>
</header>
<main class="result-wrap">
<?php if (!$isPost): ?>
  <div class="alert alert-warning">Halaman ini hanya menerima kiriman formulir. <a href="contact.php">Kembali ke formulir</a>.</div>
<?php elseif ($errors): ?>
  <div class="alert alert-danger"><strong>Pesan belum terkirim:</strong>
    <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul></div>
  <a href="contact.php" class="btn btn-ghost">Perbaiki formulir</a>
<?php else: ?>
  <div class="tile result-card">
    <div class="alert alert-success">Terima kasih, <strong><?= $nama ?></strong>! Pesan Anda sudah diterima.</div>
    <dl class="data-list">
      <div><dt>Email</dt><dd><?= $email ?></dd></div>
      <div><dt>Subjek</dt><dd><?= $subjek ?></dd></div>
      <div><dt>Pesan</dt><dd><?= nl2br($pesan) ?></dd></div>
    </dl>
    <a href="index.php" class="btn btn-accent mt-3">Kembali ke beranda</a>
  </div>
<?php endif; ?>
</main>
<?php include_once 'includes/footer.php'; ?>
