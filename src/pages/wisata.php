<?php
include '../backend/koneksi.php';

$totalWisata = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) as total FROM wisata_detail WHERE status='publish'")
)['total'];

$rataPengunjung = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT ROUND(AVG(jumlah_pengunjung),0) total
        FROM wisata_detail
        WHERE status='publish'
    ")
)['total'];

$rataRating = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT ROUND(AVG(rating),1) as rating FROM wisata_detail")
)['rating'];

$wisataPopuler = mysqli_query($conn,"
SELECT *
FROM wisata_detail
WHERE status='publish'
ORDER BY
(
    (rating * 0.6)
    +
    (
        (
            jumlah_pengunjung /
            (
                SELECT SUM(jumlah_pengunjung)
                FROM wisata_detail
            )
        ) * 5 * 0.4
    )
) DESC
LIMIT 4
");

$semuaWisata = mysqli_query($conn,"
SELECT *
FROM wisata_detail
WHERE status='publish'
ORDER BY nama ASC
");

$galeri = mysqli_query($conn,"
SELECT
    g.*,
    wd.nama
FROM wisata_galeri g
JOIN wisata_detail wd
ON g.wisata_id = wd.id
ORDER BY g.urutan ASC
LIMIT 12
");

$totalWisata = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT COUNT(*) total
        FROM wisata_detail
        WHERE status='publish'
    ")
)['total'];

$totalAlam = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT COUNT(*) total
        FROM wisata_detail
        WHERE status='publish'
        AND kategori IN ('alam','pegunungan','air terjun')
    ")
)['total'];

$totalPantai = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT COUNT(*) total
        FROM wisata_detail
        WHERE status='publish'
        AND kategori='pantai'
    ")
)['total'];

$totalSejarah = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT COUNT(*) total
        FROM wisata_detail
        WHERE status='publish'
        AND kategori IN ('sejarah','edukasi')
    ")
)['total'];

$totalPengunjung = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT SUM(jumlah_pengunjung) total
        FROM wisata_detail
    ")
)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wisata Malang Raya — JendelaMalang</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../style/wisata.cs">
</head>
<style>
  /* ══════════════════════════════════════════════════
   JendelaMalang — wisata.css
   Modern Travel Explorer · Light & Airy · Orange Accent
   ══════════════════════════════════════════════════ */

/* ── ROOT VARIABLES ──────────────────────────────── */
:root {
  --orange:       #FF9C27;
  --orange-dark:  #e07d00;
  --orange-light: rgba(255,156,39,0.12);
  --orange-glow:  rgba(255,156,39,0.28);

  --text:    #1a1a1a;
  --muted:   #6b7280;
  --subtle:  #9ca3af;

  --light:    #f8f7f5;
  --cream:    #fdf8f2;
  --white:    #ffffff;
  --card-bg:  #fcfcfa;

  --border:       rgba(0,0,0,0.07);
  --border-hover: rgba(255,156,39,0.40);

  --shadow:       0 8px 32px rgba(0,0,0,0.10);
  --shadow-hover: 0 20px 48px rgba(0,0,0,0.16);

  --radius:    18px;
  --radius-sm: 12px;
  --radius-xs:  8px;
}

/* ── BASE ────────────────────────────────────────── */
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior:smooth; }
body {
  font-family:'Poppins', sans-serif;
  background:var(--light);
  color:var(--text);
  overflow-x:hidden;
}
img { display:block; width:100%; height:100%; object-fit:cover; }
a { text-decoration:none; }
::-webkit-scrollbar { width:5px; }
::-webkit-scrollbar-thumb { background:var(--orange-light); border-radius:99px; }

/* ── NAV ─────────────────────────────────────────── */
header {
  position:sticky; top:0; z-index:200;
  background:rgba(248,247,245,0.92);
  backdrop-filter:blur(18px);
  -webkit-backdrop-filter:blur(18px);
  border-bottom:1px solid var(--border);
}
.nav-container {
  max-width:1200px; margin:0 auto; padding:0 24px; height:60px;
  display:flex; align-items:center; gap:20px;
}
.logo {
  font-size:18px; font-weight:700; color:var(--text);
  text-decoration:none; white-space:nowrap; flex-shrink:0;
}
.logo span { color:var(--orange); }
.nav-center { flex:1; display:flex; justify-content:center; }
.nav-center ul { list-style:none; display:flex; gap:4px; }
.nav-center a {
  font-size:13px; font-weight:500; color:var(--muted);
  padding:6px 12px; border-radius:99px; transition:all .2s;
}
.nav-center a:hover { color:var(--orange); background:var(--orange-light); }
.nav-aktif { color:var(--orange)!important; background:var(--orange-light)!important; }
.nav-right { display:flex; align-items:center; }
.nav-search-wrap {
  display:flex; align-items:center; gap:6px;
  padding:6px 12px; border-radius:99px;
  border:1px solid var(--border); background:var(--white);
}
.nav-search-wrap i { font-size:11px; color:var(--muted); }
.nav-search {
  border:none; outline:none; background:transparent;
  font-family:'Poppins',sans-serif; font-size:12px; color:var(--text); width:100px;
}
.nav-search::placeholder { color:var(--subtle); }

/* ── HERO ────────────────────────────────────────── */
.hero {
  position:relative; height:500px;
  overflow:hidden; display:flex; align-items:flex-end;
}
.hero-img-bg {
  position:absolute; inset:0;
  background:linear-gradient(to bottom, rgba(248,247,245,0.05) 0%, rgba(248,247,245,0.10) 35%, rgba(248,247,245,0.82) 72%, var(--light) 100%),
             url('/Image/coban-rondo.jpg') center/cover no-repeat;
}

/* decorative floating cards */
.hero-float-card {
  position:absolute; right:6%; bottom:30%;
  background:var(--white); border-radius:var(--radius-sm);
  border:1px solid var(--border); box-shadow:var(--shadow);
  padding:14px 18px;
  display:flex; align-items:center; gap:12px;
  z-index:4; animation:floatCard 4s ease-in-out infinite;
}
.hero-float-card.card2 {
  right:22%; bottom:52%;
  animation-delay:-2s; animation-duration:5s;
  padding:10px 14px;
}
@keyframes floatCard { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-10px); } }

.hfc-icon {
  width:36px; height:36px; border-radius:10px;
  background:var(--orange-light); display:flex; align-items:center; justify-content:center;
  font-size:16px; color:var(--orange); flex-shrink:0;
}
.hfc-text { line-height:1.3; }
.hfc-num { font-size:15px; font-weight:700; color:var(--text); }
.hfc-label { font-size:10px; color:var(--muted); }

/* blob decorations */
.hero-blob {
  position:absolute; border-radius:50%; filter:blur(60px);
  pointer-events:none; z-index:2; animation:floatBlob 8s ease-in-out infinite;
}
.hero-blob.b1 { width:300px; height:300px; background:rgba(255,156,39,0.09); top:20px; left:-60px; }
.hero-blob.b2 { width:200px; height:200px; background:rgba(255,156,39,0.07); top:100px; right:30%; animation-delay:-3s; }
@keyframes floatBlob { 0%,100% { transform:translateY(0) scale(1); } 50% { transform:translateY(-20px) scale(1.04); } }

.hero-content {
  position:relative; z-index:5;
  max-width:1200px; margin:0 auto; width:100%;
  padding:0 24px 48px;
  animation:fadeUp .7s .1s both;
}
.hero-eyebrow {
  display:inline-flex; align-items:center; gap:6px;
  font-size:11px; font-weight:600; letter-spacing:.07em; text-transform:uppercase;
  color:var(--orange); background:var(--orange-light);
  padding:4px 12px; border-radius:99px; margin-bottom:12px;
}
.hero-title {
  font-size:48px; font-weight:700; line-height:1.12; color:var(--text);
  max-width:560px; margin-bottom:12px;
}
.hero-title em { font-style:italic; color:var(--orange); }
.hero-sub {
  font-size:13px; color:var(--muted); max-width:420px;
  line-height:1.7; margin-bottom:20px;
}
.hero-chips { display:flex; flex-wrap:wrap; gap:8px; }
.hero-chip {
  font-size:11px; font-weight:500; color:var(--muted);
  background:var(--white); border:1px solid var(--border);
  padding:4px 12px; border-radius:99px;
  display:flex; align-items:center; gap:5px;
}
.hero-chip i { color:var(--orange); font-size:10px; }

/* ── FILTER BAR ──────────────────────────────────── */
.filter-wrap {
  position:sticky; top:60px; z-index:100;
  background:rgba(248,247,245,0.94);
  backdrop-filter:blur(12px);
  border-bottom:1px solid var(--border);
  padding:10px 0;
}
.filter-inner {
  max-width:1200px; margin:0 auto; padding:0 24px;
  display:flex; align-items:center; gap:8px; overflow-x:auto;
  scrollbar-width:none;
}
.filter-inner::-webkit-scrollbar { display:none; }
.filter-label {
  font-size:11px; font-weight:600; color:var(--muted); text-transform:uppercase;
  letter-spacing:.06em; white-space:nowrap; flex-shrink:0; margin-right:4px;
}
.filter-btn {
  font-family:'Poppins',sans-serif;
  font-size:12px; font-weight:500; color:var(--muted);
  background:var(--white); border:1.5px solid var(--border);
  padding:6px 16px; border-radius:99px; cursor:pointer;
  white-space:nowrap; flex-shrink:0;
  transition:all .22s ease;
}
.filter-btn:hover { color:var(--orange); border-color:rgba(255,156,39,0.4); background:var(--orange-light); }
.filter-btn.active {
  background:var(--orange); color:var(--white);
  border-color:var(--orange);
  box-shadow:0 4px 14px var(--orange-glow);
}

/* ── LAYOUT HELPERS ──────────────────────────────── */
.wrap { max-width:1200px; margin:0 auto; padding:0 24px; }
.section-gap { margin-top:64px; }
.sec-eyebrow {
  font-size:10px; font-weight:600; text-transform:uppercase; letter-spacing:.08em;
  color:var(--orange); display:flex; align-items:center; gap:8px; margin-bottom:10px;
}
.sec-eyebrow::after {
  content:''; flex:1; max-width:40px; height:1.5px;
  background:var(--orange); border-radius:99px;
}
.sec-title {
  font-size:28px; font-weight:700; color:var(--text);
}
.sec-sub {
  font-size:13px; color:var(--muted); max-width:520px;
  line-height:1.65; margin-top:6px;
}

/* ── QUICK STATS ─────────────────────────────────── */
.stats-grid {
  display:grid; grid-template-columns:repeat(5,1fr); gap:12px;
  margin-top:20px;
}
.stat-card {
  background:var(--white); border-radius:var(--radius-sm);
  border:1.5px solid var(--border); padding:16px 14px;
  box-shadow:var(--shadow); text-align:center;
  transition:transform .26s ease, box-shadow .26s ease, border-color .26s;
}
.stat-card:hover {
  transform:translateY(-4px); box-shadow:var(--shadow-hover);
  border-color:var(--border-hover);
}
.stat-icon {
  font-size:20px; color:var(--orange); margin-bottom:8px;
}
.stat-num {
  font-size:26px; font-weight:700; color:var(--text); line-height:1;
}
.stat-lbl { font-size:11px; color:var(--muted); margin-top:4px; line-height:1.4; }

/* ── SHOWCASE (horizontal scroll strip) ─────────── */
.showcase-strip {
  display:flex; gap:16px; margin-top:20px;
  overflow-x:auto; padding-bottom:8px;
  scrollbar-width:none;
}
.showcase-strip::-webkit-scrollbar { display:none; }

.showcase-card {
  flex:0 0 280px; border-radius:var(--radius); overflow:hidden;
  position:relative; height:360px;
  box-shadow:var(--shadow); cursor:pointer;
  transition:transform .3s ease, box-shadow .3s ease;
}
.showcase-card:hover { transform:translateY(-6px) scale(1.01); box-shadow:var(--shadow-hover); }
.showcase-card img {
  position:absolute; inset:0; width:100%; height:100%; object-fit:cover;
  transition:transform .5s ease;
}
.showcase-card:hover img { transform:scale(1.07); }
.showcase-overlay {
  position:absolute; inset:0;
  background:linear-gradient(to top, rgba(20,14,8,0.82) 0%, rgba(20,14,8,0.18) 55%, transparent 100%);
}
.showcase-info {
  position:absolute; bottom:0; left:0; right:0; padding:18px 16px;
}
.sc-badge {
  display:inline-flex; align-items:center; gap:4px;
  font-size:9px; font-weight:600; letter-spacing:.05em; text-transform:uppercase;
  color:var(--orange); background:rgba(255,156,39,0.22);
  border:1px solid rgba(255,156,39,0.4); backdrop-filter:blur(4px);
  padding:3px 9px; border-radius:99px; margin-bottom:7px;
}
.sc-name {
  font-size:17px; font-weight:600; color:#fff; line-height:1.3; margin-bottom:4px;
}
.sc-loc {
  font-size:11px; color:rgba(255,255,255,0.70);
  display:flex; align-items:center; gap:4px;
}
.sc-loc i { font-size:10px; color:var(--orange); }

/* showcase CTA on hover */
.showcase-cta {
  position:absolute; bottom:18px; right:16px;
  opacity:0; transform:translateX(8px);
  transition:all .25s ease;
}
.showcase-card:hover .showcase-cta { opacity:1; transform:translateX(0); }
.btn-sc {
  font-family:'Poppins',sans-serif;
  font-size:10px; font-weight:600;
  background:var(--orange); color:var(--white);
  border:none; padding:6px 14px; border-radius:99px; cursor:pointer;
  display:inline-flex; align-items:center; gap:5px;
  box-shadow:0 4px 14px var(--orange-glow);
}

/* ── EXPLORE WISATA GRID ─────────────────────────── */
.explore-grid {
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:16px; margin-top:24px;
}
.wisata-card {
  background:var(--white); border-radius:var(--radius);
  border:1.5px solid var(--border); overflow:hidden;
  box-shadow:var(--shadow); display:flex; flex-direction:column;
  transition:transform .28s ease, box-shadow .28s ease, border-color .28s;
}
.wisata-card:hover {
  transform:translateY(-5px); box-shadow:var(--shadow-hover);
  border-color:var(--border-hover);
}
.wisata-card[data-hidden="true"] { display:none; }

.wc-img {
  position:relative; height:200px; overflow:hidden;
}
.wc-img img { transition:transform .45s ease; }
.wisata-card:hover .wc-img img { transform:scale(1.06); }
.wc-cat {
  position:absolute; top:12px; left:12px;
  font-size:9px; font-weight:600; text-transform:uppercase; letter-spacing:.05em;
  color:var(--white); background:rgba(20,14,8,0.60);
  backdrop-filter:blur(6px); padding:3px 9px; border-radius:99px;
}
.wc-rating {
  position:absolute; top:12px; right:12px;
  display:flex; align-items:center; gap:4px;
  background:rgba(255,255,255,0.92); border-radius:99px; padding:3px 8px;
  font-size:10px; font-weight:600; color:var(--text);
}
.wc-rating i { color:var(--orange); font-size:9px; }

.wc-body { padding:16px; flex:1; display:flex; flex-direction:column; }
.wc-name {
  font-size:14px; font-weight:600; color:var(--text);
  margin-bottom:4px; line-height:1.3;
}
.wc-loc {
  font-size:11px; color:var(--orange); font-weight:500;
  display:flex; align-items:center; gap:4px; margin-bottom:8px;
}
.wc-loc i { font-size:10px; }
.wc-desc {
  font-size:11px; color:var(--muted); line-height:1.6;
  flex:1; margin-bottom:12px;
}
.wc-actions {
  display:flex; gap:8px; align-items:center;
}

/* Detail button */
.btn-detail {
  font-family:'Poppins',sans-serif;
  font-size:11px; font-weight:500;
  background:var(--orange); color:var(--white);
  border:none; padding:7px 16px; border-radius:99px; cursor:pointer;
  display:inline-flex; align-items:center; gap:5px;
  transition:all .22s ease;
}
.btn-detail:hover {
  background:var(--orange-dark);
  box-shadow:0 4px 14px var(--orange-glow);
}

/* Maps button */
.btn-maps {
  font-family:'Poppins',sans-serif;
  font-size:11px; font-weight:500; color:var(--text);
  background:var(--light); border:1.5px solid var(--border);
  padding:6px 13px; border-radius:99px; cursor:pointer;
  display:inline-flex; align-items:center; gap:5px;
  transition:all .22s ease;
}
.btn-maps i { color:var(--orange); font-size:11px; transition:transform .22s; }
.btn-maps:hover {
  background:var(--orange); color:var(--white); border-color:var(--orange);
  box-shadow:0 4px 14px var(--orange-glow);
}
.btn-maps:hover i { color:var(--white); transform:scale(1.1); }

/* empty state */
.no-results {
  grid-column:1/-1; text-align:center; padding:48px 0;
  color:var(--muted); font-size:13px;
}
.no-results i { font-size:32px; color:var(--orange-light); display:block; margin-bottom:12px; }

/* ── EVENT WISATA ────────────────────────────────── */
.event-list { display:flex; flex-direction:column; gap:12px; margin-top:20px; }
.event-card {
  background:var(--white); border-radius:var(--radius-sm);
  border:1.5px solid var(--border); overflow:hidden;
  display:grid; grid-template-columns:90px auto 1fr auto;
  align-items:center; box-shadow:var(--shadow); position:relative;
  transition:transform .26s ease, box-shadow .26s ease, border-color .26s;
}
.event-card:hover {
  transform:translateY(-3px); box-shadow:var(--shadow-hover);
  border-color:var(--border-hover);
}
.event-card::before {
  content:''; position:absolute; left:0; top:0; bottom:0;
  width:4px; background:var(--orange);
}
.ec-poster { height:90px; overflow:hidden; }
.ec-poster img { transition:transform .4s ease; }
.event-card:hover .ec-poster img { transform:scale(1.08); }
.ec-date { text-align:center; padding:0 16px; min-width:60px; }
.ec-day {
  font-size:26px; font-weight:700; color:var(--orange); line-height:1;
}
.ec-month { font-size:10px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:var(--muted); }
.ec-divider { width:1px; height:50px; background:var(--border); flex-shrink:0; }
.ec-body { padding:14px 18px; flex:1; }
.ec-cat {
  font-size:10px; font-weight:600; text-transform:uppercase; letter-spacing:.05em;
  color:var(--orange); margin-bottom:3px;
}
.ec-name { font-size:14px; font-weight:600; color:var(--text); margin-bottom:4px; line-height:1.3; }
.ec-desc { font-size:11px; color:var(--muted); line-height:1.5; margin-bottom:5px; }
.ec-info { font-size:11px; color:var(--muted); display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
.ec-info span { display:flex; align-items:center; gap:4px; }
.ec-info i { font-size:10px; }
.ec-action { padding:0 20px; flex-shrink:0; }
.btn-event {
  font-family:'Poppins',sans-serif;
  font-size:11px; font-weight:500; color:var(--orange-dark);
  background:var(--orange-light); border:1.5px solid rgba(255,156,39,0.30);
  padding:8px 16px; border-radius:99px;
  display:inline-flex; align-items:center; gap:5px;
  transition:all .22s ease; white-space:nowrap;
}
.btn-event i { font-size:10px; transition:transform .22s; }
.btn-event:hover {
  background:var(--orange); color:var(--white); border-color:var(--orange);
  box-shadow:0 4px 16px var(--orange-glow);
}
.btn-event:hover i { transform:translate(2px,-2px); }

/* ── GALLERY ─────────────────────────────────────── */
.gallery-masonry {
  columns:3; gap:14px; margin-top:20px;
}
.gal-item {
  break-inside:avoid; margin-bottom:14px;
  border-radius:var(--radius-sm); overflow:hidden;
  position:relative; cursor:pointer; box-shadow:var(--shadow);
  transition:transform .3s ease, box-shadow .3s ease;
}
.gal-item:hover { transform:translateY(-4px); box-shadow:var(--shadow-hover); }
.gal-item img { display:block; width:100%; transition:transform .45s ease; }
.gal-item:hover img { transform:scale(1.06); }
.gal-overlay {
  position:absolute; inset:0;
  background:linear-gradient(to top, rgba(20,14,8,0.72) 0%, transparent 52%);
  opacity:0; transition:opacity .3s;
  display:flex; align-items:flex-end; padding:14px;
}
.gal-item:hover .gal-overlay { opacity:1; }
.gal-caption { color:#fff; font-size:12px; font-weight:500; }
.gal-zoom {
  position:absolute; top:50%; left:50%; transform:translate(-50%,-50%) scale(0.6);
  width:40px; height:40px; border-radius:50%;
  background:rgba(255,255,255,0.90);
  display:flex; align-items:center; justify-content:center;
  color:var(--text); font-size:14px;
  opacity:0; transition:all .3s ease; pointer-events:none;
}
.gal-item:hover .gal-zoom { opacity:1; transform:translate(-50%,-50%) scale(1); }

/* ── LIGHTBOX ────────────────────────────────────── */
.lightbox {
  position:fixed; inset:0; z-index:999;
  background:rgba(15,12,9,0.86);
  backdrop-filter:blur(14px) saturate(0.8);
  -webkit-backdrop-filter:blur(14px) saturate(0.8);
  display:flex; align-items:center; justify-content:center;
  padding:24px;
  opacity:0; pointer-events:none; transition:opacity .35s ease;
}
.lightbox.active { opacity:1; pointer-events:all; }
.lightbox-inner {
  position:relative; max-width:860px; width:100%;
  transform:scale(0.92) translateY(16px); opacity:0;
  transition:transform .38s cubic-bezier(0.34,1.56,0.64,1), opacity .35s ease;
}
.lightbox.active .lightbox-inner { transform:scale(1) translateY(0); opacity:1; }
.lightbox-img {
  width:100%; max-height:80vh; object-fit:contain;
  border-radius:var(--radius);
  box-shadow:0 32px 80px rgba(0,0,0,0.5);
  display:block; transition:opacity .18s ease;
}
.lightbox-caption {
  text-align:center; margin-top:14px;
  font-size:13px; color:rgba(255,255,255,0.75); font-weight:500;
}
.lightbox-close {
  position:absolute; top:-14px; right:-14px;
  width:38px; height:38px; border-radius:50%;
  background:var(--white); border:none; cursor:pointer;
  display:flex; align-items:center; justify-content:center;
  font-size:16px; color:var(--text);
  box-shadow:0 4px 16px rgba(0,0,0,0.22);
  transition:background .2s, transform .2s;
}
.lightbox-close:hover { background:var(--orange); color:var(--white); transform:scale(1.1); }
.lightbox-nav {
  position:absolute; top:50%; transform:translateY(-50%);
  width:40px; height:40px; border-radius:50%;
  background:rgba(255,255,255,0.12); border:1.5px solid rgba(255,255,255,0.2);
  cursor:pointer; display:flex; align-items:center; justify-content:center;
  color:#fff; font-size:16px; backdrop-filter:blur(4px);
  transition:background .2s, border-color .2s;
}
.lightbox-nav:hover { background:var(--orange); border-color:var(--orange); }
.lightbox-prev { left:-56px; }
.lightbox-next { right:-56px; }

/* ── CLOSING / CTA STRIP ─────────────────────────── */
.cta-strip {
  background:var(--cream);
  border-top:1px solid var(--border);
  margin-top:64px; padding:52px 24px;
  text-align:center; position:relative; overflow:hidden;
}
.cta-strip::before {
  content:''; position:absolute; width:500px; height:500px; border-radius:50%;
  background:var(--orange-light); filter:blur(80px);
  top:-200px; right:-100px; pointer-events:none;
}
.cta-title {
  font-size:28px; font-weight:700; color:var(--text); margin-bottom:10px;
  position:relative; z-index:1;
}
.cta-sub {
  font-size:13px; color:var(--muted); max-width:480px;
  margin:0 auto 24px; line-height:1.7;
  position:relative; z-index:1;
}
.cta-source {
  font-size:11px; color:var(--subtle);
  position:relative; z-index:1;
}
.cta-source a { color:var(--orange); }
.cta-source a:hover { text-decoration:underline; }

/* ── FOOTER ──────────────────────────────────────── */
footer { background:#111; color:#fff; }
.footer-inner {
  max-width:1200px; margin:0 auto; padding:36px 24px 24px;
  display:flex; justify-content:space-between; gap:48px; flex-wrap:wrap;
}
.footer-logo { font-size:18px; font-weight:700; margin-bottom:8px; }
.footer-logo span { color:var(--orange); }
.footer-desc { font-size:12px; color:#9ca3af; max-width:280px; line-height:1.6; }
.footer-contact h4 { font-size:13px; font-weight:600; margin-bottom:10px; }
.footer-contact p { font-size:12px; color:#9ca3af; margin-bottom:4px; }
.footer-bottom {
  border-top:1px solid #1f1f1f; padding:14px 24px;
  text-align:center; font-size:11px; color:#6b7280;
}

/* ── ANIMATIONS ──────────────────────────────────── */
@keyframes fadeUp   { from { opacity:0; transform:translateY(28px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeLeft { from { opacity:0; transform:translateX(-28px); } to { opacity:1; transform:translateX(0); } }
@keyframes fadeRight{ from { opacity:0; transform:translateX(28px); } to { opacity:1; transform:translateX(0); } }

.reveal {
  opacity:0; transform:translateY(28px);
  transition:opacity .55s ease, transform .55s ease;
}
.reveal.from-left  { transform:translateX(-28px); }
.reveal.from-right { transform:translateX(28px); }
.reveal.visible { opacity:1; transform:translate(0,0); }

/* ── RESPONSIVE ──────────────────────────────────── */
@media(max-width:1024px) {
  .explore-grid { grid-template-columns:repeat(2,1fr); }
  .stats-grid   { grid-template-columns:repeat(3,1fr); }
  .gallery-masonry { columns:2; }
  .lightbox-prev { left:-10px; }
  .lightbox-next { right:-10px; }
}
@media(max-width:768px) {
  .hero { height:420px; }
  .hero-title { font-size:34px; }
  .hero-float-card { display:none; }
  .explore-grid { grid-template-columns:1fr; }
  .stats-grid { grid-template-columns:repeat(2,1fr); }
  .event-card { grid-template-columns:1fr auto; grid-template-rows:auto auto; }
  .ec-poster { display:none; }
  .ec-action { padding:0 14px; }
  .nav-center ul { gap:0; }
  .nav-center a { padding:6px 8px; font-size:12px; }
}
@media(max-width:480px) {
  .nav-center { display:none; }
  .hero-title { font-size:28px; }
  .gallery-masonry { columns:1; }
  .stats-grid { grid-template-columns:repeat(2,1fr); }
  .explore-grid { grid-template-columns:1fr; }
  .event-card { grid-template-columns:1fr; }
  .ec-action { padding:0 14px 14px; }
}
</style>
<body>
<?php include '../component/navbar.php' ?>

<section class="hero">
  <div class="hero-img-bg"></div>
  <div class="hero-blob b1"></div>
  <div class="hero-blob b2"></div>

  <div class="hero-float-card">
    <div class="hfc-icon"><i class="fa-solid fa-mountain-sun"></i></div>
    <div class="hfc-text">
      <div class="stat-num"><?= $totalWisata ?>+</div>
<div class="stat-lbl">Total Destinasi Wisata</div>
    </div>
  </div>
  <div class="hero-float-card card2">
    <div class="hfc-icon"><i class="fa-solid fa-star"></i></div>
    <div class="hfc-text">
      <div class="hfc-num">
    <?= $rataRating ?: '0.0' ?>
</div>
      <div class="hfc-label">Rating Rata-rata</div>
    </div>
  </div>

  <div class="hero-content">
    <div class="hero-eyebrow"><i class="fa-solid fa-compass"></i> Jelajahi Malang Raya</div>
    <h1 class="hero-title">Wisata Alam &<br><em>Petualangan</em> Terbaik</h1>
    <p class="hero-sub">Dari air terjun tersembunyi, pantai laut selatan, hingga kota tua bersejarah Malang Raya menyimpan destinasi untuk setiap jiwa penjelajah.</p>
    <div class="hero-chips">
      <span class="hero-chip"><i class="fa-solid fa-water"></i> Air Terjun</span>
      <span class="hero-chip"><i class="fa-solid fa-umbrella-beach"></i> Pantai</span>
      <span class="hero-chip"><i class="fa-solid fa-mountain"></i> Pegunungan</span>
      <span class="hero-chip"><i class="fa-solid fa-building-columns"></i> Sejarah</span>
    </div>
  </div>
</section>

<!-- ══ FILTER BAR ════════════════════════════════════ -->
<div class="filter-wrap">
  <div class="filter-inner">
    <span class="filter-label">Filter:</span>
    <button class="filter-btn active" data-filter="semua">Semua</button>
    <button class="filter-btn" data-filter="alam">Alam</button>
    <button class="filter-btn" data-filter="pantai">Pantai</button>
    <button class="filter-btn" data-filter="edukasi">Edukasi</button>
    <button class="filter-btn" data-filter="kota">Kota</button>
    <button class="filter-btn" data-filter="sejarah">Sejarah</button>
    <button class="filter-btn" data-filter="pegunungan">Pegunungan</button>
    <button class="filter-btn" data-filter="air-terjun">Air Terjun</button>
    <button class="filter-btn" data-filter="keluarga">Keluarga</button>
  </div>
</div>

<!-- ══ QUICK STATS ════════════════════════════════════ -->
<div class="wrap section-gap">
  <div class="sec-eyebrow">Data Wisata</div>
  <h2 class="sec-title">Malang Raya dalam Angka</h2>
  <p class="sec-sub">
    Ribuan wisatawan datang setiap tahun untuk menikmati
    kekayaan alam dan budaya Malang Raya.
  </p>

  <div class="stats-grid reveal">

    <div class="stat-card">
      <div class="stat-icon">
        <i class="fa-solid fa-map-location-dot"></i>
      </div>
      <div class="stat-num"><?= $totalWisata ?></div>
      <div class="stat-lbl">Total Destinasi Wisata</div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">
        <i class="fa-solid fa-leaf"></i>
      </div>
      <div class="stat-num"><?= $totalAlam ?></div>
      <div class="stat-lbl">Wisata Alam & Pegunungan</div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">
        <i class="fa-solid fa-umbrella-beach"></i>
      </div>
      <div class="stat-num"><?= $totalPantai ?></div>
      <div class="stat-lbl">Pantai Laut Selatan</div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">
        <i class="fa-solid fa-building-columns"></i>
      </div>
      <div class="stat-num"><?= $totalSejarah ?></div>
      <div class="stat-lbl">Museum & Wisata Sejarah</div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">
        <i class="fa-solid fa-users"></i>
      </div>
      <div class="stat-num">
    <?= number_format($rataPengunjung,0,",",".") ?>
</div>

<div class="stat-lbl">
    Rata-rata Pengunjung
</div>
    </div>

  </div>
</div>

<!-- ══ DESTINASI POPULER (Horizontal Showcase) ════════ -->
<div class="wrap section-gap">
  <div class="sec-eyebrow">Destinasi Populer</div>
  <h2 class="sec-title">Pilihan Terfavorit Wisatawan</h2>
  <p class="sec-sub">Destinasi yang paling banyak dikunjungi dan direkomendasikan di Malang Raya.</p>

  <div class="showcase-strip reveal">

<?php while($row = mysqli_fetch_assoc($wisataPopuler)): ?>

<div class="showcase-card">

    <img
        src="../assets/uploads/<?= $row['gambar']; ?>"
        alt="<?= $row['nama']; ?>"
    >

    <div class="showcase-overlay"></div>

    <div class="showcase-info">

        <span class="sc-badge">
            <?= ucfirst($row['kategori']); ?>
        </span>

        <div class="sc-name">
            <?= $row['nama']; ?>
        </div>

        <div class="sc-loc">
            <i class="fa-solid fa-location-dot"></i>
            <?= $row['lokasi']; ?>
        </div>

    </div>

    <div class="showcase-cta">

        <a
        href="http://localhost:8080/PJBL%20smt%202/src/pages/detail%20pages/detail_wisata.php?slug=<?= $row['id']; ?>"
        class="btn-sc">

            <i class="fa-solid fa-arrow-right"></i>
            Jelajahi

        </a>

    </div>

</div>

<?php endwhile; ?>

</div>
</div>

<!-- ══ EXPLORE WISATA (filterable grid) ══════════════ -->
<div class="wrap section-gap">
  <div class="sec-eyebrow">Eksplorasi Destinasi</div>
  <h2 class="sec-title">Semua Wisata Malang Raya</h2>
  <p class="sec-sub">Gunakan filter di atas untuk menemukan destinasi sesuai minat perjalananmu.</p>

  <div class="explore-grid" id="explore-grid">

<?php while($row = mysqli_fetch_assoc($semuaWisata)): ?>

<div class="wisata-card reveal"
     data-category="<?= strtolower($row['kategori']) ?>">

    <div class="wc-img">

        <img src="../assets/uploads/<?= $row['gambar'] ?>"
             alt="<?= $row['nama'] ?>">

        <span class="wc-cat">
            <?= ucfirst($row['kategori']) ?>
        </span>

        <span class="wc-rating">
            <i class="fa-solid fa-star"></i>
            <?= $row['rating'] ?>
        </span>

    </div>

    <div class="wc-body">

        <div class="wc-name">
            <?= $row['nama'] ?>
        </div>

        <div class="wc-loc">
            <i class="fa-solid fa-location-dot"></i>
            <?= $row['lokasi'] ?>
        </div>

        <div class="wc-desc">
            <?= substr(strip_tags($row['deskripsi']),0,150) ?>...
        </div>

        <div class="wc-actions">

            <a href="./detail pages/detail_wisata.php?slug=<?= $row['id'] ?>"
               class="btn-detail">

                <i class="fa-solid fa-circle-info"></i>
                Detail
            </a>

            <a href="<?= $row['maps_link'] ?>"
               target="_blank"
               rel="noopener"
               class="btn-maps">

                <i class="fa-solid fa-map-location-dot"></i>
                Maps
            </a>

        </div>

    </div>

</div>

<?php endwhile; ?>

<div class="no-results" style="display:none;">
    <i class="fa-solid fa-binoculars"></i>
    Tidak ada destinasi untuk kategori ini saat ini.
</div>

</div>
</div>


<!-- ══ LIGHTBOX ═══════════════════════════════════════ -->
<div id="lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Galeri wisata">
  <div class="lightbox-inner">
    <button id="lb-close" class="lightbox-close" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
    <button id="lb-prev" class="lightbox-nav lightbox-prev" aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>
    <img id="lb-img" class="lightbox-img" src="" alt="">
    <button id="lb-next" class="lightbox-nav lightbox-next" aria-label="Berikutnya"><i class="fa-solid fa-chevron-right"></i></button>
    <div id="lb-caption" class="lightbox-caption"></div>
  </div>
</div>

<!-- ══ CTA STRIP ══════════════════════════════════════ -->
<div class="cta-strip">
  <div class="reveal">
    <h2 class="cta-title">Siap Menjelajah Malang Raya?</h2>
    <p class="cta-sub">Dari puncak gunung hingga tepi pantai laut selatan, setiap sudut Malang Raya menyimpan keindahan yang menanti untuk ditemukan.</p>
    <p class="cta-source">
      Data destinasi dari:
      <a href="https://malangkota.go.id" target="_blank" rel="noopener">malangkota.go.id</a> &
      <a href="https://malangkab.go.id" target="_blank" rel="noopener">malangkab.go.id</a>
    </p>
  </div>
</div>

<?php include '../component/footer.php' ?>
<?php include '../component/backToTop.php' ?>
<script src="../js/wisata.js"></script>
</body>
</html>