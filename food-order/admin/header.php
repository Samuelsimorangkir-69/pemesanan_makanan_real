<?php
require_once __DIR__ . '/../config/database.php';
require_admin();

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DelishOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse px-0 position-fixed">
            <div class="position-sticky pt-3">
                <h4 class="text-center fw-bold py-3 text-primary-custom"><i class="fa-solid fa-gauge me-2"></i>Delish Admin</h4>
                <hr class="mx-3 text-muted">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="index.php">
                            <i class="fa-solid fa-chart-pie me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'kategori.php' ? 'active' : '' ?>" href="kategori.php">
                            <i class="fa-solid fa-list me-2"></i> Kelola Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'menu.php' ? 'active' : '' ?>" href="menu.php">
                            <i class="fa-solid fa-bowl-rice me-2"></i> Kelola Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'pesanan.php' ? 'active' : '' ?>" href="pesanan.php">
                            <i class="fa-solid fa-cart-shopping me-2"></i> Kelola Pesanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'user.php' ? 'active' : '' ?>" href="user.php">
                            <i class="fa-solid fa-users me-2"></i> Kelola User
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link" href="../index.php"><i class="fa-solid fa-house me-2"></i> Lihat Website</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </nav>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4 admin-main">
