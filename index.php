<?php
// index.php - Halaman Utama (CV Dinamis)
$pageTitle  = 'Beranda';
$activePage = 'index';

// Data keahlian: [nama, persen, kategori]
$skills = [
  ['HTML & CSS (Front-End Dasar)', 70, 'Web'],
  ['UI/UX Design (Figma)',         80, 'Desain'],
  ['Database Design (MySQL & ERD)',75, 'Data'],
  ['Microsoft Word & Excel',       85, 'Office'],
  ['3D Design',                    60, 'Desain'],
  ['CAD Drafter',                  60, 'Desain'],
];
$rataRata = (int) round(array_sum(array_column($skills, 1)) / count($skills));
include_once 'includes/header.php';
?>

<!-- ===== HERO ===== -->
<section class="hero">
  <div class="hero-copy reveal">
    <span class="status-pill"><i class="dot"></i> Terbuka untuk magang &amp; kolaborasi</span>
    <p class="eyebrow mono">Multimedia Engineering Technology &middot; Telkom University</p>
    <h1 class="hero-title">Sandy<br>Syarif <span class="grad">Sahasika</span></h1>
    <p class="hero-lead">Merancang antarmuka yang rapi, struktur data yang masuk akal, dan pengalaman digital yang enak dipakai.</p>
    <div class="d-flex flex-wrap gap-2 mt-4">
      <a href="contact.php" class="btn btn-accent">Hubungi saya <span aria-hidden="true">&rarr;</span></a>
      <a href="about.php" class="btn btn-ghost">Lihat profil lengkap</a>
    </div>
  </div>

  <div class="hero-photo reveal" style="--d:.12s">
    <div class="photo-frame">
      <img src="assets/images/profile.png" alt="Foto profil Sandy Syarif Sahasika">
    </div>
    <span class="chip chip-a"><b>UI/UX</b> Figma</span>
    <span class="chip chip-b"><b>MySQL</b> &amp; ERD</span>
    <span class="chip chip-c">Semester 3</span>
  </div>
</section>

<!-- ===== MARQUEE ===== -->
<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($i = 0; $i < 2; $i++): foreach ($skills as $s): ?>
      <span><?= htmlspecialchars($s[0]) ?></span><em>&#9670;</em>
    <?php endforeach; endfor; ?>
  </div>
</div>

<!-- ===== BENTO GRID ===== -->
<div class="bento">

  <section class="tile tile-about reveal">
    <h2 class="tile-title">Data Pribadi</h2>
    <p class="tile-lead">Mahasiswa Telkom University yang berminat pada teknologi, desain, dan pengembangan digital. Bertanggung jawab, teliti, mau belajar, dan mampu bekerja sama dalam tim.</p>
    <dl class="data-list">
      <div><dt>Nama</dt><dd>Sandy Syarif Sahasika</dd></div>
      <div><dt>Domisili</dt><dd>Bandung, Jawa Barat</dd></div>
      <div><dt>Email</dt><dd>sandyysyariff24@gmail.com</dd></div>
    </dl>
  </section>

  <section class="tile tile-stat reveal" style="--d:.06s">
    <span class="stat-num" data-count="<?= $rataRata ?>" data-suffix="%">0</span>
    <span class="stat-label">rata-rata penguasaan dari <?= count($skills) ?> keahlian</span>
  </section>

  <section class="tile tile-award reveal" style="--d:.12s">
    <span class="award-icon" aria-hidden="true">&#127942;</span>
    <span class="mono tiny">Prestasi</span>
    <strong>Juara II Nasional</strong>
    <span class="small">Lomba Vlog HUT ke-78 Yayasan Hangtuah</span>
  </section>

  <section class="tile tile-edu reveal">
    <h2 class="tile-title">Riwayat Pendidikan</h2>
    <div class="timeline">
      <div class="tl-item">
        <span class="tl-dot"></span>
        <span class="badge-soft">Sep 2025 &ndash; Okt 2028</span>
        <h3>Universitas Telkom</h3>
        <p>Multimedia Engineering Technology &mdash; mahasiswa aktif semester 3, Bandung.</p>
      </div>
    </div>
  </section>

  <aside class="tile tile-contact reveal" style="--d:.08s">
    <h2 class="tile-title">Kontak Cepat</h2>
    <ul class="contact-list">
      <li><span class="mono tiny">Lokasi</span>Bandung, Jawa Barat</li>
      <li><span class="mono tiny">Telepon</span>+62 813 5187 9318</li>
      <li><span class="mono tiny">Email</span><a href="mailto:sandyysyariff24@gmail.com">sandyysyariff24@gmail.com</a></li>
      <li><span class="mono tiny">LinkedIn</span><a href="https://www.linkedin.com/in/sandy-sahasika-64525b390" target="_blank" rel="noopener">sandy-sahasika</a></li>
    </ul>
  </aside>

  <section class="tile tile-skills reveal">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <h2 class="tile-title mb-0">Daftar Keahlian</h2>
      <div class="search-box">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input type="search" id="skillSearch" placeholder="Cari keahlian, mis. Figma" aria-label="Cari keahlian">
      </div>
    </div>
    <div id="skillList" class="skill-grid">
      <?php foreach ($skills as [$name, $level, $cat]): ?>
        <div class="skill-item" data-name="<?= htmlspecialchars(strtolower($name . ' ' . $cat)) ?>">
          <div class="skill-head">
            <span class="skill-name"><?= htmlspecialchars($name) ?></span>
            <span class="skill-pct mono"><?= $level ?>%</span>
          </div>
          <div class="skill-bar" role="progressbar" aria-valuenow="<?= $level ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?= htmlspecialchars($name) ?>">
            <i style="--w: <?= $level ?>%"></i>
          </div>
          <span class="badge-soft"><?= htmlspecialchars($cat) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <p id="skillEmpty" class="text-muted small d-none mb-0">Tidak ada keahlian yang cocok. Coba kata kunci lain.</p>
  </section>

</div>
<?php include_once 'includes/footer.php'; ?>
