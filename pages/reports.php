<?php
// pages/reports.php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /touringfund/auth/login.php");
    exit;
}
require_once __DIR__ . '/../config/db.php';

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=report_transactions.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID','Tanggal','Tipe','Jumlah','Event','User','Deskripsi']);
    $rows = $pdo->query("SELECT t.*, e.name as event_name, u.name as user_name 
                         FROM transactions t 
                         LEFT JOIN events e ON t.event_id=e.id 
                         LEFT JOIN users u ON t.user_id=u.id 
                         ORDER BY t.created_at DESC");
    while ($r = $rows->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, [
            $r['id'],
            $r['created_at'],
            ucfirst($r['type']),
            $r['amount'],
            $r['event_name'],
            $r['user_name'],
            $r['description']
        ]);
    }
    exit;
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

// summary
$inc = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM transactions WHERE type='pemasukan'")->fetchColumn();
$out = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM transactions WHERE type='pengeluaran'")->fetchColumn();
$saldo = $inc - $out;

// transactions
$transactions = $pdo->query("SELECT t.*, e.name as event_name, u.name as user_name 
                             FROM transactions t 
                             LEFT JOIN events e ON t.event_id=e.id 
                             LEFT JOIN users u ON t.user_id=u.id 
                             ORDER BY t.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container">
    <h2>Laporan Keuangan</h2>

    <!-- Ringkasan -->
    <div class="card" style="margin-bottom:20px;">
        <h3>Ringkasan</h3>
        <p><strong>Total Pemasukan:</strong> Rp <?= number_format($inc,0,',','.') ?></p>
        <p><strong>Total Pengeluaran:</strong> Rp <?= number_format($out,0,',','.') ?></p>
        <p><strong>Saldo Akhir:</strong> Rp <?= number_format($saldo,0,',','.') ?></p>
        <a class="btn" href="reports.php?export=csv">⬇️ Export CSV Transaksi</a>
    </div>

    <!-- Detail Transaksi -->
    <div class="card">
        <h3>Detail Transaksi</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Event</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th>User</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $tr): ?>
                    <tr>
                        <td><?= htmlspecialchars($tr['created_at']) ?></td>
                        <td><?= htmlspecialchars($tr['event_name'] ?: 'Umum') ?></td>
                        <td><?= ucfirst(htmlspecialchars($tr['type'])) ?></td>
                        <td>Rp <?= number_format($tr['amount'],0,',','.') ?></td>
                        <td><?= htmlspecialchars($tr['user_name']) ?></td>
                        <td><?= htmlspecialchars($tr['description']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$transactions): ?>
                    <tr><td colspan="6">Belum ada transaksi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
