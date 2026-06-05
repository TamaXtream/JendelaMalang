<?php
session_start();
require_once '../src/backend/koneksi.php';
require_once '../src/backend/function.php';
requireLogin();

$page_title = 'Dashboard';

// Stat counts
function countTable($conn, $table) {
    $r = $conn->query("SELECT COUNT(*) as c FROM $table");
    return $r ? $r->fetch_assoc()['c'] : 0;
}

$stats = [
    'wisata_detail'    => countTable($conn, 'wisata_detail'),
    'wisata_galeri'    => countTable($conn, 'wisata_galeri'),
    'kuliner_tempat'   => countTable($conn, 'kuliner_tempat'),
    'kuliner_makanan'  => countTable($conn, 'kuliner_makanan'),
    'budaya_artikel'   => countTable($conn, 'budaya_artikel'),
    'budaya_detail'    => countTable($conn, 'budaya_detail'),
    'budaya_event'     => countTable($conn, 'budaya_event'),
    'sejarah'          => countTable($conn, 'sejarah'),
    'users'            => countTable($conn, 'users'),
    'feedback'         => countTable($conn, 'feedback'),
];

// Recent feedback
$recent_feedback = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC LIMIT 5");

// Recent users
$recent_users = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");

// Upcoming events
$upcoming_events = $conn->query("SELECT * FROM budaya_event WHERE tanggal_event >= CURDATE() ORDER BY tanggal_event ASC LIMIT 5");

// Chart data: feedback per day last 7 days
$chart_labels = [];
$chart_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $label = date('d/m', strtotime($date));
    $chart_labels[] = $label;
    $r = $conn->query("SELECT COUNT(*) as c FROM feedback WHERE DATE(created_at) = '$date'");
    $chart_data[] = $r->fetch_assoc()['c'];
}

include 'template/header.php';
include 'template/sidebar.php';
?>

<!-- Dashboard CSS -->
<link rel="stylesheet" href="<?= BASE_URL ?>Admin/assets/css/dashboard.css">
<style>

@import url('https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap');

:root {
  --bg:            #f8fafc;
  --surface:       #ffffff;
  --surface-2:     #f1f5f9;
  --border:        #e5e7eb;
  --border-hover:  #d1d5db;

  --text-primary:  #111827;
  --text-secondary:#6b7280;
  --text-muted:    #9ca3af;

  --orange:        #FF9C27;
  --orange-light:  #fff7ed;
  --orange-dark:   #c2620a;
  --orange-medium: #fed7aa;

  --blue:          #3b82f6;
  --green:         #10b981;
  --purple:        #8b5cf6;
  --red:           #ef4444;

  --radius-sm:     10px;
  --radius:        16px;
  --radius-lg:     20px;
  --radius-xl:     24px;

  --shadow-xs:     0 1px 2px rgba(0,0,0,.04);
  --shadow-sm:     0 1px 4px rgba(0,0,0,.06), 0 0 0 1px rgba(0,0,0,.03);
  --shadow:        0 4px 16px rgba(0,0,0,.06), 0 0 0 1px rgba(0,0,0,.03);
  --shadow-lg:     0 8px 32px rgba(0,0,0,.08), 0 0 0 1px rgba(0,0,0,.04);

  --transition:    0.18s cubic-bezier(.4,0,.2,1);
}

/* ── Reset & Base ─────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--bg);
  color: var(--text-primary);
  font-size: 14px;
  line-height: 1.6;
  -webkit-font-smoothing: antialiased;
}

/* ── Dashboard Shell ──────────────────────────────────────── */
.dash-wrap {
  padding: 28px 32px 48px;
  max-width: 1440px;
  margin: 0 auto;
}

/* ── Top Row ──────────────────────────────────────────────── */
.dash-toprow {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 28px;
  gap: 16px;
  flex-wrap: wrap;
}

.dash-eyebrow {
  font-size: 11px;
  font-weight: 600;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: var(--text-muted);
  margin-bottom: 4px;
}

.dash-title {
  font-family: 'Sora', sans-serif;
  font-size: 22px;
  font-weight: 700;
  color: var(--text-primary);
  letter-spacing: -.3px;
  line-height: 1.2;
}

.dash-subtitle {
  font-size: 13px;
  color: var(--text-secondary);
  margin-top: 2px;
}

.dash-actions {
  display: flex;
  align-items: center;
  gap: 10px;
}

.dash-date-badge {
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 8px 14px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  font-size: 12.5px;
  color: var(--text-secondary);
  font-weight: 500;
  box-shadow: var(--shadow-xs);
}

.dash-date-badge i { color: var(--orange); font-size: 13px; }

.btn-refresh {
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 8px 16px;
  background: var(--orange);
  color: #fff;
  border: none;
  border-radius: var(--radius-sm);
  font-size: 12.5px;
  font-weight: 600;
  font-family: 'DM Sans', sans-serif;
  cursor: pointer;
  transition: background var(--transition), transform var(--transition), box-shadow var(--transition);
  box-shadow: 0 2px 8px rgba(255,156,39,.35);
}

.btn-refresh:hover {
  background: #f08d10;
  transform: translateY(-1px);
  box-shadow: 0 4px 14px rgba(255,156,39,.45);
}

.btn-refresh:active { transform: translateY(0); }

.btn-refresh.spinning i { animation: spin .7s linear infinite; }

@keyframes spin { to { transform: rotate(360deg); } }

/* ── Divider ──────────────────────────────────────────────── */
.dash-divider {
  height: 1px;
  background: var(--border);
  margin-bottom: 28px;
}

/* ── Section Label ────────────────────────────────────────── */
.dash-section-label {
  font-size: 11px;
  font-weight: 600;
  letter-spacing: .07em;
  text-transform: uppercase;
  color: var(--text-muted);
  margin-bottom: 14px;
}

/* ── KPI Cards ────────────────────────────────────────────── */
.kpi-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}

.kpi-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 22px 24px;
  display: flex;
  align-items: center;
  gap: 18px;
  box-shadow: var(--shadow-sm);
  cursor: default;
  transition: box-shadow var(--transition), border-color var(--transition), transform var(--transition);
  position: relative;
  overflow: hidden;
}

.kpi-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, transparent 60%, rgba(255,156,39,.04));
  pointer-events: none;
  opacity: 0;
  transition: opacity var(--transition);
}

.kpi-card:hover {
  box-shadow: var(--shadow);
  border-color: var(--border-hover);
  transform: translateY(-2px);
}

.kpi-card:hover::before { opacity: 1; }

.kpi-icon-wrap {
  width: 48px;
  height: 48px;
  border-radius: var(--radius-sm);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
}

.kpi-icon-wrap.orange { background: var(--orange-light); color: var(--orange); }
.kpi-icon-wrap.blue   { background: #eff6ff; color: var(--blue); }
.kpi-icon-wrap.green  { background: #ecfdf5; color: var(--green); }
.kpi-icon-wrap.purple { background: #f5f3ff; color: var(--purple); }

.kpi-body { flex: 1; min-width: 0; }

.kpi-value {
  font-family: 'Sora', sans-serif;
  font-size: 26px;
  font-weight: 700;
  color: var(--text-primary);
  line-height: 1;
  letter-spacing: -.5px;
  margin-bottom: 5px;
}

.kpi-label {
  font-size: 12px;
  color: var(--text-secondary);
  font-weight: 500;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.kpi-detail-link {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  border-radius: 8px;
  color: var(--text-muted);
  text-decoration: none;
  transition: background var(--transition), color var(--transition);
  flex-shrink: 0;
}

.kpi-detail-link:hover { background: var(--orange-light); color: var(--orange); }

/* ── Stat Mini Grid ───────────────────────────────────────── */
.stat-mini-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 12px;
  margin-bottom: 28px;
}

.stat-mini {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 16px 18px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: var(--shadow-xs);
  text-decoration: none;
  color: inherit;
  transition: box-shadow var(--transition), border-color var(--transition), transform var(--transition);
}

.stat-mini:hover {
  box-shadow: var(--shadow-sm);
  border-color: var(--orange);
  transform: translateY(-1px);
  text-decoration: none;
  color: inherit;
}

.stat-mini-value {
  font-family: 'Sora', sans-serif;
  font-size: 20px;
  font-weight: 700;
  color: var(--text-primary);
  line-height: 1;
  margin-bottom: 3px;
}

.stat-mini-label {
  font-size: 11px;
  color: var(--text-secondary);
  font-weight: 500;
}

.stat-mini-icon {
  width: 34px;
  height: 34px;
  border-radius: 9px;
  background: var(--surface-2);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--text-muted);
  font-size: 14px;
  transition: background var(--transition), color var(--transition);
}

.stat-mini:hover .stat-mini-icon { background: var(--orange-light); color: var(--orange); }

/* ── Charts Row ───────────────────────────────────────────── */
.charts-row {
  display: grid;
  grid-template-columns: 1fr 380px;
  gap: 16px;
  margin-bottom: 24px;
}

/* ── Card Modern ──────────────────────────────────────────── */
.card-m {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-sm);
  overflow: hidden;
}

.card-m-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 18px 22px 0;
}

.card-m-title {
  display: flex;
  align-items: center;
  gap: 9px;
  font-family: 'Sora', sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: var(--text-primary);
}

.card-m-title-icon {
  width: 30px;
  height: 30px;
  border-radius: 8px;
  background: var(--orange-light);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--orange);
  font-size: 13px;
}

.card-m-body {
  padding: 18px 22px 22px;
}

.card-m-link {
  font-size: 12px;
  color: var(--text-secondary);
  text-decoration: none;
  font-weight: 500;
  padding: 5px 10px;
  border-radius: 7px;
  border: 1px solid var(--border);
  transition: all var(--transition);
}

.card-m-link:hover { border-color: var(--orange); color: var(--orange); background: var(--orange-light); }

/* ── Activity Row (Feedback + Users) ─────────────────────── */
.activity-row {
  display: grid;
  grid-template-columns: 1.4fr 1fr;
  gap: 16px;
  margin-bottom: 24px;
}

/* ── Feed Items ───────────────────────────────────────────── */
.feed-list { padding: 0 0 4px; }

.feed-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 14px 22px;
  border-bottom: 1px solid var(--border);
  transition: background var(--transition);
  cursor: default;
}

.feed-item:last-child { border-bottom: none; }
.feed-item:hover { background: var(--bg); }

.feed-avatar {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: var(--orange);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 13px;
  flex-shrink: 0;
  font-family: 'Sora', sans-serif;
}

.feed-avatar.anon {
  background: var(--surface-2);
  color: var(--text-muted);
}

.feed-content { flex: 1; min-width: 0; }

.feed-name {
  font-size: 13px;
  font-weight: 600;
  color: var(--text-primary);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  margin-bottom: 2px;
}

.feed-msg {
  font-size: 12px;
  color: var(--text-secondary);
  margin-bottom: 5px;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.feed-meta {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}

.feed-stars { display: flex; gap: 2px; }
.feed-stars i { font-size: 10px; }
.star-on { color: var(--orange); }
.star-off { color: var(--border-hover); }

.feed-category {
  font-size: 10.5px;
  padding: 2px 8px;
  border-radius: 20px;
  background: var(--orange-light);
  color: var(--orange-dark);
  font-weight: 600;
}

.feed-time {
  font-size: 11px;
  color: var(--text-muted);
  margin-left: auto;
  flex-shrink: 0;
  white-space: nowrap;
}

/* ── User Items ───────────────────────────────────────────── */
.user-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 13px 22px;
  border-bottom: 1px solid var(--border);
  transition: background var(--transition);
  cursor: default;
}

.user-item:last-child { border-bottom: none; }
.user-item:hover { background: var(--bg); }

.user-avatar {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: var(--orange);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 13px;
  flex-shrink: 0;
  font-family: 'Sora', sans-serif;
}

.user-info { flex: 1; min-width: 0; }

.user-name {
  font-size: 13px;
  font-weight: 600;
  color: var(--text-primary);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  margin-bottom: 1px;
}

.user-email {
  font-size: 11.5px;
  color: var(--text-secondary);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.role-badge {
  font-size: 10.5px;
  font-weight: 700;
  letter-spacing: .04em;
  padding: 3px 9px;
  border-radius: 20px;
  text-transform: uppercase;
  flex-shrink: 0;
}

.role-badge.admin  { background: #fff7ed; color: var(--orange-dark); border: 1px solid var(--orange-medium); }
.role-badge.user   { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
.role-badge.editor { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }

/* ── Events Timeline ──────────────────────────────────────── */
.events-row {
  margin-bottom: 16px;
}

.events-timeline {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 14px;
  padding: 18px 22px;
}

.event-card {
  display: flex;
  gap: 14px;
  align-items: flex-start;
  padding: 16px;
  border: 1px solid var(--border);
  border-radius: var(--radius);
  background: var(--bg);
  transition: border-color var(--transition), box-shadow var(--transition), background var(--transition);
}

.event-card:hover {
  border-color: var(--orange);
  background: var(--surface);
  box-shadow: 0 2px 10px rgba(255,156,39,.1);
}

.event-date-block {
  min-width: 46px;
  width: 46px;
  height: 52px;
  background: var(--orange);
  border-radius: var(--radius-sm);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: #fff;
  flex-shrink: 0;
}

.event-date-day {
  font-family: 'Sora', sans-serif;
  font-size: 20px;
  font-weight: 700;
  line-height: 1;
}

.event-date-month {
  font-size: 9.5px;
  font-weight: 600;
  letter-spacing: .05em;
  text-transform: uppercase;
  opacity: .88;
}

.event-name {
  font-size: 13px;
  font-weight: 600;
  color: var(--text-primary);
  margin-bottom: 5px;
  line-height: 1.4;
}

.event-meta {
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.event-meta-row {
  display: flex;
  align-items: center;
  gap: 5px;
  font-size: 11.5px;
  color: var(--text-secondary);
}

.event-meta-row i { font-size: 11px; color: var(--text-muted); }

/* ── Empty State ──────────────────────────────────────────── */
.empty-state-m {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 36px 20px;
  color: var(--text-muted);
  gap: 8px;
}

.empty-state-m i { font-size: 28px; opacity: .5; }
.empty-state-m p { font-size: 13px; }

/* ── Responsive ───────────────────────────────────────────── */
@media (max-width: 1200px) {
  .stat-mini-grid { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 1024px) {
  .kpi-grid { grid-template-columns: repeat(2, 1fr); }
  .charts-row { grid-template-columns: 1fr; }
  .dash-wrap { padding: 20px 20px 40px; }
}

@media (max-width: 768px) {
  .activity-row { grid-template-columns: 1fr; }
  .stat-mini-grid { grid-template-columns: repeat(2, 1fr); }
  .kpi-grid { grid-template-columns: 1fr 1fr; }
  .events-timeline { grid-template-columns: 1fr; }
  .dash-wrap { padding: 16px 16px 40px; }
}

@media (max-width: 480px) {
  .kpi-grid { grid-template-columns: 1fr; }
  .stat-mini-grid { grid-template-columns: 1fr 1fr; }
}
</style>
<div class="dash-wrap">

    <!-- ── Row 1: Header ─────────────────────────────────── -->
    <div class="dash-toprow">
        <div class="dash-title-group">
            <div class="dash-eyebrow">Jendela Malang · Admin Panel</div>
            <div class="dash-title">Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?> 👋</div>
            <div class="dash-subtitle">Kelola konten wisata, kuliner, budaya dan sejarah dari satu tempat.</div>
        </div>
        <div class="dash-actions">
            <div class="dash-date-badge">
                <i class="bi bi-calendar3"></i>
                <span id="liveDate">—</span>
            </div>
            <button class="btn-refresh" id="refreshBtn" onclick="refreshPage()">
                <i class="bi bi-arrow-clockwise" id="refreshIcon"></i>
                Refresh
            </button>
        </div>
    </div>

    <div class="dash-divider"></div>

    <!-- ── Row 2: KPI Cards ──────────────────────────────── -->
    <p class="dash-section-label">Ringkasan Utama</p>
    <div class="kpi-grid">

        <!-- Total Konten -->
        <div class="kpi-card">
            <div class="kpi-icon-wrap orange">
                <i class="bi bi-stack"></i>
            </div>
            <div class="kpi-body">
                <div class="kpi-value">
                    <?= $stats['wisata_detail'] + $stats['kuliner_tempat'] + $stats['kuliner_makanan'] + $stats['budaya_artikel'] + $stats['budaya_detail'] + $stats['sejarah'] ?>
                </div>
                <div class="kpi-label">Total Konten</div>
            </div>
            <a href="<?= BASE_URL ?>Admin/wisata/utama/index.php" class="kpi-detail-link" title="Lihat konten">
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <!-- Total Feedback -->
        <div class="kpi-card">
            <div class="kpi-icon-wrap blue">
                <i class="bi bi-chat-square-text-fill"></i>
            </div>
            <div class="kpi-body">
                <div class="kpi-value"><?= $stats['feedback'] ?></div>
                <div class="kpi-label">Total Feedback</div>
            </div>
            <a href="<?= BASE_URL ?>Admin/feedback/index.php" class="kpi-detail-link" title="Lihat feedback">
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <!-- Total Pengguna -->
        <div class="kpi-card">
            <div class="kpi-icon-wrap green">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="kpi-body">
                <div class="kpi-value"><?= $stats['users'] ?></div>
                <div class="kpi-label">Total Pengguna</div>
            </div>
            <a href="<?= BASE_URL ?>Admin/users/index.php" class="kpi-detail-link" title="Lihat pengguna">
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <!-- Event Aktif -->
        <div class="kpi-card">
            <div class="kpi-icon-wrap purple">
                <i class="bi bi-calendar-event-fill"></i>
            </div>
            <div class="kpi-body">
                <div class="kpi-value"><?= $stats['budaya_event'] ?></div>
                <div class="kpi-label">Event Aktif</div>
            </div>
            <a href="<?= BASE_URL ?>Admin/budaya/event/index.php" class="kpi-detail-link" title="Lihat event">
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

    </div>

    <!-- ── Stat Mini Grid ────────────────────────────────── -->
    <?php
    $mini_stats = [
        ['label' => 'Detail Wisata',   'value' => $stats['wisata_detail'],   'icon' => 'card-list',           'url' => BASE_URL.'Admin/wisata/utama/index.php'],
        ['label' => 'Galeri Wisata',   'value' => $stats['wisata_galeri'],   'icon' => 'images',              'url' => BASE_URL.'Admin/wisata/galeri.php'],
        ['label' => 'Tempat Kuliner',  'value' => $stats['kuliner_tempat'],  'icon' => 'shop-window',         'url' => BASE_URL.'Admin/kuliner/tempat/index.php'],
        ['label' => 'Menu Makanan',    'value' => $stats['kuliner_makanan'], 'icon' => 'egg-fried',           'url' => BASE_URL.'Admin/kuliner/makanan/index.php'],
        ['label' => 'Artikel Budaya',  'value' => $stats['budaya_artikel'],  'icon' => 'journal-richtext',    'url' => BASE_URL.'Admin/budaya/artikel/index.php'],
        ['label' => 'Detail Budaya',   'value' => $stats['budaya_detail'],   'icon' => 'book-half',           'url' => BASE_URL.'Admin/budaya/artikel/index.php'],
        ['label' => 'Event Budaya',    'value' => $stats['budaya_event'],    'icon' => 'calendar-event-fill', 'url' => BASE_URL.'Admin/budaya/event/index.php'],
        ['label' => 'Artikel Sejarah', 'value' => $stats['sejarah'],         'icon' => 'clock-history',       'url' => BASE_URL.'Admin/sejarah/index.php'],
        ['label' => 'Feedback Masuk',  'value' => $stats['feedback'],        'icon' => 'chat-square-text',    'url' => BASE_URL.'Admin/feedback/index.php'],
        ['label' => 'Pengguna',        'value' => $stats['users'],           'icon' => 'people-fill',         'url' => BASE_URL.'Admin/users/index.php'],
    ];
    ?>
    <div class="stat-mini-grid mb-4">
        <?php foreach ($mini_stats as $s): ?>
        <a href="<?= $s['url'] ?>" class="stat-mini">
            <div class="stat-mini-left">
                <div class="stat-mini-value"><?= $s['value'] ?></div>
                <div class="stat-mini-label"><?= $s['label'] ?></div>
            </div>
            <div class="stat-mini-icon">
                <i class="bi bi-<?= $s['icon'] ?>"></i>
            </div>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- ── Row 3: Charts ─────────────────────────────────── -->
    <p class="dash-section-label">Analitik</p>
    <div class="charts-row">

        <!-- Feedback Bar Chart -->
        <div class="card-m">
            <div class="card-m-header">
                <div class="card-m-title">
                    <div class="card-m-title-icon"><i class="bi bi-bar-chart-fill"></i></div>
                    Feedback 7 Hari Terakhir
                </div>
            </div>
            <div class="card-m-body">
                <canvas id="feedbackChart" height="130"></canvas>
            </div>
        </div>

        <!-- Doughnut Chart -->
        <div class="card-m">
            <div class="card-m-header">
                <div class="card-m-title">
                    <div class="card-m-title-icon"><i class="bi bi-pie-chart-fill"></i></div>
                    Distribusi Konten
                </div>
            </div>
            <div class="card-m-body">
                <canvas id="contentChart" height="160"></canvas>
            </div>
        </div>

    </div>

    <!-- ── Row 4: Feedback + Users ───────────────────────── -->
    <p class="dash-section-label">Aktivitas Terbaru</p>
<div class="activity-row">

    <!-- Feedback Terbaru -->
    <div class="card-m">

        <div class="card-m-header" style="padding-bottom:0;">
            <div class="card-m-title">
                <div class="card-m-title-icon">
                    <i class="bi bi-chat-square-text"></i>
                </div>
                Feedback Terbaru
            </div>

            <a href="<?= BASE_URL ?>Admin/feedback/index.php"
               class="card-m-link">
                Lihat Semua →
            </a>
        </div>

        <div class="feed-list" style="margin-top:10px;">

            <?php if ($recent_feedback && $recent_feedback->num_rows > 0): ?>

                <?php while ($fb = $recent_feedback->fetch_assoc()): ?>

                    <?php
                    $isAnon = $fb['anonim'];
                    $nama   = $isAnon ? 'Anonim' : htmlspecialchars($fb['nama'] ?? 'Tanpa Nama');
                    $initial = $isAnon ? '?' : strtoupper(substr($fb['nama'] ?? 'A',0,1));
                    ?>

                    <div class="feed-item">

                        <div class="feed-avatar <?= $isAnon ? 'anon' : '' ?>">
                            <?= $isAnon
                                ? '<i class="bi bi-person"></i>'
                                : $initial ?>
                        </div>

                        <div class="feed-content">

                            <div class="d-flex align-items-center gap-2">

                                <div class="feed-name">
                                    <?= $nama ?>
                                </div>

                                <div class="feed-time">
                                    <?= timeAgo($fb['created_at']) ?>
                                </div>

                            </div>

                            <div class="feed-msg">
                                <?= htmlspecialchars(truncate($fb['pesan'] ?? '',80)) ?>
                            </div>

                            <div class="feed-meta">

                                <div class="feed-stars">
                                    <?php for($i=1;$i<=5;$i++): ?>
                                        <i class="bi bi-star<?= $i <= $fb['rating']
                                            ? '-fill star-on'
                                            : ' star-off' ?>"></i>
                                    <?php endfor; ?>
                                </div>

                                <?php if(!empty($fb['kategori'])): ?>
                                    <span class="feed-category">
                                        <?= htmlspecialchars($fb['kategori']) ?>
                                    </span>
                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-state-m">
                    <i class="bi bi-chat-square-text"></i>
                    <p>Belum ada feedback</p>
                </div>

            <?php endif; ?>

        </div>

    </div>

    <!-- EVENT MENDATANG -->
    <div class="card-m">

        <div class="card-m-header">
            <div class="card-m-title">
                <div class="card-m-title-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>
                Event Mendatang
            </div>

            <a href="<?= BASE_URL ?>Admin/budaya/event/index.php"
               class="card-m-link">
                Lihat Semua →
            </a>
        </div>

        <div class="feed-list">

            <?php if($upcoming_events && $upcoming_events->num_rows > 0): ?>

                <?php while($event = $upcoming_events->fetch_assoc()): ?>

                    <div class="feed-item">

                        <div class="feed-avatar">
                            <i class="bi bi-calendar-event"></i>
                        </div>

                        <div class="feed-content">

                            <div class="feed-name">
                                <?= htmlspecialchars($event['nama_event']) ?>
                            </div>

                            <?php if(!empty($event['lokasi'])): ?>
                                <div class="feed-msg">
                                    <?= htmlspecialchars($event['lokasi']) ?>
                                </div>
                            <?php endif; ?>

                            <div class="feed-meta">

                                <span class="feed-category">
                                    <?= formatDate($event['tanggal_event']) ?>
                                </span>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-state-m">
                    <i class="bi bi-calendar-x"></i>
                    <p>Tidak ada event mendatang</p>
                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
// ── Live Date ────────────────────────────────────────────────
const dateEl = document.getElementById('liveDate');
const now = new Date();
const opts = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
dateEl.textContent = now.toLocaleDateString('id-ID', opts);

// ── Refresh Button ───────────────────────────────────────────
function refreshPage() {
    const icon = document.getElementById('refreshIcon');
    const btn  = document.getElementById('refreshBtn');
    btn.classList.add('spinning');
    setTimeout(() => location.reload(), 500);
}

// ── Feedback Bar Chart ───────────────────────────────────────
const ctx1 = document.getElementById('feedbackChart').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: <?= json_encode($chart_labels) ?>,
        datasets: [{
            label: 'Feedback',
            data: <?= json_encode($chart_data) ?>,
            backgroundColor: 'rgba(255,156,39,0.15)',
            borderColor: '#FF9C27',
            borderWidth: 2,
            borderRadius: 10,
            borderSkipped: false,
            hoverBackgroundColor: 'rgba(255,156,39,0.3)',
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#111827',
                titleFont: { family: 'DM Sans', size: 12 },
                bodyFont:  { family: 'DM Sans', size: 12 },
                padding: 10,
                cornerRadius: 10,
                callbacks: {
                    label: ctx => ` ${ctx.parsed.y} feedback`
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, color: '#9ca3af', font: { family: 'DM Sans', size: 11 } },
                grid: { color: 'rgba(0,0,0,0.04)', drawBorder: false }
            },
            x: {
                grid: { display: false },
                ticks: { color: '#9ca3af', font: { family: 'DM Sans', size: 11 } }
            }
        }
    }
});

// ── Content Doughnut Chart ───────────────────────────────────
const ctx2 = document.getElementById('contentChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: ['Wisata', 'Kuliner', 'Budaya', 'Sejarah'],
        datasets: [{
            data: [
                <?= $stats['wisata_detail'] ?>,
                <?= $stats['kuliner_tempat'] + $stats['kuliner_makanan'] ?>,
                <?= $stats['budaya_artikel'] + $stats['budaya_detail'] + $stats['budaya_event'] ?>,
                <?= $stats['sejarah'] ?>
            ],
            backgroundColor: ['#FF9C27', '#3b82f6', '#10b981', '#8b5cf6'],
            borderWidth: 0,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 18,
                    font: { family: 'DM Sans', size: 12 },
                    color: '#374151',
                    usePointStyle: true,
                    pointStyleWidth: 8
                }
            },
            tooltip: {
                backgroundColor: '#111827',
                titleFont: { family: 'DM Sans', size: 12 },
                bodyFont:  { family: 'DM Sans', size: 12 },
                padding: 10,
                cornerRadius: 10,
            }
        },
        cutout: '68%'
    }
});
</script>

<?php include './template/footer.php'; ?>