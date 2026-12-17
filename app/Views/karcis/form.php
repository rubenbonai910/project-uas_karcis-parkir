<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<section class="form-page">
    <a class="back-link" href="<?= site_url('karcis') ?>">← Kembali ke daftar karcis</a>
    <div class="page-intro"><span class="eyebrow"><?= $karcis ? 'PERBARUI DATA' : 'KENDARAAN MASUK' ?></span><h1><?= esc($heading) ?></h1><p class="muted">Lengkapi nomor kendaraan dan jenis kendaraan. Foto bersifat opsional.</p></div>
    <form action="<?= esc($submitUrl) ?>" method="post" enctype="multipart/form-data" class="panel form-stack">
        <?= csrf_field() ?>
        <label>Plat nomor
            <input type="text" name="plat_nomor" value="<?= esc(old('plat_nomor', $karcis['plat_nomor'] ?? '')) ?>" placeholder="Contoh: B 1234 ABC" maxlength="15" required>
        </label>
        <label>Jenis kendaraan
            <?php $selectedType = old('jenis_kendaraan', $karcis['jenis_kendaraan'] ?? 'motor'); ?>
            <select name="jenis_kendaraan" required>
                <option value="motor" <?= $selectedType === 'motor' ? 'selected' : '' ?>>Motor — Rp2.000/jam</option>
                <option value="mobil" <?= $selectedType === 'mobil' ? 'selected' : '' ?>>Mobil — Rp5.000/jam</option>
            </select>
        </label>
        <?php if ($karcis && $karcis['foto']): ?>
            <div class="current-photo"><img src="<?= base_url('uploads/karcis/' . rawurlencode($karcis['foto'])) ?>" alt="Foto kendaraan <?= esc($karcis['plat_nomor']) ?>"><span>Foto saat ini</span></div>
        <?php endif; ?>
        <label>Foto kendaraan <span class="muted">(opsional, JPG/PNG, maksimal 2 MB)</span>
            <input type="file" name="foto" accept="image/jpeg,image/png">
        </label>
        <div class="form-actions"><button class="button" type="submit"><?= $karcis ? 'Simpan perubahan' : 'Buat karcis' ?></button><a class="button button-quiet" href="<?= site_url('karcis') ?>">Batal</a></div>
    </form>
</section>
<?= $this->endSection() ?>
