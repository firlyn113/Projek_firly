<?php
$title = 'Daftar — FitShare';
require_once '../includes/db.php';

$error = '';
$success = '';
$username = '';
$kategori = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $kategori = $_POST['kategori'] ?? '';

    // Validasi
    if (!$username || !$password || $password !== $confirm) {
        $error = "Pastikan username dan password valid, serta konfirmasi cocok.";
    } else {
        // Validasi kategori: hanya nilai yang diizinkan
        $allowed = ['', 'Cutting', 'Bulking', 'Maintenance'];
        if (!in_array($kategori, $allowed)) {
            $error = "Kategori tidak valid.";
        } else {
            try {
                $hashed = password_hash($password, PASSWORD_BCRYPT);
                // Simpan kategori (NULL jika kosong)
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role, kategori_akun) VALUES (?, ?, 'user', ?)");
                $stmt->execute([$username, $hashed, $kategori ?: null]);
                
                $user_id = $pdo->lastInsertId();
                $success = "Akun berhasil dibuat!";
                
                // ✅ Auto-login setelah daftar
                session_start();
                $_SESSION['user_id'] = $user_id;
                
                // Redirect berdasarkan pilihan kategori
                if ($kategori) {
                    // Langsung ke komunitas sesuai kategori
                    $redirect_map = [
                        'Cutting' => '/Projek_firly/community/cutting.php',
                        'Bulking' => '/Projek_firly/community/bulking.php',
                        'Maintenance' => '/Projek_firly/community/umum.php'
                    ];
                    $target = $redirect_map[$kategori] ?? '/Projek_firly/index.php';
                    header("Location: $target");
                    exit;
                } else {
                    // Belum pilih kategori → arahkan ke profil
                    header('Location: /Projek_firly/user/profile.php?welcome=1');
                    exit;
                }
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $error = "Username sudah digunakan.";
                } else {
                    $error = "Terjadi kesalahan. Coba lagi.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .category-option {
            cursor: pointer;
            transition: all 0.2s;
        }
        .category-option:hover {
            transform: scale(1.02);
        }
        .category-selected {
            border-color: #4361ee !important;
            background-color: rgba(67, 97, 238, 0.05) !important;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container" style="max-width: 500px; margin-top: 60px;">
        <div class="card shadow">
            <div class="card-header text-center bg-success text-white">
                <h4>📝 Daftar Akun FitShare</h4>
                <p class="mb-0">Mulai perjalanan sehat Anda hari ini</p>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php else: ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" 
                                   value="<?= htmlspecialchars($username) ?>" required>
                            <small class="text-muted">Hanya huruf, angka, dan _</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="confirm" class="form-control" required>
                        </div>

                        <!-- Pilih Kategori (Opsional tapi Direkomendasikan) -->
                        <div class="mb-4">
                            <label class="form-label">🎯 Pilih Kategori Tujuan (Opsional)</label>
                            <p class="text-muted small mb-2">
                                Ini menentukan komunitas eksklusif yang bisa Anda akses nanti.
                                Anda bisa mengubahnya kapan saja di profil.
                            </p>

                            <input type="hidden" name="kategori" id="kategoriInput" value="<?= htmlspecialchars($kategori) ?>">

                            <div class="row g-2">
                                <!-- Cutting -->
                                <div class="col-12 col-md-4">
                                    <div class="card category-option text-center h-100 <?= $kategori === 'Cutting' ? 'category-selected border-primary' : 'border' ?>" 
                                         onclick="selectCategory('Cutting')">
                                        <div class="card-body">
                                            <span class="badge bg-danger mb-2">🔥</span>
                                            <h6 class="card-title mb-1">Cutting</h6>
                                            <small class="text-muted">Turunkan lemak</small>
                                            <?php if ($kategori === 'Cutting'): ?>
                                                <div class="mt-2"><i class="fas fa-check text-primary"></i></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bulking -->
                                <div class="col-12 col-md-4">
                                    <div class="card category-option text-center h-100 <?= $kategori === 'Bulking' ? 'category-selected border-primary' : 'border' ?>" 
                                         onclick="selectCategory('Bulking')">
                                        <div class="card-body">
                                            <span class="badge bg-success mb-2">💪</span>
                                            <h6 class="card-title mb-1">Bulking</h6>
                                            <small class="text-muted">Naikkan massa</small>
                                            <?php if ($kategori === 'Bulking'): ?>
                                                <div class="mt-2"><i class="fas fa-check text-primary"></i></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Maintenance -->
                                <div class="col-12 col-md-4">
                                    <div class="card category-option text-center h-100 <?= $kategori === 'Maintenance' ? 'category-selected border-primary' : 'border' ?>" 
                                         onclick="selectCategory('Maintenance')">
                                        <div class="card-body">
                                            <span class="badge bg-info mb-2">⚖️</span>
                                            <h6 class="card-title mb-1">Maintenance</h6>
                                            <small class="text-muted">Pertahankan</small>
                                            <?php if ($kategori === 'Maintenance'): ?>
                                                <div class="mt-2"><i class="fas fa-check text-primary"></i></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-2">
                                <small class="text-muted">Klik untuk memilih (opsional)</small>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100">✅ Daftar Sekarang</button>
                        <p class="text-center mt-3">
                            Sudah punya akun? <a href="login.php">Login di sini</a>
                        </p>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectCategory(kategori) {
            // Reset semua card
            document.querySelectorAll('.category-option').forEach(el => {
                el.classList.remove('category-selected', 'border-primary');
                el.classList.add('border');
            });

            // Pilih card yang diklik
            const selectedCard = document.querySelector(`[onclick="selectCategory('${kategori}')"]`);
            selectedCard.classList.add('category-selected', 'border-primary');

            // Set hidden input
            document.getElementById('kategoriInput').value = kategori;
        }

        // Jika ada kategori dari POST (misal error), aktifkan card-nya
        document.addEventListener('DOMContentLoaded', () => {
            const kategori = '<?= $kategori ?>';
            if (kategori) {
                selectCategory(kategori);
            }
        });
    </script>
</body>
</html>