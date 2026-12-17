<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">PARKIR TERTIB, PENCATATAN MUDAH</span>
        <h1>Semua karcis parkir,<br><span>dalam satu tempat.</span></h1>
        <p>Catat kendaraan masuk, pantau kendaraan yang masih parkir, dan hitung biaya saat kendaraan keluar.</p>
        <div class="hero-actions">
            <a class="button" href="<?= site_url('login') ?>">Masuk ke aplikasi</a>
            <a class="button button-outline" href="<?= site_url('tentang') ?>">Kenali aplikasinya</a>
        </div>
        <p class="muted small">Akun petugas baru dapat dibuat melalui formulir registrasi.</p>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="parking-sign"><strong>P</strong><span>AREA PARKIR</span></div>
        <div class="parking-line"></div>
        <div class="parking-car"><span></span><i></i><b></b></div>
        <div class="parking-ticket">KARCIS<br><strong>PK-0001</strong></div>
    </div>
</section>
<section class="feature-row">
    <article class="feature-card"><span class="feature-icon">01</span><h2>Catat cepat</h2><p>Buat nomor karcis dan simpan nomor kendaraan dalam beberapa langkah.</p></article>
    <article class="feature-card"><span class="feature-icon">02</span><h2>Pantau langsung</h2><p>Temukan karcis melalui pencarian dan filter status kendaraan.</p></article>
    <article class="feature-card"><span class="feature-icon">03</span><h2>Kelola dengan aman</h2><p>Akses petugas dan admin dibedakan sesuai tanggung jawabnya.</p></article>
</section>
<?= $this->endSection() ?>
