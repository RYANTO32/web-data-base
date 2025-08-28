<?php
// includes/navbar.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<header class="site-header shadow-sm">
    <div class="container header-inner">
        <h1 class="logo">
            <a href="/touringfund/pages/dashboard.php">TouringFund</a>
        </h1>
        <nav class="main-nav">
            <a href="/touringfund/pages/dashboard.php" class="btn-nav">Dashboard</a>
            <a href="/touringfund/pages/events.php" class="btn-nav">Event</a>
            <a href="/touringfund/pages/transactions.php" class="btn-nav">Keuangan</a>
            <a href="/touringfund/pages/members.php" class="btn-nav">Anggota</a>
            <a href="/touringfund/pages/reports.php" class="btn-nav">Laporan</a>

            <?php if(isset($_SESSION['user'])): ?>
                <div class="dropdown">
                    <button class="btn-user" onclick="toggleDropdown()">
                        <?=htmlspecialchars($_SESSION['user']['name'])?> ▾
                    </button>
                    <div id="dropdownMenu" class="dropdown-menu">
                        <a href="/touringfund/pages/profile/anggota.php">Profil</a>
                        <a href="/touringfund/auth/logout.php" class="logout">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="dropdown">
                    <button class="btn-user" onclick="toggleDropdown()">
                        Akun ▾
                    </button>
                    <div id="dropdownMenu" class="dropdown-menu">
                        <a href="/touringfund/auth/login.php">Login</a>
                        <a href="/touringfund/auth/register.php">Register</a>
                    </div>
                </div>
            <?php endif; ?>
        </nav>
    </div>
</header>

<style>
/* Header */
.site-header {
    background: #fff;
    border-bottom: 1px solid #eaeaea;
    padding: 0.75rem 1.5rem;
    position: sticky;
    top: 0;
    z-index: 1000;
}
.header-inner {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.logo a {
    font-size: 1.25rem;
    font-weight: bold;
    text-decoration: none;
    color: #0d6efd;
}

/* Navigation */
.main-nav {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.btn-nav {
    padding: 0.5rem 1rem;
    border-radius: 6px;
    text-decoration: none;
    background: #f8f9fa;
    border: 1px solid #ddd;
    color: #333;
    font-size: 0.9rem;
    transition: all 0.2s ease;
}
.btn-nav:hover {
    background: #0d6efd;
    color: #fff;
    border-color: #0d6efd;
}

/* User Dropdown */
.dropdown {
    position: relative;
}
.btn-user {
    background: #0d6efd;
    color: #fff;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
    transition: background 0.2s ease;
}
.btn-user:hover {
    background: #0b5ed7;
}
.dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    top: 110%;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    min-width: 160px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.08);
    overflow: hidden;
}
.dropdown-menu a {
    display: block;
    padding: 0.6rem 1rem;
    color: #333;
    text-decoration: none;
    font-size: 0.9rem;
    transition: background 0.2s ease;
}
.dropdown-menu a:hover {
    background: #f1f1f1;
}
.dropdown-menu .logout {
    color: #dc3545;
}
</style>

<script>
function toggleDropdown() {
    const menu = document.getElementById("dropdownMenu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}
window.onclick = function(e) {
    if (!e.target.matches('.btn-user')) {
        const menu = document.getElementById("dropdownMenu");
        if (menu) menu.style.display = "none";
    }
}
</script>
