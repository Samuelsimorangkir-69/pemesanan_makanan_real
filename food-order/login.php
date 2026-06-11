<?php
include 'includes/header.php';
include 'includes/navbar.php';

if (is_logged_in()) {
    header("Location: " . (is_admin() ? 'admin/index.php' : 'index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = init_input($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin/index.php");
        } else {
            get_cart_id($pdo, $user['id']);
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-utensils fa-2x text-primary-custom mb-2"></i>
                    <h3 class="fw-bold">Masuk ke Akun</h3>
                    <p class="text-muted small">Selamat datang kembali di DelishOrder</p>
                </div>
                <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 rounded-pill py-2 mt-3">Masuk</button>
                </form>
                <p class="text-center mt-4 mb-0 text-muted">
                    Belum punya akun? <a href="register.php" class="text-primary-custom fw-bold text-decoration-none">Daftar di sini</a>
                </p>
                <hr>
                <p class="text-center text-muted small mb-0">
                    Admin: admin@delishorder.com / admin123
                </p>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
