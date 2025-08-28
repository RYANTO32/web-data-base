<?php
// pages/events.php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /touringfund/auth/login.php");
    exit;
}
require_once __DIR__ . '/../config/db.php';

$errors = [];

// Create event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'create') {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $date = $_POST['date'];
    $description = trim($_POST['description']);
    $estimated_cost = floatval($_POST['estimated_cost'] ?: 0);
    $created_by = $_SESSION['user']['id'];

    if (!$name || !$date) $errors[] = "Nama & tanggal event wajib diisi.";

    if (!$errors) {
        $ins = $pdo->prepare("INSERT INTO events (name,location,date,description,estimated_cost,created_by) VALUES (?,?,?,?,?,?)");
        $ins->execute([$name,$location,$date,$description,$estimated_cost,$created_by]);
        header("Location: events.php");
        exit;
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM events WHERE id = ?")->execute([$id]);
    header("Location: events.php");
    exit;
}

// Edit (load)
$edit_event = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$id]);
    $edit_event = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'update') {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $date = $_POST['date'];
    $description = trim($_POST['description']);
    $estimated_cost = floatval($_POST['estimated_cost'] ?: 0);

    $pdo->prepare("UPDATE events SET name=?,location=?,date=?,description=?,estimated_cost=? WHERE id=?")
        ->execute([$name,$location,$date,$description,$estimated_cost,$id]);

    header("Location: events.php");
    exit;
}

// list events
$events = $pdo->query("SELECT e.*, u.name as creator 
                       FROM events e 
                       LEFT JOIN users u ON e.created_by=u.id 
                       ORDER BY date DESC")->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<style>
    .panel {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 30px;
        background: #fff;
    }
    .panel-title {
        margin-bottom: 15px;
        border-bottom: 2px solid #eee;
        padding-bottom: 8px;
        font-size: 18px;
        font-weight: 600;
        color: #333;
    }
    .section-title {
        font-size: 20px;
        font-weight: 600;
        margin: 25px 0 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid #ddd; /* border bawah elegan */
        color: #222;
    }
    .table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
    }
    .table th, .table td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
    }
    .table th {
        background: #f7f7f7;
        font-weight: 600;
        text-align: left;
    }
    .table-striped tbody tr:nth-child(even) {
        background: #fafafa;
    }
    .btn {
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 14px;
        text-decoration: none;
    }
    .btn-primary { background: #007bff; color: #fff; }
    .btn-warning { background: #ffc107; color: #000; }
    .btn-danger  { background: #dc3545; color: #fff; }
    .btn-secondary { background: #6c757d; color: #fff; }
</style>

<div class="container">
    <h2 class="page-title">Manajemen Event</h2>

    <?php if($errors): ?>
        <?php foreach($errors as $e): ?>
            <div class="alert alert-danger"><?=htmlspecialchars($e)?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="panel">
        <h3 class="panel-title"><?= $edit_event ? "Edit Event" : "Buat Event Baru" ?></h3>
        <form method="post" class="form-styled">
            <input type="hidden" name="action" value="<?= $edit_event ? 'update' : 'create' ?>">
            <?php if($edit_event): ?>
                <input type="hidden" name="id" value="<?= $edit_event['id'] ?>">
            <?php endif; ?>

            <label>Nama Event</label>
            <input type="text" name="name" required 
                   value="<?= $edit_event ? htmlspecialchars($edit_event['name']) : '' ?>">

            <label>Lokasi</label>
            <input type="text" name="location" 
                   value="<?= $edit_event ? htmlspecialchars($edit_event['location']) : '' ?>">

            <label>Tanggal</label>
            <input type="date" name="date" required 
                   value="<?= $edit_event ? $edit_event['date'] : '' ?>">

            <label>Estimasi Biaya (Rp)</label>
            <input type="number" name="estimated_cost" step="0.01" 
                   value="<?= $edit_event ? $edit_event['estimated_cost'] : '0' ?>">

            <label>Deskripsi</label>
            <textarea name="description"><?= $edit_event ? htmlspecialchars($edit_event['description']) : '' ?></textarea>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= $edit_event ? 'Update' : 'Buat Event' ?>
                </button>
                <?php if($edit_event): ?>
                    <a class="btn btn-secondary" href="events.php">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <h3 class="section-title">Daftar Event</h3>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Estimasi</th>
                    <th>Pembuat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if($events): ?>
                <?php foreach($events as $ev): ?>
                    <tr>
                        <td><?=htmlspecialchars($ev['name'])?></td>
                        <td><?=htmlspecialchars($ev['date'])?></td>
                        <td><?=htmlspecialchars($ev['location'])?></td>
                        <td>Rp <?=number_format($ev['estimated_cost'],0,',','.')?></td>
                        <td><?=htmlspecialchars($ev['creator'])?></td>
                        <td class="text-center">
                            <a href="events.php?edit=<?=$ev['id']?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="events.php?delete=<?=$ev['id']?>" 
                               onclick="return confirm('Hapus event ini?')" 
                               class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">Belum ada event</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
