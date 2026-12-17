<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<section class="auth-card">
    <span class="eyebrow">AKUN PETUGAS</span>
    <h1>Buat akun baru</h1>
    <p class="muted">Akun registrasi memiliki akses petugas. Hak admin hanya diberikan lewat data akun admin.</p>
    <form action="<?= site_url('register') ?>" method="post" class="form-stack">
        <?= csrf_field() ?>
        <label>Nama lengkap<input type="text" name="nama" value="<?= esc(old('nama')) ?>" maxlength="100" autocomplete="name" required></label>
        <label>Email<input type="email" name="email" value="<?= esc(old('email')) ?>" maxlength="100" autocomplete="email" required></label>
        <label>Kata sandi<input type="password" name="password" minlength="6" maxlength="72" autocomplete="new-password" required><small>Minimal 6 karakter.</small></label>
        <button class="button button-wide" type="submit">Daftar</button>
    </form>
    <p class="auth-switch">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
</section>
<?= $this->endSection() ?>
