<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<div class="section-heading">
    <div><span class="eyebrow">OPERASIONAL</span><h1>Daftar karcis</h1><p class="muted">Cari dan kelola kendaraan yang tercatat di area parkir.</p></div>
    <a class="button" href="<?= site_url('karcis/tambah') ?>">+ Kendaraan masuk</a>
</div>
<section class="panel">
    <form class="search-bar" action="<?= site_url('karcis') ?>" method="get">
        <label class="sr-only" for="keyword">Cari kode karcis atau plat nomor</label>
        <input id="keyword" type="search" name="keyword" value="<?= esc($keyword) ?>" placeholder="Cari kode karcis atau plat nomor">
        <label class="sr-only" for="status">Filter status</label>
        <select id="status" name="status">
            <option value="">Semua status</option>
            <option value="masuk" <?= $status === 'masuk' ? 'selected' : '' ?>>Sedang parkir</option>
            <option value="keluar" <?= $status === 'keluar' ? 'selected' : '' ?>>Sudah keluar</option>
        </select>
        <button class="button" type="submit">Cari</button>
        <?php if ($keyword !== '' || $status !== ''): ?><a class="button button-quiet" href="<?= site_url('karcis') ?>">Reset</a><?php endif; ?>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode / Kendaraan</th><th>Jenis</th><th>Waktu masuk</th><th>Petugas</th><th>Status</th><th>Biaya</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if ($karcis === []): ?>
                <tr><td class="empty-state" colspan="7">Belum ada karcis yang cocok dengan pencarian ini.</td></tr>
            <?php endif; ?>
            <?php foreach ($karcis as $item): ?>
                <tr>
                    <td><a class="table-primary" href="<?= site_url('karcis/' . $item['id']) ?>"><?= esc($item['kode_karcis']) ?></a><span class="table-secondary"><?= esc($item['plat_nomor']) ?></span></td>
                    <td><?= esc(ucfirst($item['jenis_kendaraan'])) ?></td>
                    <td><?= esc(date('d/m/Y H:i', strtotime($item['waktu_masuk']))) ?></td>
                    <td><?= esc($item['nama_petugas'] ?? '—') ?></td>
                    <td><span class="badge <?= $item['status'] === 'masuk' ? 'badge-active' : 'badge-done' ?>"><?= $item['status'] === 'masuk' ? 'Sedang parkir' : 'Sudah keluar' ?></span></td>
                    <td><?= $item['status'] === 'keluar' ? 'Rp ' . esc(number_format((float) $item['biaya'], 0, ',', '.')) : '—' ?></td>
                    <td><a class="text-link" href="<?= site_url('karcis/' . $item['id']) ?>">Detail</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap"><?= $pager->links('karcis', 'default_full') ?></div>
</section>
<?= $this->endSection() ?>
