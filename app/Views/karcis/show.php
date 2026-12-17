<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<a class="back-link" href="<?= site_url('karcis') ?>">← Kembali ke daftar karcis</a>
<div class="section-heading ticket-heading">
    <div><span class="eyebrow">DETAIL KARCIS</span><h1><?= esc($karcis['kode_karcis']) ?></h1><p class="muted">Informasi kendaraan dan transaksi parkir.</p></div>
    <span class="badge <?= $karcis['status'] === 'masuk' ? 'badge-active' : 'badge-done' ?>"><?= $karcis['status'] === 'masuk' ? 'Sedang parkir' : 'Sudah keluar' ?></span>
</div>
<section class="ticket-detail panel">
    <?php if ($karcis['foto']): ?><img class="ticket-photo" src="<?= base_url('uploads/karcis/' . rawurlencode($karcis['foto'])) ?>" alt="Foto kendaraan <?= esc($karcis['plat_nomor']) ?>"><?php endif; ?>
    <dl class="detail-grid">
        <div><dt>Plat nomor</dt><dd><?= esc($karcis['plat_nomor']) ?></dd></div>
        <div><dt>Jenis kendaraan</dt><dd><?= esc(ucfirst($karcis['jenis_kendaraan'])) ?></dd></div>
        <div><dt>Waktu masuk</dt><dd><?= esc(date('d/m/Y H:i', strtotime($karcis['waktu_masuk']))) ?></dd></div>
        <div><dt>Waktu keluar</dt><dd><?= $karcis['waktu_keluar'] ? esc(date('d/m/Y H:i', strtotime($karcis['waktu_keluar']))) : 'Belum keluar' ?></dd></div>
        <div><dt>Petugas pencatat</dt><dd><?= esc($karcis['nama_petugas'] ?? '—') ?></dd></div>
        <div><dt>Total biaya</dt><dd><?= $karcis['status'] === 'keluar' ? 'Rp ' . esc(number_format((float) $karcis['biaya'], 0, ',', '.')) : 'Dihitung saat kendaraan keluar' ?></dd></div>
    </dl>
</section>
<div class="detail-actions">
    <a class="button button-outline" href="<?= site_url('karcis/struk/' . $karcis['id']) ?>">Cetak struk</a>
    <?php if ($karcis['status'] === 'masuk'): ?>
        <form action="<?= site_url('karcis/keluar/' . $karcis['id']) ?>" method="post" onsubmit="return confirm('Catat kendaraan ini keluar sekarang?')">
            <?= csrf_field() ?>
            <button class="button" type="submit">Catat kendaraan keluar</button>
        </form>
    <?php endif; ?>
    <a class="button button-outline" href="<?= site_url('karcis/edit/' . $karcis['id']) ?>">Ubah data</a>
    <?php if (session('role') === 'admin'): ?>
        <form action="<?= site_url('karcis/hapus/' . $karcis['id']) ?>" method="post" onsubmit="return confirm('Hapus karcis ini secara permanen?')">
            <?= csrf_field() ?>
            <button class="button button-danger" type="submit">Hapus karcis</button>
        </form>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
