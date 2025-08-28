<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /touringfund/auth/login.php");
    exit;
}
require_once __DIR__ . '/../../config/db.php';

// Ambil data user login
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user']['id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $user['password'];

    $update = $pdo->prepare("UPDATE users SET name = ?, password = ? WHERE id = ?");
    $update->execute([$name, $password, $user['id']]);

    $_SESSION['user']['name'] = $name;
    $success = "Profil berhasil diperbarui!";
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar-user.php';
?>

<div class="container">
    <h2 class="page-title">Profil Anggota</h2>

    <?php if (!empty($success)): ?>
        <div class="alert success"><?= $success ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>

            <div class="form-group">
                <label>Email (tidak bisa diubah)</label>
                <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
            </div>

            <div class="form-group">
                <label>Password Baru (kosongkan jika tidak diganti)</label>
                <input type="password" name="password">
            </div>

            <button type="submit" class="btn">Simpan Perubahan</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
