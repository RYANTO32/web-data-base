<?php
// pages/transactions.php (UNTUK ANGGOTA)
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /touringfund/auth/login.php");
    exit;
}
require_once __DIR__ . '/../config/db.php';

// List semua transaksi
$transactions = $pdo->query("
    SELECT t.*, e.name as event_name, u.name as user_name
    FROM transactions t
    LEFT JOIN events e ON t.event_id = e.id
    LEFT JOIN users u ON t.user_id = u.id
    ORDER BY t.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Hitung total pemasukan & pengeluaran
$totalIncome = 0;
$totalExpense = 0;
foreach ($transactions as $tr) {
    if ($tr['type'] === 'pemasukan') {
        $totalIncome += $tr['amount'];
    } else {
        $totalExpense += $tr['amount'];
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar-user.php';
?>

<div class="container">
    <h2 class="page-title">Ringkasan Keuangan</h2>

    <!-- Grafik Ringkasan -->
    <div class="summary-cards">
        <div class="card income">
            <h3>Pemasukan</h3>
            <p>Rp <?= number_format($totalIncome, 0, ',', '.') ?></p>
        </div>
        <div class="card expense">
            <h3>Pengeluaran</h3>
            <p>Rp <?= number_format($totalExpense, 0, ',', '.') ?></p>
        </div>
    </div>

    <!-- Grid Chart: Doughnut & Bar (ukuran sama) -->
    <div class="charts-grid">
        <div class="chart-container">
            <canvas id="financeChart"></canvas>
        </div>
        <div class="chart-container">
            <canvas id="financeBar"></canvas>
        </div>
    </div>

    <!-- Riwayat Transaksi -->
    <div class="panel mt-3">
        <h3>Riwayat Transaksi</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Event</th>
                    <th>Tipe</th>
                    <th>Nominal</th>
                    <th>Oleh</th>
                    <th>Keterangan</th>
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
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align:left;">Belum ada transaksi.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
/* Container */
.container { max-width: 1100px; margin: 20px auto; padding: 0 15px; }
.page-title { margin-bottom: 25px; font-size: 1.8rem; font-weight: 600; color: #1e3a8a; }

/* Ringkasan Cards */
.summary-cards {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
}
.summary-cards .card {
    flex: 1;
    padding: 20px;
    border-radius: 12px;
    color: #fff;
    box-shadow: 0 6px 16px rgba(0,0,0,.08);
    text-align: center;
}
.card.income { background: linear-gradient(135deg, #16a34a, #4ade80); }
.card.expense { background: linear-gradient(135deg, #dc2626, #f87171); }
.card h3 { margin-bottom: 10px; font-size: 1.2rem; }
.card p { font-size: 1.6rem; font-weight: bold; }

/* Charts Grid (2 kolom) */
.charts-grid {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    align-items: stretch;
    margin-bottom: 30px;
}
.chart-container {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,.05);
    width: 520px;           /* ukuran sama untuk kedua chart */
    max-width: 100%;
}

/* Panel Table */
.panel {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,.05);
}
.panel h3 { margin-bottom: 15px; }

/* Table */
.table { width: 100%; border-collapse: collapse; }
.table th, .table td {
    padding: 12px 14px;
    width: 520;
    border-bottom: 1px solid #eee;
    text-align: left;
}
.table th { background: #f3f4f6; font-weight: 600; }
.table-striped tbody tr:nth-child(even) { background: #f9fafb; }
.table tr:hover { background: #f1f5f9; }

/* Text warna */
.text-success { color: #16a34a; font-weight: 500; }
.text-danger { color: #dc2626; font-weight: 500; }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Doughnut: total pemasukan vs pengeluaran
const doughnutCtx = document.getElementById('financeChart').getContext('2d');
new Chart(doughnutCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pemasukan', 'Pengeluaran'],
        datasets: [{
            data: [<?= $totalIncome ?>, <?= $totalExpense ?>],
            backgroundColor: ['rgba(34,197,94,0.8)', 'rgba(239,68,68,0.8)'],
            borderWidth: 1,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

// Bar: total pemasukan vs pengeluaran (ukuran & data sama untuk konsistensi visual)
const barCtx = document.getElementById('financeBar').getContext('2d');
new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: ['Pemasukan', 'Pengeluaran'],
        datasets: [{
            label: 'Total (Rp)',
            data: [<?= $totalIncome ?>, <?= $totalExpense ?>],
            backgroundColor: ['rgba(34,197,94,0.8)', 'rgba(239,68,68,0.8)']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } }
        }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
