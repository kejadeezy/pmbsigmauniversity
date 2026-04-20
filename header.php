<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$isLanding  = $current_page === 'landing.php';
$isLogin    = $current_page === 'login.php';
$isRegister = $current_page === 'register.php';

$logo_link = !empty($_SESSION['sesi']) ? '../user/index.php' : '/webusk/landing.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGMA SPMB | <?= $header ?? '' ?></title>

    <link rel="icon" type="image/png" href="/webusk/images/SIGMA.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link href="/webusk/styles/header.css" rel="stylesheet">
    <link href="/webusk/styles/register.css" rel="stylesheet">
    <link href="/webusk/styles/login.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-sigma sticky-top <?= !$isLanding ? 'nav-other-page' : '' ?>">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="<?= $logo_link ?>">
            <img src="/webusk/images/SIGMA.png" alt="SIGMA Logo" class="brand-logo">
            <span class="brand-text ms-2 d-none d-sm-block fw-semibold">Universitas Sigma</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-lg-1">

            <?php if ($isLanding): ?>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang"><i class="bi bi-info-circle me-1"></i>Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#jalur"><i class="bi bi-diagram-3 me-1"></i>Jalur Pendaftaran</a>
                </li>

            <?php elseif (!empty($_SESSION['sesi'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="../user/pendaftaran.php"><i class="bi bi-pencil-square me-1"></i>Pendaftaran</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../user/status.php"><i class="bi bi-ui-checks-grid me-1"></i>Status</a>
                </li>
            <?php endif; ?>

            </ul>

            <div class="d-flex align-items-center gap-2">
            <?php if ($isLogin): ?>
                <a href="/webusk/auth/register.php" class="btn btn-auth btn-daftar">Daftar Akun</a>

            <?php elseif ($isRegister): ?>
                <a href="/webusk/auth/login.php" class="btn btn-auth btn-login-outline">Masuk</a>

            <?php elseif (empty($_SESSION['sesi'])): ?>
                <a href="/webusk/auth/login.php" class="btn btn-auth btn-login-outline">Masuk</a>
                <a href="/webusk/auth/register.php" class="btn btn-auth btn-daftar">Daftar Akun</a>

            <?php else: ?>
                <div class="user-badge d-none d-lg-flex align-items-center me-2">
                    <div class="user-avatar bg-light-cyan text-cyan">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <span class="user-info ms-2">
                        <?= htmlspecialchars($_SESSION['nama']) ?>
                    </span>
                </div>
                <a href="/webusk/auth/logout.php" class="btn btn-auth btn-logout">Logout</a>
            <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<script>
    window.addEventListener('scroll', function() {
        var navbar = document.querySelector('.navbar-sigma');
        if (window.scrollY > 20) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
</script>