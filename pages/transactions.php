<?php
// pages/transactions.php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /touringfund/auth/login.php");
    exit;
}
require_once __DIR__ . '/../config/db.php';

$errors = [];

// CREATE transaksi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $event_id = (int)$_POST['event_id'];
    $type = $_POST['type'] ?? '';
    $amount = floatval($_POST['amount'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $user_id = $_SESSION['user']['id'];

    if (!$type || $amount <= 0) {
        $errors[] = "Tipe & nominal wajib benar.";
    }

    if (empty($errors)) {
        $ins = $pdo->prepare("INSERT INTO transactions (event_id,type,amount,description,user_id) VALUES (?,?,?,?,?)");
        $ins->execute([$event_id, $type, $amount, $description, $user_id]);
        header("Location: transactions.php");
        exit;
    }
}

// DELETE transaksi
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM transactions WHERE id = ?")->execute([$id]);
    header("Location: transactions.php");
    exit;
}

// List events untuk dropdown
$events = $pdo->query("SELECT id,name FROM events ORDER BY date DESC")->fetchAll(PDO::FETCH_ASSOC);

// List semua transaksi
$transactions = $pdo->query("
    SELECT t.*, e.name as event_name, u.name as user_name
    FROM transactions t
    LEFT JOIN events e ON t.event_id = e.id
    LEFT JOIN users u ON t.user_id = u.id
    ORDER BY t.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container">
    <h2>Keuangan</h2>

    <?php if ($errors): ?>
        <?php foreach ($errors as $e): ?>
            <div class="alert"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="panel">
        <h3>Tambah Transaksi</h3>
        <form method="post" class="form">
            <input type="hidden" name="action" value="create">

            <label for="event_id">Event (opsional)</label>
            <select name="event_id" id="event_id">
                <option value="0">-- Umum / Tidak terkait event --</option>
                <?php foreach ($events as $ev): ?>
                    <option value="<?= $ev['id'] ?>"><?= htmlspecialchars($ev['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="type">Tipe</label>
            <select name="type" id="type" required>
                <option value="pemasukan">Pemasukan</option>
                <option value="pengeluaran">Pengeluaran</option>
            </select>

            <label for="amount">Jumlah (Rp)</label>
            <input type="number" name="amount" id="amount" step="0.01" required>

            <label for="description">Deskripsi</label>
            <input type="text" name="description" id="description">

            <button type="submit" class="btn">Simpan</button>
        </form>
    </div>

    <div class="panel mt-3">
        <h3>Riwayat Transaksi</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Event</th>
                    <th>Tipe</th>
                    <th>Nominal</th>
                    <th>Oleh</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($transactions) > 0): ?>
                <?php foreach ($transactions as $tr): ?>
                    <tr>
                        <td><?= htmlspecialchars($tr['created_at']) ?></td>
                        <td><?= htmlspecialchars($tr['event_name'] ?: 'Umum') ?></td>
                        <td>
                            <span class="<?= $tr['type'] === 'pemasukan' ? 'text-success' : 'text-danger' ?>">
                                <?= ucfirst(htmlspecialchars($tr['type'])) ?>
                            </span>
                        </td>
                        <td>Rp <?= number_format($tr['amount'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($tr['user_name']) ?></td>
                        <td><?= htmlspecialchars($tr['description']) ?></td>
                        <td>
                            <a href="transactions.php?delete=<?= $tr['id'] ?>" 
                               class="btn-sm btn-danger" 
                               onclick="return confirm('Hapus transaksi ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" style="text-align:left;">Belum ada transaksi.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
/* General Layout */
.container { max-width: 1000px; margin: 20px auto; padding: 0 15px; }
h2 { margin-bottom: 20px; }

/* Panel box */
.panel {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}
.panel h3 { margin-bottom: 15px; }

/* Form */
.form label { display: block; margin: 8px 0 4px; }
.form input, .form select {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-bottom: 12px;
}
.form .btn {
    background: #1e40af;
    color: #fff;
    border: none;
    padding: 8px 14px;
    border-radius: 6px;
    cursor: pointer;
}
.form .btn:hover { background: #1c3d99; }

/* Alerts */
.alert {
    padding: 10px;
    border: 1px solid #e53e3e;
    background: #fed7d7;
    color: #b91c1c;
    border-radius: 6px;
    margin-bottom: 15px;
}

/* Table */
.table {
    width: 100%;
    border-collapse: collapse;
}
.table th, .table td {
    padding: 10px;
    border-bottom: 1px solid #eee;
    text-align: left;
}
.table th { background: #f8f9fa; }
.table tr:hover { background: #f1f5f9; }

/* Buttons kecil */
.btn-sm {
    padding: 4px 8px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 0.85rem;
}
.btn-danger { background: #dc2626; color: #fff; }
.btn-danger:hover { background: #b91c1c; }

/* Text warna */
.text-success { color: #16a34a; font-weight: 500; }
.text-danger { color: #dc2626; font-weight: 500; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
