<?php
// includes/header.php - Meta, CSS, floating navbar (dipanggil semua halaman)
$pageTitle  = $pageTitle  ?? 'CV Digital';
$activePage = $activePage ?? 'index';
$navItems   = ['index' => 'Beranda', 'about' => 'Tentang Diri', 'contact' => 'Kontak'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="CV Digital Sandy Syarif Sahasika - Mahasiswa Multimedia Engineering Technology, Telkom University">
  <title><?= htmlspecialchars($pageTitle) ?> | Sandy Syarif Sahasika</title>
  <!-- Terapkan tema sebelum render agar tidak berkedip -->
  <script>
    (function () {
      document.documentElement.classList.add('js');
      var t = null;
      try { t = localStorage.getItem('theme'); } catch (e) {}
      if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=JetBrains+Mono:wght@400;500&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="bg-orbs" aria-hidden="true"><span></span><span></span><span></span></div>

<!-- Navigation (floating pill) -->
<nav class="navbar navbar-expand-md pill-nav" aria-label="Navigasi utama">
  <div class="container-fluid px-2">
    <a class="brand" href="index.php" aria-label="Beranda">
      <span class="brand-mark">S</span><span class="brand-text">SSS</span>
    </a>
    <div class="d-flex align-items-center gap-2 order-md-3">
      <button id="themeToggle" type="button" class="icon-btn" aria-label="Ganti tema" title="Ganti tema">
        <svg class="i-sun" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="i-moon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
      </button>
      <button class="navbar-toggler icon-btn" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
              aria-controls="navMenu" aria-expanded="false" aria-label="Buka menu">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
    <div class="collapse navbar-collapse order-md-2" id="navMenu">
      <ul class="navbar-nav mx-auto pt-2 pt-md-0">
        <?php foreach ($navItems as $key => $label): ?>
          <li class="nav-item">
            <a class="nav-link <?= $key === $activePage ? 'active' : '' ?>"
               <?= $key === $activePage ? 'aria-current="page"' : '' ?>
               href="<?= $key ?>.php"><?= $label ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container page-wrap">
