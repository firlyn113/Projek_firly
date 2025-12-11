<?php
$title = 'FitShare - Panduan Gaya Hidup Sehat';
include 'includes/header.php';
?>

<div class="container my-5">
    <!-- Hero Section -->
    <section class="hero bg-primary text-white py-5 text-center rounded-3">
        <div class="container">
            <h1 class="display-5 fw-bold">
                <?php if ($_GLOBAL['is_logged_in']): ?>
                    Halo, <?= htmlspecialchars($_GLOBAL['username']) ?>! 🌟
                <?php else: ?>
                    Mulai Gaya Hidup Sehat Hari Ini
                <?php endif; ?>
            </h1>
            <p class="lead">
                <?php if ($_GLOBAL['is_logged_in']): ?>
                    Lanjutkan perjalanan sehat Anda bersama komunitas yang mendukung.
                <?php else: ?>
                    Dengan FitShare, Anda tidak sendiri dalam perjalanan menuju kesehatan yang lebih baik.
                <?php endif; ?>
            </p>
            <?php if (!$_GLOBAL['is_logged_in']): ?>
                <a href="user/register.php" class="btn btn-light btn-lg mt-3">✅ Daftar Sekarang (Gratis)</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <h2 class="text-center mb-5">Fitur Utama</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 text-center shadow-sm animate-card">
                    <div class="card-body d-flex flex-column align-items-center">
                        <i class="fas fa-route fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Roadmap</h5>
                        <p class="card-text">Panduan langkah demi langkah untuk pemula.</p>
                        <a href="roadmap.php" class="btn btn-outline-primary mt-auto">Mulai</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 text-center shadow-sm animate-card">
                    <div class="card-body d-flex flex-column align-items-center">
                        <i class="fas fa-dumbbell fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Latihan</h5>
                        <p class="card-text">Daftar latihan dengan video panduan.</p>
                        <a href="exercises.php" class="btn btn-outline-success mt-auto">Jelajahi</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 text-center shadow-sm animate-card">
                    <div class="card-body d-flex flex-column align-items-center">
                        <i class="fas fa-utensils fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Nutrisi</h5>
                        <p class="card-text">Informasi makanan sehat dan gizinya.</p>
                        <a href="nutrition.php" class="btn btn-outline-warning mt-auto">Lihat</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 text-center shadow-sm animate-card">
                    <div class="card-body d-flex flex-column align-items-center">
                        <i class="fas fa-comments fa-3x text-info mb-3"></i>
                        <h5 class="card-title">Komunitas</h5>
                        <p class="card-text">Bergabunglah dengan komunitas sesuai tujuan Anda.</p>
                        <div class="mt-auto">
                            <?php if ($_GLOBAL['is_logged_in']): ?>
                                <a href="community/umum.php" class="btn btn-outline-info mb-1">💬 Umum</a><br>
                                <?php if ($_GLOBAL['user_kategori']): ?>
                                    <a href="community/<?= strtolower($_GLOBAL['user_kategori']) ?>.php" 
                                       class="btn btn-sm btn-outline-<?= $_GLOBAL['user_kategori'] === 'Cutting' ? 'danger' : ($_GLOBAL['user_kategori'] === 'Bulking' ? 'success' : 'info') ?>">
                                        <i class="fas fa-door-open me-1"></i> Komunitas <?= $_GLOBAL['user_kategori'] ?>
                                    </a>
                                <?php else: ?>
                                    <a href="user/profile.php" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-user-plus me-1"></i> Pilih Kategori
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="user/login.php" class="btn btn-outline-info">🔑 Login untuk Gabung</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ✅ DYNAMIC SECTION: Hanya tampil jika belum login -->
    <?php if (!$_GLOBAL['is_logged_in']): ?>
        <!-- Stats Section -->
        <section class="py-5 bg-light rounded-3">
            <div class="container text-center">
                <h2 class="mb-4">Kenapa Memilih FitShare?</h2>
                <div class="row mt-4">
                    <div class="col-md-3">
                        <h3 class="text-primary">100+</h3>
                        <p>Latihan Terarah</p>
                    </div>
                    <div class="col-md-3">
                        <h3 class="text-success">50+</h3>
                        <p>Makanan Sehat</p>
                    </div>
                    <div class="col-md-3">
                        <h3 class="text-warning">20+</h3>
                        <p>Tahapan Roadmap</p>
                    </div>
                    <div class="col-md-3">
                        <h3 class="text-info">1000+</h3>
                        <p>Komunitas Peduli</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-5 bg-dark text-white text-center rounded-3">
            <div class="container">
                <h2 class="mb-4">Siap Memulai Transformasi?</h2>
                <p class="lead mb-4">Gabung ribuan orang lainnya yang sudah memulai perjalanan sehat mereka.</p>
                <a href="user/register.php" class="btn btn-light btn-lg">✅ Daftar Gratis Sekarang</a>
            </div>
        </section>
    <?php else: ?>
        <!-- ✅ Logged-in Dashboard Mini -->
        <section class="py-5 bg-gradient-primary text-white rounded-3">
            <div class="container">
                <h2 class="mb-4">🎯 Progress Anda Hari Ini</h2>
                
                <div class="row g-4">
                    <!-- Card: Komunitas Aktif -->
                    <div class="col-md-6">
                        <div class="card bg-dark bg-opacity-20 border-0 text-white">
                            <div class="card-body">
                                <h5><i class="fas fa-users me-2"></i> Komunitas Anda</h5>
                                <?php if ($_GLOBAL['user_kategori']): ?>
                                    <p>Anda sedang di komunitas <strong><?= $_GLOBAL['user_kategori'] ?></strong>.</p>
                                    <a href="community/<?= strtolower($_GLOBAL['user_kategori']) ?>.php" class="btn btn-<?= $_GLOBAL['user_kategori'] === 'Cutting' ? 'danger' : ($_GLOBAL['user_kategori'] === 'Bulking' ? 'success' : 'info') ?> btn-sm">
                                        <i class="fas fa-comments me-1"></i> Buka Diskusi
                                    </a>
                                <?php else: ?>
                                    <p>Anda belum memilih kategori tujuan.</p>
                                    <a href="user/profile.php" class="btn btn-outline-light btn-sm">
                                        <i class="fas fa-user-plus me-1"></i> Pilih Sekarang
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Card: Roadmap Progress -->
                    <div class="col-md-6">
                        <div class="card bg-dark bg-opacity-20 border-0 text-white">
                            <div class="card-body">
                                <h5><i class="fas fa-tasks me-2"></i> Roadmap Anda</h5>
                                <p>Gunakan checklist di roadmap untuk lacak progres.</p>
                                <a href="roadmap.php" class="btn btn-outline-light btn-sm">
                                    <i class="fas fa-route me-1"></i> Lihat Roadmap
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Tips -->
                <div class="mt-4 p-3 bg-dark bg-opacity-30 rounded">
                    <h5><i class="fas fa-lightbulb me-2"></i> Tips Hari Ini</h5>
                    <?php
                    $tips = [
                        "💡 Minum segelas air sebelum sarapan.",
                        "🚶‍♂️ Ambil jalan kaki 10 menit setelah makan.",
                        "🍎 Ganti camilan manis dengan buah segar.",
                        "💤 Tidur 7-8 jam untuk pemulihan otot.",
                        "📝 Catat 1 hal yang Anda syukuri hari ini."
                    ];
                    echo $tips[array_rand($tips)];
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Dark Mode Toggle -->
    <!-- <div class="position-fixed bottom-0 end-0 p-3">
        <button id="darkModeToggle" class="btn btn-outline-light dark-mode-toggle shadow">
            <i class="fas fa-moon"></i> Mode Gelap
        </button>
    </div>
</div> -->

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
}
</style>

<?php
include 'includes/footer.php';
?>