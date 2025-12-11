<?php
// includes/auth.php

/**
 * Hanya untuk admin
 */
function requireAdmin() {
    if ($_GLOBAL['user_role'] !== 'admin') {
        http_response_code(403);
        echo '<div class="container mt-5">
                <div class="alert alert-danger">
                    <h4>❌ Akses Ditolak</h4>
                    <p>Hanya admin yang bisa mengakses halaman ini.</p>
                    <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
                </div>
              </div>';
        exit;
    }
}

/**
 * Hanya untuk pengguna login (bukan admin/guest)
 */
function requireUser() {
    if (!$_GLOBAL['is_logged_in'] || $_GLOBAL['user_role'] !== 'user') {
        $redirect = urlencode($_SERVER['REQUEST_URI']);
        header("Location: /Projek_firly/user/login.php?redirect=$redirect");
        exit;
    }
}

/**
 * Hanya untuk kategori komunitas tertentu
 * @param string $target_kategori ('Cutting', 'Bulking', dll)
 */
function requireCommunity($target_kategori) {
    requireUser(); // Harus login dulu

    // Admin boleh akses semua (opsional — bisa diubah)
    if ($_GLOBAL['user_role'] === 'admin') return;

    if ($_GLOBAL['user_kategori'] === null) {
        $redirect = urlencode($_SERVER['REQUEST_URI']);
        header("Location: /Projek_firly/user/profile.php?redirect=$redirect");
        exit;
    }

    if ($_GLOBAL['user_kategori'] !== $target_kategori) {
        http_response_code(403);
        echo '<div class="container mt-5">
                <div class="alert alert-warning">
                    <h4>🔒 Akses Terbatas</h4>
                    <p>Komunitas ini hanya untuk pengguna kategori <strong>' . htmlspecialchars($target_kategori) . '</strong>.</p>
                    <p><a href="/Projek_firly/user/profile.php" class="btn btn-outline-primary">Ubah Kategori Akun</a></p>
                    <a href="/Projek_firly/community/umum.php" class="btn btn-primary mt-2">💬 Kunjungi Komunitas Umum</a>
                </div>
              </div>';
        exit;
    }
}
?> 