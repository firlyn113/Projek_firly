<?php
// includes/header.php
require_once 'init.php'; // pastikan init.php sudah di-include
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'FitShare - Panduan Gaya Hidup Sehat' ?></title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">FitShare</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">🏠 Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="roadmap.php">🗺️ Roadmap</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="exercises.php">🏋️ Latihan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="nutrition.php">🥗 Nutrisi</a>
                </li>
                
                <!-- Dropdown Komunitas -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="communityDropdown" role="button" data-bs-toggle="dropdown">
                        💬 Komunitas
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="community/umum.php">
                            <i class="fas fa-globe me-2"></i> Umum
                        </a></li>
                        <?php if ($_GLOBAL['is_logged_in']): ?>
                            <?php if ($_GLOBAL['user_kategori'] === 'Cutting' || $_GLOBAL['user_role'] === 'admin'): ?>
                                <li><a class="dropdown-item" href="community/cutting.php">
                                    <i class="fas fa-fire me-2 text-danger"></i> Cutting
                                </a></li>
                            <?php endif; ?>
                            <?php if ($_GLOBAL['user_kategori'] === 'Bulking' || $_GLOBAL['user_role'] === 'admin'): ?>
                                <li><a class="dropdown-item" href="community/bulking.php">
                                    <i class="fas fa-dumbbell me-2 text-success"></i> Bulking
                                </a></li>
                            <?php endif; ?>
                            <?php if ($_GLOBAL['user_kategori'] === 'Maintenance' || $_GLOBAL['user_role'] === 'admin'): ?>
                                <li><a class="dropdown-item" href="community/umum.php">
                                    <i class="fas fa-balance-scale me-2 text-info"></i> Maintenance
                                </a></li>
                            <?php endif; ?>
                        <?php else: ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><span class="dropdown-item text-muted small">
                                <i class="fas fa-lock me-1"></i> Login dulu untuk akses eksklusif
                            </span></li>
                        <?php endif; ?>
                    </ul>
                </li>

                <!-- Dropdown Akun -->
                <?php if ($_GLOBAL['is_logged_in']): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> 
                            <?= htmlspecialchars($_GLOBAL['username']) ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="user/profile.php">
                                <i class="fas fa-user me-2"></i> Profil
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="user/logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i> Keluar
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="user/login.php">🔑 Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>