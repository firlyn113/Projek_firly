<?php
$title = 'Komunitas Cutting — FitShare';
require_once '../includes/header.php';
require_once '../includes/init.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Enforce akses
requireCommunity('Cutting');

// Simpan postingan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_cutting'])) {
    $judul = trim($_POST['judul'] ?? '');
    $konten = trim($_POST['konten'] ?? '');

    if ($judul && $konten) {
        $stmt = $pdo->prepare("INSERT INTO diskusi (user_id, tipe, judul, konten) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_GLOBAL['user_id'], 'cutting', $judul, $konten]);
        $success = "✅ Postingan berhasil dikirim ke Komunitas Cutting!";
    } else {
        $error = "❌ Judul dan konten tidak boleh kosong.";
    }
}

// Ambil postingan cutting
$stmt = $pdo->query("
    SELECT d.*, u.username 
    FROM diskusi d 
    JOIN users u ON d.user_id = u.id 
    WHERE d.tipe = 'cutting' 
    ORDER BY d.created_at DESC
");
$posts = $stmt->fetchAll();
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>🔥 Komunitas Cutting</h1>
        <span class="badge bg-danger">Hanya untuk Cutting</span>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="alert alert-success">
        <p>Selamat datang di ruang eksklusif untuk teman-teman yang sedang dalam fase <strong>cutting</strong>!</p>
    </div>

    <!-- Form Posting -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>Buat Postingan Baru</h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <input type="text" name="judul" class="form-control" 
                           placeholder="Contoh: Minggu 3 - Turun 0.6kg!" required 
                           value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <textarea name="konten" class="form-control" rows="4" 
                              placeholder="Ceritakan: makanan, latihan, perasaan..." required><?= htmlspecialchars($_POST['konten'] ?? '') ?></textarea>
                </div>
                <button type="submit" name="post_cutting" class="btn btn-danger">📤 Kirim ke Komunitas Cutting</button>
            </form>
        </div>
    </div>

    <!-- Daftar Postingan -->
    <h4>Postingan Terbaru (<?= count($posts) ?>)</h4>
    <?php if (empty($posts)): ?>
        <div class="alert alert-light text-center">
            Belum ada postingan. Bagikan progresmu hari ini! 🏆
        </div>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ($posts as $post): ?>
                <div class="list-group-item">
                    <h5><?= htmlspecialchars($post['judul']) ?></h5>
                    <p><?= nl2br(htmlspecialchars($post['konten'])) ?></p>
                    <small class="text-muted">
                        Oleh <strong><?= htmlspecialchars($post['username']) ?></strong> • 
                        <?= date('d M Y H:i', strtotime($post['created_at'])) ?>
                    </small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>