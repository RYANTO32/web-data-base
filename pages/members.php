<?php
// pages/members.php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /touringfund/auth/login.php");
    exit;
}
require_once __DIR__ . '/../config/db.php';

$errors = [];

// create member entry (register ikut event)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $user_id = (int)$_POST['user_id'];
    $event_id = (int)$_POST['event_id'];
    $contribution = floatval($_POST['contribution'] ?: 0);
    $paid_status = $_POST['paid_status'] ?? 'belum';

    $stmt = $pdo->prepare("SELECT id FROM members WHERE user_id = ? AND event_id = ?");
    $stmt->execute([$user_id, $event_id]);
    if ($stmt->fetch()) {
        $errors[] = "User sudah terdaftar di event ini.";
    } else {
        $pdo->prepare("INSERT INTO members (user_id, event_id, contribution, paid_status) VALUES (?,?,?,?)")
            ->execute([$user_id, $event_id, $contribution, $paid_status]);
        header("Location: members.php?event=" . $event_id);
        exit;
    }
}

// toggle paid
if (isset($_GET['toggle_paid'])) {
    $id = (int)$_GET['toggle_paid'];
    $row = $pdo->query("SELECT paid_status FROM members WHERE id = $id")->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $new = $row['paid_status'] === 'lunas' ? 'belum' : 'lunas';
        $pdo->prepare("UPDATE members SET paid_status = ? WHERE id = ?")->execute([$new, $id]);
    }
    header("Location: members.php");
    exit;
}

// delete member
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM members WHERE id = ?")->execute([$id]);
    header("Location: members.php");
    exit;
}

// lists
$events = $pdo->query("SELECT id, name FROM events ORDER BY date DESC")->fetchAll(PDO::FETCH_ASSOC);
$users = $pdo->query("SELECT id, name FROM users ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$filterEvent = isset($_GET['event']) ? (int)$_GET['event'] : 0;
if ($filterEvent) {
    $stmt = $pdo->prepare("SELECT m.*, u.name AS user_name, e.name AS event_name 
                           FROM members m 
                           JOIN users u ON m.user_id=u.id 
                           JOIN events e ON m.event_id=e.id 
                           WHERE m.event_id = ? 
                           ORDER BY u.name");
    $stmt->execute([$filterEvent]);
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $members = $pdo->query("SELECT m.*, u.name AS user_name, e.name AS event_name 
                            FROM members m 
                            JOIN users u ON m.user_id=u.id 
                            JOIN events e ON m.event_id=e.id 
                            ORDER BY e.date DESC, u.name")->fetchAll(PDO::FETCH_ASSOC);
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php'; // navbar tetap ada
?>

<div class="container">
    <h2 class="page-title">Anggota / Keikutsertaan Event</h2>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e): ?>
                <p><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Form Daftar Anggota -->
    <div class="card">
        <h3 class="card-title">Daftarkan Anggota ke Event</h3>
        <form method="post" class="form-grid">
            <div>
                <label style="text-align:left; display:block;">User</label>
                <select name="user_id" required>
                    <option value="">-- Pilih User --</option>
                    <?php foreach ($users as $u): ?>
                        <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="text-align:left; display:block;">Event</label>
                <select name="event_id" required>
                    <option value="">-- Pilih Event --</option>
                    <?php foreach ($events as $ev): ?>
                        <option value="<?= $ev['id'] ?>"><?= htmlspecialchars($ev['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="text-align:left; display:block;">Contribution (Rp)</label>
                <input type="number" name="contribution" step="0.01" value="0">
            </div>
            <div>
                <label style="text-align:left; display:block;">Status Bayar</label>
                <select name="paid_status">
                    <option value="belum">Belum</option>
                    <option value="lunas">Lunas</option>
                </select>
            </div>
            <div class="full-width">
                <button type="submit" name="register" class="btn btn-primary">+ Daftarkan</button>
            </div>
        </form>
    </div>

    <!-- Daftar Keikutsertaan -->
    <div class="card">
        <div class="flex-between">
            <h3 class="card-title">
                Daftar Keikutsertaan 
                <?= $filterEvent ? " - " . htmlspecialchars($pdo->query("SELECT name FROM events WHERE id = $filterEvent")->fetchColumn()) : '' ?>
            </h3>
            <form method="get" class="filter-form">
                <label>Filter Event</label>
                <select name="event" onchange="this.form.submit()">
                    <option value="0">Semua Event</option>
                    <?php foreach ($events as $ev): ?>
                        <option value="<?= $ev['id'] ?>" <?= $filterEvent == $ev['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($ev['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>User</th>
                    <th>Contribution</th>
                    <th>Status Bayar</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($members): ?>
                <?php foreach ($members as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['event_name']) ?></td>
                        <td><?= htmlspecialchars($m['user_name']) ?></td>
                        <td>Rp <?= number_format($m['contribution'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge <?= $m['paid_status'] === 'lunas' ? 'badge-success' : 'badge-warning' ?>">
                                <?= htmlspecialchars($m['paid_status']) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="members.php?toggle_paid=<?= $m['id'] ?>" class="btn-sm btn-secondary">Toggle</a>
                            <a href="members.php?delete=<?= $m['id'] ?>" class="btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">Belum ada data keikutsertaan</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
