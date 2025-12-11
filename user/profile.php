<?php
$title = 'Profil Projek_firly';
require_once '../includes/db.php';
require_once '../includes/init.php'; // Sudah load $_GLOBAL

// Hanya pengguna login yang boleh akses
if (!$_GLOBAL['is_logged_in']) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

// Proses form jika dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_kategori') {
    $kategori = $_POST['kategori'] ?? '';

    // Validasi: hanya nilai yang diizinkan
    $allowed_categories = ['', 'Cutting', 'Bulking', 'Maintenance'];
    if (!in_array($kategori, $allowed_categories)) {
        $error = "Kategori tidak valid.";
    } else {
        try {
            // Simpan ke database (NULL jika kosong)
            $stmt = $pdo->prepare("UPDATE users SET kategori_akun = ? WHERE id = ?");
            $stmt->execute([$kategori ?: null, $_GLOBAL['user_id']]);
            
            // Update langsung di $_GLOBAL agar berlaku seketika
            $_GLOBAL['user_kategori'] = $kategori ?: null;
            
            $success = "✅ Kategori berhasil diperbarui!";
        } catch (Exception $e) {
            $error = "❌ Gagal memperbarui kategori. Coba lagi.";
            error_log("Profile update error: " . $e->getMessage());
        }
    }
}

// Ambil data user terkini (untuk tampilan)
$stmt = $pdo->prepare("SELECT username, role, kategori_akun FROM users WHERE id = ?");
$stmt->execute([$_GLOBAL['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .category-card {
            transition: all 0.3s;
            cursor: pointer;
            border: 2px solid #e9ecef;
        }
        .category-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .category-card.selected {
            border-color: #4361ee;
            background-color: rgba(67, 97, 238, 0.05);
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>👤 Profil Saya</h1>
            <a href="logout.php" class="btn btn-outline-danger">🚪 Keluar</a>
        </div>

        <!-- Pesan Sukses/Error -->
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Info Dasar -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5>Informasi Akun</h5>
            </div>
            <div class="card-body">
                <p><strong>👤 Username:</strong> <code><?= htmlspecialchars($user['username']) ?></code></p>
                <p><strong>🎭 Role:</strong> <span class="badge bg-secondary"><?= $user['role'] ?></span></p>
                <p><strong>🎯 Kategori Saat Ini:</strong> 
                    <span class="badge <?= $_GLOBAL['user_kategori'] ? 'bg-primary' : 'bg-warning text-dark' ?>">
                        <?= $_GLOBAL['user_kategori'] ?: 'Belum dipilih' ?>
                    </span>
                </p>
            </div>
        </div>

        <?php if ($_GLOBAL['user_kategori']): ?>
    <div class="mt-3">
        <h6>Akses Komunitas Anda:</h6>
        <a href="/Projek_firly/community/<?= strtolower($_GLOBAL['user_kategori']) ?>.php" 
           class="btn btn-<?= $_GLOBAL['user_kategori'] === 'Cutting' ? 'danger' : ($_GLOBAL['user_kategori'] === 'Bulking' ? 'success' : 'info') ?> w-100">
            <i class="fas fa-door-open me-2"></i> Masuk ke Komunitas <?= $_GLOBAL['user_kategori'] ?>
        </a>
    </div>
<?php endif; ?>

        <!-- Pilih Kategori — Visual Card -->
        <div class="card">
            <div class="card-header bg-light">
                <h5>🎯 Pilih Kategori Komunitas</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    Kategori ini menentukan komunitas eksklusif yang bisa Anda akses.  
                    Anda bisa menggantinya kapan saja.
                </p>

                <form method="POST" id="categoryForm">
                    <input type="hidden" name="action" value="update_kategori">
                    <input type="hidden" name="kategori" id="selectedCategory" value="<?= htmlspecialchars($_GLOBAL['user_kategori'] ?: '') ?>">

                    <div class="row g-3">
                        <!-- Card: Cutting -->
                        <div class="col-md-4">
                            <div class="category-card card h-100 <?= $_GLOBAL['user_kategori'] === 'Cutting' ? 'selected' : '' ?>" 
                                 data-category="Cutting" onclick="selectCategory('Cutting')">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <span class="badge bg-danger">🔥</span>
                                    </div>
                                    <h5 class="card-title">Cutting</h5>
                                    <p class="card-text small">
                                        Turunkan lemak tubuh dengan defisit kalori & HIIT.
                                    </p>
                                    <?php if ($_GLOBAL['user_kategori'] === 'Cutting'): ?>
                                        <span class="badge bg-success mt-2">✓ Terpilih</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Bulking -->
                        <div class="col-md-4">
                            <div class="category-card card h-100 <?= $_GLOBAL['user_kategori'] === 'Bulking' ? 'selected' : '' ?>" 
                                 data-category="Bulking" onclick="selectCategory('Bulking')">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <span class="badge bg-success">💪</span>
                                    </div>
                                    <h5 class="card-title">Bulking</h5>
                                    <p class="card-text small">
                                        Naikkan massa otot dengan surplus kalori & latihan beban.
                                    </p>
                                    <?php if ($_GLOBAL['user_kategori'] === 'Bulking'): ?>
                                        <span class="badge bg-success mt-2">✓ Terpilih</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Maintenance -->
                        <div class="col-md-4">
                            <div class="category-card card h-100 <?= $_GLOBAL['user_kategori'] === 'Maintenance' ? 'selected' : '' ?>" 
                                 data-category="Maintenance" onclick="selectCategory('Maintenance')">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <span class="badge bg-info">⚖️</span>
                                    </div>
                                    <h5 class="card-title">Maintenance</h5>
                                    <p class="card-text small">
                                        Pertahankan berat & bentuk tubuh saat ini.
                                    </p>
                                    <?php if ($_GLOBAL['user_kategori'] === 'Maintenance'): ?>
                                        <span class="badge bg-success mt-2">✓ Terpilih</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <button type="submit" class="btn btn-primary btn-lg px-5" id="saveBtn" disabled>
                            💾 Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentSelection = '<?= htmlspecialchars($_GLOBAL['user_kategori'] ?: '') ?>';

        function selectCategory(category) {
            // Reset semua card
            document.querySelectorAll('.category-card').forEach(card => {
                card.classList.remove('selected');
            });

            // Pilih card yang diklik
            const selectedCard = document.querySelector(`[data-category="${category}"]`);
            selectedCard.classList.add('selected');

            // Simpan ke hidden input
            document.getElementById('selectedCategory').value = category;
            currentSelection = category;

            // Aktifkan tombol
            document.getElementById('saveBtn').disabled = false;
        }

        // Jika sudah ada kategori terpilih, aktifkan tombol
        if (currentSelection) {
            document.getElementById('saveBtn').disabled = false;
        }
    </script>
</body>
</html>