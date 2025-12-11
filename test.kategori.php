<?php
require_once 'includes/init.php';

echo "<h1>Test Kategori User</h1>";
echo "<pre>";

echo "=== SESSION DATA ===\n";
print_r($_SESSION);

echo "\n=== GLOBAL DATA ===\n";
print_r($_GLOBAL);

echo "\n=== DATABASE CHECK ===\n";
require_once 'includes/db.php';
$stmt = $pdo->prepare("SELECT id, username, kategori_akun, LENGTH(kategori_akun) as len FROM users WHERE id = ?");
$stmt->execute([$_GLOBAL['user_id']]);
$user_db = $stmt->fetch();

echo "Database result:\n";
print_r($user_db);

echo "\n=== KATEGORI ANALYSIS ===\n";
echo "Database kategori_akun: '" . ($user_db['kategori_akun'] ?? 'NULL') . "'\n";
echo "Length: " . ($user_db['len'] ?? 0) . "\n";
echo "Trimmed: '" . trim($user_db['kategori_akun'] ?? '') . "'\n";
echo "Global kategori: '" . ($_GLOBAL['user_kategori'] ?? 'NULL') . "'\n";

// Test file existence
$kategori_lower = strtolower($_GLOBAL['user_kategori'] ?? '');
$files = ['cutting.php', 'bulking.php', 'maintenance.php'];
foreach ($files as $file) {
    $exists = file_exists("community/$file") ? 'EXISTS' : 'NOT FOUND';
    echo "$file: $exists\n";
}

echo "</pre>";

// Link untuk testing
if ($_GLOBAL['is_logged_in'] && !empty($_GLOBAL['user_kategori'])) {
    $file = "community/" . strtolower($_GLOBAL['user_kategori']) . ".php";
    echo "<a href='$file' class='btn btn-primary'>Test Akses Komunitas</a>";
}
?>