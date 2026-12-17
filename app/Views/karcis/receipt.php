<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<a class="back-link no-print" href="<?= site_url('karcis/' . $karcis['id']) ?>">← Kembali ke detail karcis</a>
<div class="section-heading no-print">
    <div><span class="eyebrow">STRUK PARKIR</span><h1>Struk karcis</h1><p class="muted">Pratinjau struk sebelum dicetak.</p></div>
    <button class="button" type="button" onclick="window.print()">Cetak struk</button>
</div>

<article class="parking-receipt">
    <header class="receipt-header">
        <span class="receipt-mark">P</span>
        <div>
            <strong>PARKIRKITA</strong>
            <span>Sistem Karcis Parkir</span>
        </div>
    </header>
    <div class="receipt-title">
        <span>STRUK PARKIR</span>
        <strong><?= esc($karcis['kode_karcis']) ?></strong>
    </div>
    <dl class="receipt-details">
        <div><dt>Plat nomor</dt><dd><?= esc($karcis['plat_nomor']) ?></dd></div>
        <div><dt>Jenis kendaraan</dt><dd><?= esc(ucfirst($karcis['jenis_kendaraan'])) ?></dd></div>
        <div><dt>Waktu masuk</dt><dd><?= esc(date('d/m/Y H:i', strtotime($karcis['waktu_masuk']))) ?></dd></div>
        <div><dt>Waktu keluar</dt><dd><?= $karcis['waktu_keluar'] ? esc(date('d/m/Y H:i', strtotime($karcis['waktu_keluar']))) : 'Belum keluar' ?></dd></div>
        <div><dt>Petugas</dt><dd><?= esc($karcis['nama_petugas'] ?? '—') ?></dd></div>
        <div><dt>Status</dt><dd><?= $karcis['status'] === 'masuk' ? 'Sedang parkir' : 'Sudah keluar' ?></dd></div>
    </dl>
    <div class="receipt-total">
        <span>Total biaya</span>
        <strong><?= $karcis['status'] === 'keluar' ? 'Rp ' . esc(number_format((float) $karcis['biaya'], 0, ',', '.')) : 'Belum dihitung' ?></strong>
    </div>
    <p class="receipt-note">Simpan struk ini sebagai bukti transaksi parkir.</p>
    <p class="receipt-footer">Terima kasih telah menggunakan ParkirKita</p>
</article>
<?= $this->endSection() ?>
