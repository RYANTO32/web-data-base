<?php
// user/events.php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /touringfund/auth/login.php");
    exit;
}
require_once __DIR__ . '/../config/db.php';

// list events
$events = $pdo->query("SELECT e.*, u.name as creator 
                       FROM events e 
                       LEFT JOIN users u ON e.created_by=u.id 
                       ORDER BY date DESC")->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar-user.php';
?>

<style>
    .section-title {
        font-size: 20px;
        font-weight: 600;
        margin: 25px 0 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid #ddd;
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
    .chart-container {
        margin: 30px 0;
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 6px 20px rgba(0,0,0,.05);
    }
</style>

<div class="container">
    <h2 class="page-title">Daftar Event</h2>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Estimasi</th>
                    <th>Pembuat</th>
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
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">Belum ada event</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h3 class="section-title">Grafik Pemasukan & Pengeluaran</h3>
    <div class="chart-container">
        <canvas id="financeChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('financeChart').getContext('2d');
    const financeChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [<?php foreach($events as $ev) { echo "'".htmlspecialchars($ev['name'])."',"; } ?>],
            datasets: [
                {
                    label: 'Estimasi Biaya',
                    data: [<?php foreach($events as $ev) { echo $ev['estimated_cost'].","; } ?>],
                    backgroundColor: 'rgba(220, 53, 69, 0.7)'
                },
                {
                    label: 'Pemasukan (contoh)',
                    data: [<?php foreach($events as $ev) { echo rand(1000000,5000000).","; } ?>],
                    backgroundColor: 'rgba(40, 167, 69, 0.7)'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                tooltip: { enabled: true }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
