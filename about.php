<?php
// about.php - Pengalaman, prestasi, dan galeri modal
$pageTitle  = 'Tentang Diri';
$activePage = 'about';

// Fungsi kustom: merender daftar pengalaman dari array (gaya timeline)
function tampilkanPengalaman(array $data): void {
  echo '<div class="timeline">';
  foreach ($data as $p) {
    echo '<div class="tl-item"><span class="tl-dot"></span>'
       . '<span class="badge-soft">' . htmlspecialchars($p['periode']) . '</span>'
       . '<h3>' . htmlspecialchars($p['posisi']) . '</h3>'
       . '<p>' . htmlspecialchars($p['deskripsi']) . '</p></div>';
  }
  echo '</div>';
}

// Fungsi kustom: menghitung lama kegiatan (tahun-bulan) sampai sekarang
function hitungMasaKerja(string $mulai): string {
  $diff = (new DateTime($mulai))->diff(new DateTime());
  return $diff->y . ' tahun ' . $diff->m . ' bulan';
}

$pengalaman = [
  ['posisi' => 'Anggota OSIS (SMA)', 'periode' => 'Masa SMA',
   'deskripsi' => 'Terlibat dalam kegiatan organisasi siswa, melatih kerja sama tim dan tanggung jawab.'],
  ['posisi' => 'Staff Kewirausahaan, Organisasi Mahasiswa', 'periode' => 'Saat ini',
   'deskripsi' => 'Aktif membantu program kewirausahaan di organisasi mahasiswa Telkom University.'],
];
include_once 'includes/header.php';
?>
<header class="page-head reveal">
  <p class="eyebrow mono">Tentang Diri</p>
  <h1 class="page-title">Cerita singkat <span class="grad">di balik layar</span>.</h1>
</header>

<div class="row g-4 align-items-start">
  <div class="col-lg-8">
    <div class="accordion fancy-accordion reveal" id="aboutAccordion">
      <div class="accordion-item">
        <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#c1" aria-expanded="true" aria-controls="c1"><span class="num mono">01</span>Biografi</button></h2>
        <div id="c1" class="accordion-collapse collapse show" data-bs-parent="#aboutAccordion">
          <div class="accordion-body">Saya mahasiswa Telkom University dengan minat pada teknologi, desain, dan pengembangan digital. Saya menguasai dasar HTML dan CSS, UI/UX Design dengan Figma, database MySQL, serta pembuatan ERD, dan terus belajar keterampilan baru.</div>
        </div>
      </div>
      <div class="accordion-item">
        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c2" aria-expanded="false" aria-controls="c2"><span class="num mono">02</span>Pengalaman Organisasi</button></h2>
        <div id="c2" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
          <div class="accordion-body">
            <?php tampilkanPengalaman($pengalaman); ?>
            <p class="note mono">Masa di organisasi mahasiswa: <?= hitungMasaKerja('2025-09-01') ?> (sejak Sep 2025)</p>
          </div>
        </div>
      </div>
      <div class="accordion-item">
        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c3" aria-expanded="false" aria-controls="c3"><span class="num mono">03</span>Prestasi</button></h2>
        <div id="c3" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
          <div class="accordion-body">
            <div class="award-card">
              <span class="award-icon" aria-hidden="true">&#127942;</span>
              <div>
                <strong>Juara II Nasional</strong>
                <p class="mb-0">Lomba Vlog Memperingati HUT ke-78 Yayasan Hangtuah (2025), sebagai Director &amp; DOP (Jan 2025).</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <section class="tile gallery-tile reveal" style="--d:.1s">
      <h2 class="tile-title">Galeri Foto</h2>
      <p class="small text-muted">Klik foto untuk melihat ukuran penuh.</p>
      <button type="button" class="gallery-btn" data-bs-toggle="modal" data-bs-target="#imgModal" aria-label="Perbesar foto profil">
        <img src="assets/images/profile.png" class="gallery-thumb" alt="Foto Sandy Syarif Sahasika">
        <span class="zoom-hint mono">Perbesar</span>
      </button>
    </section>
  </div>
</div>

<div class="modal fade" id="imgModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h3 class="modal-title h5">Foto Profil</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
      <div class="modal-body text-center"><img src="assets/images/profile.png" class="img-fluid modal-img" alt="Preview foto profil"></div>
    </div>
  </div>
</div>
<?php include_once 'includes/footer.php'; ?>
