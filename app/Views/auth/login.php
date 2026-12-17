<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<section class="auth-card">
    <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
    <h1>Masuk ke akun</h1>
    <p class="muted">Gunakan akun petugas untuk mengelola karcis parkir.</p>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <form action="<?= site_url('login') ?>" method="post" class="form-stack">
        <?= csrf_field() ?>
        <label>Email<input type="email" name="email" value="<?= esc(old('email')) ?>" autocomplete="email" required></label>
        <label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
        <button class="button button-wide" type="submit">Masuk</button>
    </form>
    <p class="auth-switch">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar petugas</a></p>
</section>
<?= $this->endSection() ?>
