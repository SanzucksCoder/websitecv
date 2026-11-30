<?php
// contact.php - Formulir kontak (validasi klien di assets/js/main.js)
$pageTitle  = 'Kontak';
$activePage = 'contact';
include_once 'includes/header.php';
?>
<header class="page-head reveal">
  <p class="eyebrow mono">Kontak</p>
  <h1 class="page-title">Ayo ngobrol, <span class="grad">kirim pesan</span>.</h1>
</header>

<div class="row g-4">
  <div class="col-lg-5 order-lg-2">
    <aside class="tile contact-aside reveal" style="--d:.08s">
      <h2 class="tile-title">Langsung hubungi</h2>
      <ul class="contact-list">
        <li><span class="mono tiny">Email</span><a href="mailto:sandyysyariff24@gmail.com">sandyysyariff24@gmail.com</a></li>
        <li><span class="mono tiny">Telepon</span>+62 813 5187 9318</li>
        <li><span class="mono tiny">LinkedIn</span><a href="https://www.linkedin.com/in/sandy-sahasika-64525b390" target="_blank" rel="noopener">sandy-sahasika</a></li>
        <li><span class="mono tiny">Lokasi</span>Bandung, Jawa Barat</li>
      </ul>
    </aside>
  </div>

  <div class="col-lg-7 order-lg-1">
    <div class="tile form-tile reveal">
      <div id="formAlert"></div>
      <form id="contactForm" action="process_contact.php" method="POST" novalidate>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama kamu">
          </div>
          <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="nama@domain.com">
          </div>
          <div class="col-12">
            <label for="subjek" class="form-label">Subjek / Kategori</label>
            <select class="form-select" id="subjek" name="subjek">
              <option>Kolaborasi Proyek</option><option>Peluang Magang</option>
              <option>Pertanyaan Umum</option><option>Lainnya</option>
            </select>
          </div>
          <div class="col-12">
            <label for="pesan" class="form-label">Pesan</label>
            <textarea class="form-control" id="pesan" name="pesan" rows="5" placeholder="Tulis pesan minimal 10 karakter..."></textarea>
          </div>
        </div>
        <button type="submit" class="btn btn-accent mt-4">Kirim pesan <span aria-hidden="true">&rarr;</span></button>
      </form>
    </div>
  </div>
</div>
<?php include_once 'includes/footer.php'; ?>
