<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "pemesanan_makanan";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage() . "<br><small>Pastikan database 'pemesanan_makanan' sudah dibuat. Import file <code>database/pemesanan_makanan.sql</code> melalui phpMyAdmin.</small>");
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function init_input($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function is_customer() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function require_admin() {
    if (!is_admin()) {
        header("Location: ../login.php");
        exit;
    }
}

function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function get_cart_count($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(ci.qty), 0) FROM cart_items ci JOIN cart c ON ci.cart_id = c.id WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    return (int) $stmt->fetchColumn();
}

function get_cart_id($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT id FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $cart = $stmt->fetch();
    if (!$cart) {
        $pdo->prepare("INSERT INTO cart (user_id) VALUES (?)")->execute([$user_id]);
        return $pdo->lastInsertId();
    }
    return $cart['id'];
}

function status_badge_class($status) {
    return match ($status) {
        'Menunggu' => 'bg-warning text-dark',
        'Diproses' => 'bg-info text-dark',
        'Dikirim' => 'bg-primary',
        'Selesai' => 'bg-success',
        'Dibatalkan' => 'bg-danger',
        default => 'bg-secondary',
    };
}

function upload_food_image($file, $target_dir = null) {
    if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return false;
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        return false;
    }

    $target_dir = $target_dir ?? __DIR__ . '/../assets/images/foods/';
    $safe_name = time() . '_' . uniqid() . '.' . $ext;

    if (move_uploaded_file($file['tmp_name'], $target_dir . $safe_name)) {
        return $safe_name;
    }

    return false;
}
?>
