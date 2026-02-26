<?php
// Fungsi untuk menandai menu aktif
function isActive($page) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page == $page) ? 'active' : '';
}
?>

<!-- Sertakan Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ===== SIDEBAR STYLE KONSISTEN ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

.sidebar {
    width: 260px;
    height: 100vh;
    background: linear-gradient(180deg, #0b2b3c 0%, #123b4f 100%);
    position: fixed;
    left: 0;
    top: 0;
    box-shadow: 4px 0 20px rgba(0, 0, 0, 0.08);
    display: flex;
    flex-direction: column;
    border-right: 1px solid rgba(255, 255, 255, 0.06);
    z-index: 1000;
}

/* Brand / Header */
.sidebar-header {
    padding: 28px 24px 20px 24px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 16px;
}

.sidebar-header h2 {
    color: white;
    font-size: 1.5rem;
    font-weight: 600;
    letter-spacing: -0.02em;
    margin: 0 0 4px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sidebar-header h2 i {
    color: #7ab7e0;
    font-size: 1.6rem;
    width: 32px;
}

.sidebar-header .role-badge {
    background: rgba(255, 255, 255, 0.12);
    color: #b8d9f5;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 30px;
    letter-spacing: 0.02em;
    display: inline-block;
    margin-left: 42px;
    text-transform: uppercase;
    border: 1px solid rgba(255, 255, 255, 0.05);
}

/* Menu navigasi */
.sidebar-menu {
    flex: 1;
    padding: 0 12px;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.sidebar-menu a {
    display: flex;
    align-items: center;
    gap: 14px;
    color: #deeaf3;
    padding: 12px 16px;
    text-decoration: none;
    font-size: 0.95rem;
    font-weight: 500;
    border-radius: 14px;
    transition: all 0.15s ease;
    margin: 2px 0;
}

.sidebar-menu a i {
    font-size: 1.2rem;
    width: 24px;
    text-align: center;
    color: #8bb9dd;
    transition: color 0.15s;
}

/* Hover effect */
.sidebar-menu a:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
}

.sidebar-menu a:hover i {
    color: white;
}

/* Active menu */
.sidebar-menu a.active {
    background: #1e5b8a;
    color: white;
    box-shadow: 0 6px 12px rgba(0, 30, 60, 0.3);
}

.sidebar-menu a.active i {
    color: white;
}

/* Divider */
.divider {
    margin: 16px 16px 12px 16px;
    height: 1px;
    background: rgba(255, 255, 255, 0.1);
    border: 0;
}

/* Logout item */
.logout-item {
    margin-top: 8px;
}

.logout-item a {
    background: rgba(255, 99, 99, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.03);
}

.logout-item a i {
    color: #ffaeae;
}

.logout-item a:hover {
    background: rgba(231, 76, 60, 0.2) !important;
    border-color: rgba(255, 120, 100, 0.2);
}

.logout-item a:hover i {
    color: #ff7b7b;
}

/* Footer */
.sidebar-footer {
    padding: 20px 16px 24px 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.06);
    font-size: 0.75rem;
    color: rgba(200, 220, 240, 0.5);
    text-align: center;
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }
    .content {
        margin-left: 0 !important;
    }
}
</style>

<!-- SIDEBAR HTML -->
<div class="sidebar">
    <div class="sidebar-header">
        <h2>
            <i class="fas fa-shield-alt"></i> 
            Guru Piket
        </h2>
        <div class="role-badge">
            <i class="fas fa-user-check" style="font-size:0.7rem; margin-right:4px;"></i> 
            Admin Kesehatan
        </div>
    </div>

    <div class="sidebar-menu">
        <a href="dashboard.php" class="<?= isActive('dashboard.php') ?>">
            <i class="fas fa-th-large"></i>
            <span>Dashboard</span>
        </a>
        <a href="puskesmas.php" class="<?= isActive('puskesmas.php') ?>">
            <i class="fas fa-hospital-user"></i>
            <span>Verifikasi Puskesmas</span>
        </a>
        
        <hr class="divider">
        
        <div class="logout-item">
            <a href="../auth/logout.php">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </a>
        </div>
    </div>

    <div class="sidebar-footer">
        <i class="fas fa-lock" style="opacity:0.4;"></i> 
        <span style="opacity:0.4;"> v2.0 • aman</span>
    </div>
</div>