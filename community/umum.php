<?php
$title = 'Komunitas Umum — FitShare';
require_once '../includes/header.php';
require_once '../includes/init.php';
require_once '../includes/db.php';

// ✅ 1. Simpan postingan baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_umum']) && $_GLOBAL['is_logged_in']) {
    $judul = trim($_POST['judul'] ?? '');
    $konten = trim($_POST['konten'] ?? '');

    if ($judul && $konten) {
        $stmt = $pdo->prepare("INSERT INTO diskusi (user_id, tipe, judul, konten) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_GLOBAL['user_id'], 'umum', $judul, $konten]);
        $success = "✅ Postingan berhasil dikirim!";
    } else {
        $error = "❌ Judul dan konten tidak boleh kosong.";
    }
}

// ✅ 2. Ambil semua postingan umum
$stmt = $pdo->query("
    SELECT d.*, u.username 
    FROM diskusi d 
    JOIN users u ON d.user_id = u.id 
    WHERE d.tipe = 'umum' 
    ORDER BY d.created_at DESC
");
$posts = $stmt->fetchAll();
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>💬 Komunitas Umum</h1>
        <span class="badge bg-secondary">Terbuka untuk Semua</span>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <!-- Form Posting (hanya login) -->
    <?php if ($_GLOBAL['is_logged_in']): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5>Buat Postingan Baru</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <input type="text" name="judul" class="form-control" placeholder="Judul..." required value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <textarea name="konten" class="form-control" rows="3" placeholder="Ceritakan pengalamanmu..." required><?= htmlspecialchars($_POST['konten'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" name="post_umum" class="btn btn-primary">📤 Kirim ke Komunitas Umum</button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <p>🔑 <strong>Login dulu</strong> untuk bisa berdiskusi dan saling mendukung.</p>
            <a href="/fitshare/user/login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" class="btn btn-primary">Login Sekarang</a>
        </div>
    <?php endif; ?>

    <!-- Daftar Postingan Dinamis -->
    <h4>Postingan Terbaru (<?= count($posts) ?>)</h4>
    <?php if (empty($posts)): ?>
        <div class="alert alert-light text-center">
            Belum ada postingan. Jadilah yang pertama! 🌟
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