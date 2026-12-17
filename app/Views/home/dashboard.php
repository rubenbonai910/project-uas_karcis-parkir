<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<div class="section-heading">
    <div><span class="eyebrow">DASHBOARD</span><h1>Ringkasan parkir</h1><p class="muted">Halo, <?= esc(session('nama')) ?>. Berikut aktivitas parkir hari ini.</p></div>
    <a class="button" href="<?= site_url('karcis/tambah') ?>">+ Catat kendaraan masuk</a>
</div>
<section class="stats-grid">
    <article class="stat-card"><span class="stat-label">Sedang parkir</span><strong><?= esc((string) $activeCount) ?></strong><span class="muted">kendaraan belum keluar</span></article>
    <article class="stat-card"><span class="stat-label">Kendaraan hari ini</span><strong><?= esc((string) $todayCount) ?></strong><span class="muted">karcis tercatat masuk</span></article>
    <article class="stat-card"><span class="stat-label">Pendapatan hari ini</span><strong class="stat-currency">Rp <?= esc(number_format((float) $todayRevenue, 0, ',', '.')) ?></strong><span class="muted">dari transaksi selesai</span></article>
</section>
<section class="panel dashboard-callout">
    <div><h2>Kelola seluruh karcis</h2><p class="muted">Lihat riwayat, cari nomor kendaraan, dan proses kendaraan keluar.</p></div>
    <a class="button button-outline" href="<?= site_url('karcis') ?>">Buka daftar karcis <span aria-hidden="true">→</span></a>
</section>
<?= $this->endSection() ?>
