<?php
include 'header.php';

if (isset($_POST['submit_edit'])) {
    $id = (int) $_POST['id'];
    $nama = init_input($_POST['nama']);
    $email = init_input($_POST['email']);
    $role = init_input($_POST['role']);

    $check = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $check->execute([$email, $id]);
    if ($check->rowCount() > 0) {
        echo "<script>alert('Email sudah digunakan user lain!'); window.location='user.php';</script>";
        exit;
    }

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE users SET nama = ?, email = ?, password = ?, role = ? WHERE id = ?");
        $stmt->execute([$nama, $email, $password, $role, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET nama = ?, email = ?, role = ? WHERE id = ?");
        $stmt->execute([$nama, $email, $role, $id]);
    }

    echo "<script>alert('User berhasil diupdate!'); window.location='user.php';</script>";
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    if ($id == $_SESSION['user_id']) {
        echo "<script>alert('Tidak bisa menghapus akun sendiri!'); window.location='user.php';</script>";
        exit;
    }

    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    echo "<script>alert('User berhasil dihapus!'); window.location='user.php';</script>";
    exit;
}

$users = $pdo->query("SELECT u.*, COUNT(o.id) as total_pesanan FROM users u LEFT JOIN orders o ON u.id = o.user_id GROUP BY u.id ORDER BY u.id")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Kelola Pengguna</h2>
</div>

<div class="card border-0 shadow-sm p-4 rounded-4">
    <div class="table-responsive">
        <table class="table table-striped datatable align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Total Pesanan</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td class="fw-bold"><?= htmlspecialchars($u['nama']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-success' ?>">
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td><?= $u['total_pesanan'] ?> pesanan</td>
                    <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $u['id'] ?>">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <a href="user.php?delete=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus user ini?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>

                <div class="modal fade" id="modalEdit<?= $u['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="" method="POST" class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Edit User</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <div class="mb-3">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($u['nama']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($u['email']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label>Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                                    <input type="password" name="password" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label>Role</label>
                                    <select name="role" class="form-select" required>
                                        <option value="customer" <?= $u['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                                        <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="submit_edit" class="btn btn-primary-custom px-4">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
