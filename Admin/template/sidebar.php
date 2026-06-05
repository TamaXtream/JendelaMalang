<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$current_path = $_SERVER['PHP_SELF'];

function navItem($icon, $label, $href, $match_path) {

    $is_active = strpos($_SERVER['PHP_SELF'], $match_path) !== false;

    echo '<li class="nav-item-custom">';
    echo '<a href="'.$href.'" class="'.($is_active ? 'active' : '').'">';
    echo '<span class="nav-icon"><i class="bi bi-'.$icon.'"></i></span>';
    echo $label;
    echo '</a></li>';
}
?>

<!-- SIDEBAR -->
<nav class="sidebar" id="sidebar">

    <!-- Brand -->
    <a href="<?= BASE_URL ?>dashboard.php" class="sidebar-brand">
        
        <div class="sidebar-brand-text">
            <span>Jendela Malang</span>
            <span>Admin Panel</span>
        </div>
    </a>

    <!-- USER PROFILE -->
<div class="sidebar-profile">
    <div class="sidebar-avatar">
    <?= strtoupper(substr($_SESSION['nama'] ?? 'A', 0, 1)) ?>
</div>

<div class="sidebar-profile-info">
    <h6><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?></h6>
    <span><?= ucfirst($_SESSION['level'] ?? 'admin') ?></span>
</div>
</div>

    <!-- Main Nav -->
<div class="sidebar-section">
    <p class="sidebar-section-label">Utama</p>
    <ul class="list-unstyled mb-0">
        <?php navItem(
            'grid-1x2-fill',
            'Dashboard',
            BASE_URL.'Admin/dashboard.php',
            '/Admin/dashboard.php'
        ); ?>
    </ul>
</div>

<!-- Wisata -->
<div class="sidebar-section">
    <p class="sidebar-section-label">Wisata</p>
    <ul class="list-unstyled mb-0">
        <?php navItem(
            'map-fill',
            'Wisata',
            BASE_URL.'Admin/wisata/utama/index.php',
            '/Admin/wisata/utama'
        ); ?>

        <?php navItem(
            'images',
            'Galeri Wisata',
            BASE_URL.'Admin/wisata/galeri.php',
            '/Admin/wisata/galeri.php'
        ); ?>
    </ul>
</div>

<!-- Kuliner -->
<div class="sidebar-section">
    <p class="sidebar-section-label">Kuliner</p>
    <ul class="list-unstyled mb-0">

        <?php navItem(
            'shop-window',
            'Tempat Kuliner',
            BASE_URL.'Admin/kuliner/tempat/index.php',
            '/Admin/kuliner/tempat/'
        ); ?>

        <?php navItem(
            'egg-fried',
            'Makanan',
            BASE_URL.'Admin/kuliner/makanan/index.php',
            '/Admin/kuliner/makanan/'
        ); ?>

    </ul>
</div>

<!-- Budaya -->
<div class="sidebar-section">
    <p class="sidebar-section-label">Budaya</p>
    <ul class="list-unstyled mb-0">

        <?php navItem(
            'journal-richtext',
            'Artikel Budaya',
            BASE_URL.'Admin/budaya/artikel/index.php',
            '/Admin/budaya/artikel/'
        ); ?>

        <?php navItem(
            'calendar-event-fill',
            'Event Budaya',
            BASE_URL.'Admin/budaya/event/index.php',
            '/Admin/budaya/event/'
        ); ?>

    </ul>
</div>

<!-- Sejarah -->
<div class="sidebar-section">
    <p class="sidebar-section-label">Sejarah</p>
    <ul class="list-unstyled mb-0">

        <?php navItem(
            'clock-history',
            'Sejarah',
            BASE_URL.'Admin/sejarah/index.php',
            '/Admin/sejarah/'
        ); ?>

    </ul>
</div>

<!-- Interaksi -->
<div class="sidebar-section">
    <p class="sidebar-section-label">Interaksi</p>
    <ul class="list-unstyled mb-0">

        <?php navItem(
            'chat-square-text-fill',
            'Feedback',
            BASE_URL.'Admin/feedback/index.php',
            '/Admin/feedback/'
        ); ?>

    </ul>
</div>


    <!-- Sidebar footer -->
    <div class="sidebar-footer">
        <a href="<?= BASE_URL ?>Admin/logout.php" class="btn-logout">
            <i class="bi bi-box-arrow-left"></i> Keluar
        </a>
    </div>

</nav>

<!-- MAIN CONTENT WRAPPER -->
<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn-hamburger" id="hamburgerBtn" onclick="openSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="topbar-left">
                <div class="topbar-breadcrumb">
                    <a href="<?= BASE_URL ?>dashboard.php">Dashboard</a>
                    <?php if (isset($breadcrumb)): ?>
                        <?php foreach ($breadcrumb as $b): ?>
                            <span class="mx-1">·</span>
                            <?php if ($b['url']): ?>
                                <a href="<?= $b['url'] ?>"><?= $b['label'] ?></a>
                            <?php else: ?>
                                <span><?= $b['label'] ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="topbar-title"><?= $page_title ?? 'Dashboard' ?></div>
            </div>
        </div>
        <div class="topbar-right">
            <a href="<?= BASE_URL ?>Admin/logout.php" class="btn-secondary-modern d-none d-md-flex" style="padding:7px 14px;">
                <i class="bi bi-box-arrow-left"></i>
                <span>Keluar</span>
            </a>
        </div>
    </div>

    <!-- PAGE BODY STARTS HERE -->
    <div class="page-body"></div>