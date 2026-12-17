<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<div class="section-heading">
    <div><span class="eyebrow">LAPORAN OPERASIONAL</span><h1>Laporan parkir</h1><p class="muted">Ringkasan kendaraan masuk dan keluar berdasarkan periode.</p></div>
    <div class="report-actions no-print">
        <a class="button button-outline" href="<?= site_url('laporan/export?periode=' . rawurlencode($period) . '&nilai=' . rawurlencode($periodValue)) ?>">Export Excel</a>
        <button class="button button-outline" type="button" onclick="window.print()">Cetak laporan</button>
    </div>
</div>

<?php if ($filterError): ?>
    <div class="alert alert-error no-print" role="alert"><?= esc($filterError) ?></div>
<?php endif; ?>

<form class="report-filter panel no-print" action="<?= site_url('laporan') ?>" method="get">
    <label for="periode">Periode laporan</label>
    <select id="periode" name="periode">
        <option value="harian" <?= $period === 'harian' ? 'selected' : '' ?>>Harian</option>
        <option value="bulanan" <?= $period === 'bulanan' ? 'selected' : '' ?>>Bulanan</option>
        <option value="tahunan" <?= $period === 'tahunan' ? 'selected' : '' ?>>Tahunan</option>
    </select>
    <label for="nilai">Tanggal / bulan / tahun</label>
    <input id="nilai" name="nilai" type="<?= $period === 'harian' ? 'date' : ($period === 'bulanan' ? 'month' : 'number') ?>" value="<?= esc($periodValue) ?>" <?= $period === 'tahunan' ? 'min="2000" max="2100"' : '' ?>>
    <button class="button" type="submit">Tampilkan</button>
</form>

<section class="report-summary">
    <article class="stat-card"><span class="stat-label">Kendaraan masuk</span><strong><?= esc($entryCount) ?></strong><span class="muted">pada periode ini</span></article>
    <article class="stat-card"><span class="stat-label">Kendaraan keluar</span><strong><?= esc($exitCount) ?></strong><span class="muted">pada periode ini</span></article>
    <article class="stat-card"><span class="stat-label">Pendapatan</span><strong class="stat-currency">Rp <?= esc(number_format($revenue, 0, ',', '.')) ?></strong><span class="muted">dari kendaraan keluar</span></article>
</section>

<section class="panel report-panel">
    <div class="report-caption">
        <div><span class="eyebrow">PERIODE</span><h2><?= esc($periodLabel) ?></h2></div>
        <span class="muted"><?= esc(count($karcis)) ?> data pada halaman ini</span>
    </div>
    <div class="table-wrap report-table">
        <table>
            <thead><tr><th>Kode / Plat</th><th>Jenis</th><th>Waktu masuk</th><th>Waktu keluar</th><th>Petugas</th><th>Status</th><th>Biaya</th></tr></thead>
            <tbody>
            <?php if ($karcis === []): ?>
                <tr><td class="empty-state" colspan="7">Tidak ada kendaraan masuk atau keluar pada periode ini.</td></tr>
            <?php endif; ?>
            <?php foreach ($karcis as $item): ?>
                <tr>
                    <td><a class="table-primary" href="<?= site_url('karcis/' . $item['id']) ?>"><?= esc($item['kode_karcis']) ?></a><span class="table-secondary"><?= esc($item['plat_nomor']) ?></span></td>
                    <td><?= esc(ucfirst($item['jenis_kendaraan'])) ?></td>
                    <td><?= esc(date('d/m/Y H:i', strtotime($item['waktu_masuk']))) ?></td>
                    <td><?= $item['waktu_keluar'] ? esc(date('d/m/Y H:i', strtotime($item['waktu_keluar']))) : 'Belum keluar' ?></td>
                    <td><?= esc($item['nama_petugas'] ?? '—') ?></td>
                    <td><span class="badge <?= $item['status'] === 'masuk' ? 'badge-active' : 'badge-done' ?>"><?= $item['status'] === 'masuk' ? 'Sedang parkir' : 'Sudah keluar' ?></span></td>
                    <td><?= $item['status'] === 'keluar' ? 'Rp ' . esc(number_format((float) $item['biaya'], 0, ',', '.')) : '—' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap no-print"><?= $pager->links('laporan', 'default_full') ?></div>
</section>
<?= $this->endSection() ?>
