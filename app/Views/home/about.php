<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<section class="page-intro narrow">
    <span class="eyebrow">TENTANG APLIKASI</span>
    <h1>Sistem Karcis Parkir</h1>
    <p>Aplikasi berbasis CodeIgniter 4 untuk mencatat kendaraan masuk dan keluar, mengelola karcis, serta memantau petugas yang melakukan pencatatan.</p>
</section>
<section class="panel">
    <h2>Fitur utama</h2>
    <ul class="check-list">
        <li>Registrasi, login, logout, dan pembatasan akses admin.</li>
        <li>CRUD karcis, validasi input, pesan status, dan sesi pengguna.</li>
        <li>Pencarian nomor karcis atau plat kendaraan dengan pagination.</li>
        <li>Relasi data karcis dengan petugas yang membuatnya.</li>
        <li>Upload foto kendaraan yang tervalidasi, dengan batas 2 MB.</li>
        <li>Perhitungan biaya saat kendaraan keluar: motor Rp2.000/jam, mobil Rp5.000/jam.</li>
    </ul>
    <p class="muted small">Biaya dihitung per jam atau bagian dari jam, dengan minimum satu jam. Tarif dapat disesuaikan pada controller karcis.</p>
</section>
<?= $this->endSection() ?>
