<?php
// includes/init.php — VERSI PERBAIKAN
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_GLOBAL['is_logged_in'] = false;
$_GLOBAL['user_id'] = null;
$_GLOBAL['user_role'] = 'guest';
$_GLOBAL['user_kategori'] = null;

if (isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id'])) {
    require_once __DIR__ . '/db.php';
    
    try {
        $stmt = $pdo->prepare("SELECT id, username, role, kategori_akun FROM users WHERE id = ?");
        $stmt->execute([(int)$_SESSION['user_id']]);
        $user = $stmt->fetch();

        if ($user) {
            $_GLOBAL['is_logged_in'] = true;
            $_GLOBAL['user_id'] = (int)$user['id'];
            $_GLOBAL['username'] = $user['username'];
            $_GLOBAL['user_role'] = $user['role'];
            $_GLOBAL['user_kategori'] = $user['kategori_akun'];
        } else {
            // Bersihkan sesi invalid
            unset($_SESSION['user_id']);
        }
    } catch (Exception $e) {
        error_log("Init error: " . $e->getMessage());
        unset($_SESSION['user_id']);
    }
}
?>