<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-header">
        <div class="brand-logo">🏥</div>
        <div class="brand-info">
            <span class="role-name">Pembina</span>
            <span class="app-name">SIKAS Web</span>
        </div>
    </div>

    <ul class="nav-menu">
        <li class="nav-item">
            <a href="dashboard.php"
                class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="data_sakit.php"
                class="nav-link <?= ($current_page == 'data_sakit.php') ? 'active' : '' ?>">
                <i class="bi bi-clipboard2-pulse"></i>
                <span>Data Siswa Sakit</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="riwayat.php"
                class="nav-link <?= ($current_page == 'riwayat.php') ? 'active' : '' ?>">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat Sakit</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="rekap.php"
                class="nav-link <?= ($current_page == 'rekap.php') ? 'active' : '' ?>">
                <i class="bi bi-bar-chart"></i>
                <span>Rekap & Statistik</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="izin_berobat.php"
                class="nav-link <?= ($current_page == 'izin_berobat.php') ? 'active' : '' ?>">
                <i class="bi bi-hospital"></i>
                <span>Izin Berobat</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="../auth/logout.php" class="logout-link">
            <i class="bi bi-box-arrow-left"></i>
            <span>Keluar Sistem</span>
        </a>
    </div>
</div>