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

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar-user.php';
?>

<div class="container">
    <h2 class="page-title">Profil Tamu</h2>

    <div class="card">
        <div class="form-group">
            <label>Nama</label>
            <input type="text" value="<?= htmlspecialchars($user['name']) ?>" disabled>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
        </div>

        <div class="form-group">
            <label>Role</label>
            <input type="text" value="Tamu" disabled>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
