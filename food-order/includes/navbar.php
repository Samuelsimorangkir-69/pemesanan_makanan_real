<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary-custom fs-3" href="index.php">
            <i class="fa-solid fa-utensils me-2"></i>DelishOrder
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="menu.php">Menu</a></li>
                <?php if (is_customer()): ?>
                    <li class="nav-item">
                        <a class="nav-link px-3 position-relative" href="keranjang.php" title="Keranjang">
                            <i class="fa-solid fa-shopping-cart fs-5"></i>
                            <?php $cart_count = get_cart_count($pdo, $_SESSION['user_id']); ?>
                            <?php if ($cart_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge">
                                <?= $cart_count ?>
                            </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link px-3" href="riwayat.php">Riwayat</a></li>
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user-circle me-1"></i><?= htmlspecialchars($_SESSION['nama']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="riwayat.php"><i class="fa-solid fa-clock-rotate-left me-2"></i>Riwayat Pesanan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Keluar</a></li>
                        </ul>
                    </li>
                <?php elseif (is_admin()): ?>
                    <li class="nav-item ms-2"><a class="btn btn-outline-primary btn-sm rounded-pill px-4" href="admin/index.php"><i class="fa-solid fa-gauge me-1"></i>Admin Panel</a></li>
                    <li class="nav-item ms-2"><a class="btn btn-outline-danger btn-sm rounded-pill px-4" href="logout.php">Keluar</a></li>
                <?php else: ?>
                    <li class="nav-item ms-2"><a class="nav-link" href="login.php">Masuk</a></li>
                    <li class="nav-item ms-2"><a class="btn btn-primary-custom rounded-pill px-4" href="register.php">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
