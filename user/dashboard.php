<?php
// pages/dashboard.php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /touringfund/auth/login.php");
    exit;
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar-user.php';

// ambil total kas
$inc = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM transactions WHERE type='pemasukan'")->fetchColumn();
$out = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM transactions WHERE type='pengeluaran'")->fetchColumn();
$saldo = $inc - $out;

$total_events = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
?>
<style>
.container {
    padding: 20px;
    font-family: 'Segoe UI', sans-serif;
}

/* Judul pop-up per huruf */
.title-animated span {
    display: inline-block;
    transition: transform 0.3s ease, color 0.3s ease;
    cursor: default;
}
.title-animated span:hover {
    transform: scale(1.3);
    color: var(--primary);
}

/* Hero image fade */
.hero-center {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 30px;
}
.hero-image {
    width: 80%;
    max-width: 800px;
    height: 400px;
    overflow: hidden;
    position: relative;
    border-radius: 10px;
}
.hero-image img {
    position: absolute;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0;
    transition: opacity 1s ease;
}
.hero-image img.active {
    opacity: 1;
}

/* Summary cards */
.summary {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-bottom: 30px;
}
.summary .card {
    background: var(--card);
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,.1);
    flex: 1;
    min-width: 150px;
    font-size: 16px;
}
</style>

<div class="container">

    <!-- Judul Animasi Per Huruf -->
    <h2 class="title-animated">
        <?php foreach (str_split("TouringFund") as $letter): ?>
            <span><?= htmlspecialchars($letter) ?></span>
        <?php endforeach; ?>
    </h2>

    <!-- Hero Gambar Fade -->
    <div class="hero-center">
        <div class="hero-image">
            <img src="../assets/img/slide1.jpg" class="active" alt="">
            <img src="../assets/img/slide2.jpg" alt="">
            <img src="../assets/img/slide3.jpg" alt="">
            <img src="../assets/img/slide4.jpg" alt="">
            </div>
        <p>Event Bulanan Untuk Kita Resfresing.</p>
        <p>#healing</p>
    </div>
    
    <!-- Summary -->
    <section class="summary">
        <div class="card">Saldo Kas<br><strong>Rp <?= number_format($saldo,0,',','.') ?></strong></div>
        <div class="card">Event<br><strong><?= $total_events ?></strong></div>
        <div class="card">Anggota<br><strong><?= $total_users ?></strong></div>
    </section>
</div>

<script>
// Ganti gambar tiap 4 detik
let slides = document.querySelectorAll(".hero-image img");
let current = 0;
setInterval(() => {
    slides[current].classList.remove("active");
    current = (current + 1) % slides.length;
    slides[current].classList.add("active");
}, 4000);
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
