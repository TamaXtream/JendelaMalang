<?php
require_once '../backend/koneksi.php';                   

// Event budaya
$event = mysqli_query($conn,"
    SELECT *
    FROM budaya_event
    ORDER BY tanggal_event ASC
");

// Kategori budaya
$kategoriBudaya = mysqli_query($conn,"
    SELECT *
    FROM budaya_artikel
    ORDER BY nama ASC
");

/* =========================
   STATISTIK
========================= */

// Total seluruh objek budaya
$totalBudaya = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT COUNT(*) as total
        FROM budaya_detail
    ")
);

// Seni Tari, Teater & Sastra
$totalSeni = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT COUNT(*) as total
        FROM budaya_detail d
        JOIN budaya_artikel a
        ON d.kategori_id = a.id
        WHERE a.nama='Seni Tari, Teater & Sastra'
    ")
);

// Adat Istiadat + Ritus
$totalAdatRitus = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT COUNT(*) as total
        FROM budaya_detail d
        JOIN budaya_artikel a
        ON d.kategori_id = a.id
        WHERE a.nama IN ('Adat Istiadat','Ritus')
    ")
);

// Cagar Budaya
$totalCagar = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT COUNT(*) as total
        FROM budaya_detail d
        JOIN budaya_artikel a
        ON d.kategori_id = a.id
        WHERE a.nama='Cagar Budaya'
    ")
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seni & Budaya Malang — JendelaMalang</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 
</head>
<style>
  /* ══════════════════════════════════════════════════
   JendelaMalang — budaya.css
   Palette: white, cream, orange, soft grey, dark text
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

  --shadow:       0 8px 32px rgba(0,0,0,0.08);
  --shadow-hover: 0 20px 48px rgba(0,0,0,0.16);

  --radius:    18px;
  --radius-sm: 12px;
  --radius-xs:  8px;
}

/* ── BASE RESET ──────────────────────────────────── */
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior: smooth; }

body {
  font-family: 'Poppins', sans-serif;
  background: var(--light);
  color: var(--text);
  overflow-x: hidden;
}

img { display:block; width:100%; height:100%; object-fit:cover; }

::-webkit-scrollbar { width:5px; }
::-webkit-scrollbar-thumb { background: var(--orange-light); border-radius:99px; }

/* ── NAV ─────────────────────────────────────────── */
header {
  position: sticky; top:0; z-index:200;
  background: rgba(248,247,245,0.92);
  backdrop-filter: blur(18px);
  -webkit-backdrop-filter: blur(18px);
  border-bottom: 1px solid var(--border);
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
  font-size:13px; font-weight:500; text-decoration:none; color:var(--muted);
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
  position:relative; min-height:480px;
  display:flex; align-items:flex-end;
  overflow:hidden;
}
.hero-bg {
  position:absolute; inset:0;
  background:
    linear-gradient(to bottom, rgba(248,247,245,0) 0%, rgba(248,247,245,0.15) 40%, rgba(248,247,245,0.88) 80%, rgba(248,247,245,1) 100%),
    linear-gradient(135deg, rgba(255,156,39,0.08) 0%, transparent 50%);
  background-color: #ede5d8;
  z-index:1;
}

.hero-ring {
  position:absolute; border-radius:50%;
  border:1.5px solid rgba(255,156,39,0.18);
  z-index:2; animation:spin 32s linear infinite;
}
.hero-ring.r1 { width:340px; height:340px; top:-80px; right:8%; }
.hero-ring.r2 { width:200px; height:200px; top:60px; right:calc(8% + 70px); animation-duration:20s; animation-direction:reverse; }
.hero-ring.r3 { width:80px;  height:80px;  top:20px; right:calc(8% + 130px); animation-duration:14s; }

@keyframes spin { to { transform:rotate(360deg); } }

.hero-collage {
  position:absolute; right:5%; top:20px; bottom:20px; width:42%;
  display:grid; grid-template-columns:1fr 1fr; grid-template-rows:1fr 1fr;
  gap:10px; z-index:3;
}
.hero-img {
  border-radius:var(--radius-sm); overflow:hidden;
  box-shadow: 0 12px 40px rgba(0,0,0,0.18);
}
.hero-img.tall { grid-row: span 2; }
.hero-img img { transition:transform .6s ease; }
.hero-img:hover img { transform:scale(1.04); }

.blob {
  position:absolute; border-radius:50%; filter:blur(60px);
  pointer-events:none; z-index:2;
  animation:float 7s ease-in-out infinite;
}
.blob.b1 { width:280px; height:280px; background:rgba(255,156,39,0.10); top:40px; right:48%; }
.blob.b2 { width:180px; height:180px; background:rgba(255,156,39,0.07); bottom:60px; right:10%; animation-delay:-3s; }

@keyframes float { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-18px); } }

.hero-content {
  position:relative; z-index:5;
  max-width:1200px; margin:0 auto; width:100%;
  padding:0 24px 48px;
  animation: fadeUp .7s .1s both;
}
.hero-eyebrow {
  display:inline-flex; align-items:center; gap:6px;
  font-size:11px; font-weight:600; letter-spacing:.07em; text-transform:uppercase;
  color:var(--orange); background:var(--orange-light);
  padding:4px 12px; border-radius:99px; margin-bottom:14px;
}
.hero-title {
  font-size:46px; font-weight:700; line-height:1.15; color:var(--text);
  max-width:520px; margin-bottom:14px;
}
.hero-title em { font-style:italic; color:var(--orange); }
.hero-sub {
  font-size:13px; color:var(--muted); max-width:440px;
  line-height:1.7; margin-bottom:24px;
}
.hero-pills { display:flex; flex-wrap:wrap; gap:8px; }
.hero-pill {
  font-size:11px; font-weight:500; color:var(--muted);
  background:var(--white); border:1px solid var(--border);
  padding:5px 12px; border-radius:99px;
  display:flex; align-items:center; gap:5px;
}
.hero-pill i { color:var(--orange); font-size:10px; }

/* ── STAT BAND ───────────────────────────────────── */
.stat-band {
  background: var(--white);
  border-top: 1px solid var(--border);
  border-bottom: 1px solid var(--border);
}
.stat-band-inner {
  max-width:1200px; margin:0 auto; padding:24px;
  display:grid; grid-template-columns:repeat(4,1fr);
}
.stat-item {
  text-align:center; padding:12px 16px;
  border-right:1px solid var(--border);
}
.stat-item:last-child { border-right:none; }
.stat-num {
  font-size:32px; font-weight:700; color:var(--orange); line-height:1;
}
.stat-label { font-size:11px; color:var(--muted); margin-top:4px; line-height:1.4; }

/* ── LAYOUT HELPERS ──────────────────────────────── */
.wrap { max-width:1200px; margin:0 auto; padding:0 24px; }
.section-gap { margin-top:64px; }

.sec-eyebrow {
  font-size:10px; font-weight:600; text-transform:uppercase;
  letter-spacing:.08em; color:var(--orange);
  display:flex; align-items:center; gap:8px; margin-bottom:10px;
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

/* ── HIGHLIGHT ALTERNATING SPLIT ─────────────────── */
.highlight-list { display:flex; flex-direction:column; gap:40px; margin-top:32px; }

.highlight-row {
  display:grid; grid-template-columns:1fr 1fr; gap:32px;
  align-items:center;
}
.highlight-row.reverse { direction:rtl; }
.highlight-row.reverse > * { direction:ltr; }

.hl-img-wrap {
  border-radius:var(--radius); overflow:hidden;
  height:300px; position:relative;
  box-shadow:var(--shadow);
}
.hl-img-wrap img { transition:transform .5s ease; }
.hl-img-wrap:hover img { transform:scale(1.05); }

.hl-tag {
  position:absolute; top:14px; left:14px;
  font-size:10px; font-weight:600; text-transform:uppercase; letter-spacing:.05em;
  color:var(--white); background:rgba(26,26,26,0.60);
  backdrop-filter:blur(6px); padding:3px 10px; border-radius:99px; z-index:2;
}
.hl-content { padding:8px 0; }
.hl-num {
  font-size:52px; font-weight:700; color:var(--orange-light);
  line-height:1; margin-bottom:-8px; user-select:none;
}
.hl-title {
  font-size:22px; font-weight:600; color:var(--text);
  margin-bottom:10px; line-height:1.3;
}
.hl-desc { font-size:13px; color:var(--muted); line-height:1.7; margin-bottom:14px; }
.hl-tag-row { display:flex; flex-wrap:wrap; gap:6px; }
.hl-badge {
  font-size:10px; font-weight:500; padding:3px 10px;
  border-radius:99px; background:var(--orange-light);
  color:var(--orange-dark); border:1px solid rgba(255,156,39,0.2);
}

/* ── QUOTE SECTION ───────────────────────────────── */
.quote-section {
  background: var(--cream);
  border-top: 1px solid var(--border);
  border-bottom: 1px solid var(--border);
  margin-top:64px; padding:56px 24px;
  position:relative; overflow:hidden;
}
.quote-section::before {
  content:'';
  position:absolute; width:500px; height:500px; border-radius:50%;
  background:var(--orange-light); filter:blur(80px);
  top:-200px; right:-100px; pointer-events:none;
}
.quote-inner { max-width:800px; margin:0 auto; text-align:center; position:relative; z-index:1; }
.quote-mark {
  font-size:96px; line-height:.8; color:var(--orange);
  opacity:.22; user-select:none; margin-bottom:8px;
}
.quote-text {
  font-size:22px; font-style:italic; line-height:1.7;
  color:var(--text); margin-bottom:16px;
}
.quote-source {
  font-size:12px; color:var(--muted);
  display:flex; align-items:center; justify-content:center; gap:8px;
}
.quote-source::before, .quote-source::after {
  content:''; width:32px; height:1px; background:var(--border);
}

/* ── EVENT SECTION ───────────────────────────────── */
.event-grid { display:flex; flex-direction:column; gap:14px; margin-top:24px; }

.event-banner {
  background:var(--white); border-radius:var(--radius-sm);
  border:1.5px solid var(--border);
  display:grid; grid-template-columns:80px auto 1fr auto auto;
  align-items:center; gap:0; overflow:hidden; position:relative;
  box-shadow:var(--shadow);
  transition:transform .26s ease, box-shadow .26s ease, border-color .26s;
}
.event-banner:hover {
  transform:translateY(-3px);
  box-shadow:var(--shadow-hover);
  border-color:var(--border-hover);
}
.event-banner::before {
  content:''; position:absolute; left:0; top:0; bottom:0;
  width:4px; background:var(--orange);
}

/* Event poster image */
.event-poster {
  width: 450px;; height: 120px; flex-shrink:0; overflow:hidden; position:relative;
  position: relative; left: 190px; border-radius: 10px;
}
.event-poster img {
  width:100%; height:100%; object-fit:cover;
  transition:transform .4s ease;
}
.event-banner:hover .event-poster img { transform:scale(1.08); }

.event-date {
  text-align:center; min-width:56px; padding:0 14px;
}
.event-day {
  font-size:26px; font-weight:700; color:var(--orange); line-height:1;
}
.event-month {
  font-size:10px; font-weight:600; text-transform:uppercase;
  letter-spacing:.06em; color:var(--muted);
}
.event-divider {
  width:1px; height:50px; background:var(--border); flex-shrink:0;
}
.event-body { flex:1; padding:16px 20px !important; 
  max-width: 350px;
}
.event-cat {
  font-size:10px; font-weight:600; text-transform:uppercase;
  letter-spacing:.05em; color:var(--orange); margin-bottom:3px;
}
.event-name {
  font-size:14px; font-weight:600; color:var(--text);
  margin-bottom:4px; line-height:1.3;
}
.event-desc {
  font-size:11px; color:var(--muted); line-height:1.5; margin-bottom:5px;
}
.event-info {
  font-size:11px; color:var(--muted);
  display:flex; align-items:center; gap:12px; flex-wrap:wrap;
}
.event-info span { display:flex; align-items:center; gap:4px; }
.event-info i { font-size:10px; }
.event-action { flex-shrink:0; padding:0 22px; }

/* CTA button */
.btn-event {
  font-family:'Poppins',sans-serif;
  font-size:11px; font-weight:500; color:var(--orange-dark);
  background:var(--orange-light); border:1.5px solid rgba(255,156,39,0.30);
  padding:8px 16px; border-radius:99px; text-decoration:none;
  display:inline-flex; align-items:center; gap:5px;
  transition:all .22s ease; white-space:nowrap;
}
.btn-event i { font-size:10px; transition:transform .22s; }
.btn-event:hover {
  background:var(--orange); color:var(--white);
  box-shadow:0 4px 16px var(--orange-glow);
  border-color:var(--orange);
}
.btn-event:hover i { transform:translate(2px,-2px); }

/* ── GALLERY MASONRY ─────────────────────────────── */
.gallery-masonry {
  columns:3; gap:14px; margin-top:24px;
}
.gal-item {
  break-inside:avoid; margin-bottom:14px; position:relative;
  border-radius:var(--radius-sm); overflow:hidden;
  box-shadow:var(--shadow); cursor:pointer;
  transition:transform .3s ease, box-shadow .3s ease;
}
.gal-item:hover { transform:translateY(-4px); box-shadow:var(--shadow-hover); }
.gal-item img { display:block; width:100%; transition:transform .45s ease; }
.gal-item:hover img { transform:scale(1.06); }

.gal-overlay {
  position:absolute; inset:0;
  background:linear-gradient(to top, rgba(26,26,26,0.72) 0%, transparent 52%);
  opacity:0; transition:opacity .3s;
  display:flex; align-items:flex-end; padding:14px;
}
.gal-item:hover .gal-overlay { opacity:1; }
.gal-caption { color:#fff; font-size:12px; font-weight:500; }

/* zoom icon on hover */
.gal-zoom {
  position:absolute; top:50%; left:50%; transform:translate(-50%,-50%) scale(0.6);
  width:40px; height:40px; border-radius:50%;
  background:rgba(255,255,255,0.92); display:flex; align-items:center; justify-content:center;
  color:var(--text); font-size:14px;
  opacity:0; transition:all .3s ease; pointer-events:none;
}
.gal-item:hover .gal-zoom { opacity:1; transform:translate(-50%,-50%) scale(1); }

/* ── LIGHTBOX ────────────────────────────────────── */
.lightbox {
  position:fixed; inset:0; z-index:999;
  background:rgba(15,12,9,0.85);
  backdrop-filter:blur(14px) saturate(0.8);
  -webkit-backdrop-filter:blur(14px) saturate(0.8);
  display:flex; align-items:center; justify-content:center;
  padding:24px;
  opacity:0; pointer-events:none;
  transition:opacity .35s ease;
}
.lightbox.active {
  opacity:1; pointer-events:all;
}
.lightbox-inner {
  position:relative; max-width:860px; width:100%;
  transform:scale(0.92) translateY(16px);
  transition:transform .38s cubic-bezier(0.34,1.56,0.64,1), opacity .35s ease;
  opacity:0;
}
.lightbox.active .lightbox-inner {
  transform:scale(1) translateY(0);
  opacity:1;
}
.lightbox-img {
  width:100%; max-height:80vh; object-fit:contain;
  border-radius:var(--radius);
  box-shadow:0 32px 80px rgba(0,0,0,0.5);
  display:block;
}
.lightbox-caption {
  text-align:center; margin-top:14px;
  font-size:13px; color:rgba(255,255,255,0.75);
  font-weight:500;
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

/* ── KOMUNITAS SECTION ───────────────────────────── */
.komunitas-grid {
  display:grid; grid-template-columns:repeat(3,1fr); gap:18px;
  margin-top:24px;
}
.komunitas-card {
  background:var(--white); border-radius:var(--radius-sm);
  border:1.5px solid var(--border); overflow:hidden;
  box-shadow:var(--shadow);
  transition:transform .28s ease, box-shadow .28s ease, border-color .28s;
  display:flex; flex-direction:column;
}
.komunitas-card:hover {
  transform:translateY(-5px);
  box-shadow:var(--shadow-hover);
  border-color:var(--border-hover);
}

/* community card image */
.kom-img {
  height:150px; overflow:hidden; position:relative; flex-shrink:0;
}
.kom-img img { transition:transform .45s ease; }
.komunitas-card:hover .kom-img img { transform:scale(1.06); }

.kom-body { padding:16px; flex:1; display:flex; flex-direction:column; }
.kom-name {
  font-size:14px; font-weight:600; color:var(--text); margin-bottom:5px;
  line-height:1.3;
}
.kom-loc {
  font-size:11px; color:var(--orange); font-weight:500;
  display:flex; align-items:center; gap:4px; margin-bottom:8px;
}
.kom-loc i { font-size:10px; }
.kom-desc {
  font-size:11px; color:var(--muted); line-height:1.6;
  flex:1; margin-bottom:12px;
}
.kom-tag {
  font-size:10px; font-weight:600; text-transform:uppercase;
  letter-spacing:.04em; color:var(--orange-dark);
  background:var(--orange-light); padding:3px 9px; border-radius:99px;
  display:inline-block; margin-bottom:12px;
}

/* Maps button */
.btn-maps {
  font-family:'Poppins',sans-serif;
  font-size:11px; font-weight:500; color:var(--text);
  background:var(--light); border:1.5px solid var(--border);
  padding:7px 13px; border-radius:99px; text-decoration:none;
  display:inline-flex; align-items:center; gap:5px;
  transition:all .22s ease; width:fit-content;
}
.btn-maps i { color:var(--orange); font-size:11px; transition:transform .22s; }
.btn-maps:hover {
  background:var(--orange); color:var(--white); border-color:var(--orange);
  box-shadow:0 4px 14px var(--orange-glow);
}
.btn-maps:hover i { color:var(--white); transform:scale(1.1); }

/* ── KATEGORI STRIP ──────────────────────────────── */
.kat-strip {
  display:grid; grid-template-columns:repeat(4,1fr); gap:14px;
  margin-top:24px;
}
.kat-card {
  background:var(--white); border-radius:var(--radius-sm);
  border:1.5px solid var(--border); overflow:hidden;
  box-shadow:var(--shadow);
  transition:transform .26s ease, box-shadow .26s ease, border-color .26s;
}
.kat-card:hover {
  transform:translateY(-4px);
  box-shadow:var(--shadow-hover);
  border-color:var(--border-hover);
}
.kat-img { height:120px; overflow:hidden; position:relative; }
.kat-img img { transition:transform .4s ease; }
.kat-card:hover .kat-img img { transform:scale(1.07); }
.kat-body { padding:14px 14px 16px; }
.kat-count {
  font-size:10px; font-weight:600; text-transform:uppercase;
  letter-spacing:.05em; color:var(--orange); margin-bottom:4px;
}
.kat-name { font-size:14px; font-weight:600; color:var(--text); margin-bottom:6px; }
.kat-desc { font-size:11px; color:var(--muted); line-height:1.55; margin-bottom:10px; }
.kat-link {
  font-size:11px; font-weight:500; color:var(--orange);
  text-decoration:none; display:inline-flex; align-items:center; gap:4px;
  transition:gap .2s;
}
.kat-link:hover { gap:7px; }

.kat-strip-2 { grid-template-columns:repeat(3,1fr); }

/* ── CLOSING ─────────────────────────────────────── */
.closing {
  background:var(--cream);
  border-top:1px solid var(--border);
  margin-top:64px; padding:52px 24px 56px;
  text-align:center;
}
.closing-title {
  font-size:28px; font-weight:700; color:var(--text); margin-bottom:10px;
}
.closing-sub {
  font-size:13px; color:var(--muted); max-width:500px;
  margin:0 auto 20px; line-height:1.7;
}
.closing-source { font-size:11px; color:var(--subtle); }
.closing-source a { color:var(--orange); text-decoration:none; }
.closing-source a:hover { text-decoration:underline; }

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

/* stagger event banners */
.event-banner:nth-child(1) { transition-delay:.05s; }
.event-banner:nth-child(2) { transition-delay:.12s; }
.event-banner:nth-child(3) { transition-delay:.20s; }

/* ── RESPONSIVE ──────────────────────────────────── */
@media(max-width:1024px) {
  .hero-collage { width:38%; }
  .gallery-masonry { columns:2; }
  .komunitas-grid { grid-template-columns:repeat(2,1fr); }
  .kat-strip { grid-template-columns:repeat(2,1fr); }
  .kat-strip-2 { grid-template-columns:repeat(2,1fr); }
  .stat-band-inner { grid-template-columns:repeat(2,1fr); }
  .stat-item { border-right:none; border-bottom:1px solid var(--border); }
  .event-banner { grid-template-columns:60px auto 1fr auto; }
  .lightbox-prev { left:-12px; }
  .lightbox-next { right:-12px; }
}
@media(max-width:768px) {
  .hero { min-height:auto; padding-top:40px; }
  .hero-collage { display:none; }
  .hero-title { font-size:32px; }
  .highlight-row, .highlight-row.reverse { grid-template-columns:1fr; direction:ltr; }
  .hl-img-wrap { height:220px; }
  .event-banner { grid-template-columns:1fr auto; grid-template-rows:auto auto; }
  .event-poster { display:none; }
  .event-date { padding:12px 16px; }
  .event-action { grid-column:2; padding:0 16px; }
  .komunitas-grid { grid-template-columns:1fr; }
  .gallery-masonry { columns:2; }
  .nav-center ul { gap:0; }
  .nav-center a { padding:6px 8px; font-size:12px; }
  .kat-strip, .kat-strip-2 { grid-template-columns:1fr 1fr; }
}
@media(max-width:480px) {
  .nav-center { display:none; }
  .hero-title { font-size:26px; }
  .gallery-masonry { columns:1; }
  .kat-strip, .kat-strip-2 { grid-template-columns:1fr; }
  .stat-band-inner { grid-template-columns:repeat(2,1fr); }
  .quote-text { font-size:17px; }
  .event-banner { grid-template-columns:1fr; }
  .event-action { padding:0 16px 14px; }
}
</style>
<body>

<?php include '../component/navbar.php' ?>
<section class="hero">
  <div class="hero-bg"></div>

  <!-- decorative rings -->
  <div class="hero-ring r1"></div>
  <div class="hero-ring r2"></div>
  <div class="hero-ring r3"></div>

  <!-- floating blur blobs -->
  <div class="blob b1"></div>
  <div class="blob b2"></div>

  <!-- collage images (desktop) -->
  <div class="hero-collage">
    <div class="hero-img tall">
      <img src="../assets/tariTopeng.jpg" alt="Tari Topeng Malang">
    </div>
    <div class="hero-img">
      <img src="../assets/batikk.jpg" alt="Batik Malangan">
    </div>
    <div class="hero-img">
      <img src="../assets/jaranan.jpg" alt="Jaranan Malang">
    </div>
  </div>

  <div class="hero-content">
    <div class="hero-eyebrow"><i class="fa-solid fa-masks-theater"></i> Warisan Budaya</div>
    <h1 class="hero-title">Seni & Budaya<br><em>Kota Malang</em></h1>
    <p class="hero-sub">Kekayaan tradisi, seni pertunjukan, adat istiadat, dan warisan leluhur yang terus hidup dan berkembang di tengah masyarakat Malang.</p>
    <div class="hero-pills">
      <span class="hero-pill"><i class="fa-solid fa-layer-group"></i>Objek Budaya</span>
      <span class="hero-pill"><i class="fa-solid fa-masks-theater"></i>Karya Seni</span>
      <span class="hero-pill"><i class="fa-solid fa-landmark"></i>Cagar Budaya</span>
    </div>
  </div>
</section>

<!-- ══ STAT BAND ══════════════════════════════════════ -->
<div class="stat-band">
  <div class="stat-band-inner">
    <div class="stat-item">
      <div class="stat-num">
    <?= $totalBudaya['total']; ?>
</div>
      <div class="stat-label">Total Objek Kebudayaan</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">
    <?= $totalSeni['total']; ?>
</div>
      <div class="stat-label">Karya Seni, Tari & Sastra</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">
    <?= $totalAdatRitus['total']; ?>
</div>
      <div class="stat-label">Adat Istiadat & Ritus</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">
    <?= $totalCagar['total']; ?>
</div>
      <div class="stat-label">Cagar Budaya Tercatat</div>
    </div>
  </div>
</div>

<!-- ══ HIGHLIGHT SECTION ══════════════════════════════ -->
<div class="wrap section-gap">
  <div class="sec-eyebrow">Highlight Budaya</div>
  <h2 class="sec-title">Ikon Seni & Tradisi Malang</h2>
  <p class="sec-sub">Lima warisan budaya Malang yang paling dikenal dan terus dijaga kelestariannya dari generasi ke generasi.</p>

  <div class="highlight-list">

    <!-- 1 -->
    <div class="highlight-row reveal">
      <div class="hl-img-wrap">
        <img src="../assets/tariTopengg.jpg" alt="Tari Topeng Malang">
        <span class="hl-tag">Seni Pertunjukan</span>
      </div>
      <div class="hl-content">
        <div class="hl-num">01</div>
        <h3 class="hl-title">Tari Topeng Malangan</h3>
        <p class="hl-desc">Salah satu ikon seni pertunjukan Malang dengan topeng kayu berwarna cerah yang mencerminkan karakter wayang. Ditampilkan dalam upacara adat, festival budaya, dan penyambutan tamu kehormatan. Setiap gerak tangan dan tatapan mata memiliki makna filosofis yang dalam.</p>
        <div class="hl-tag-row">
          <span class="hl-badge">Tari Tradisional</span>
          <span class="hl-badge">Topeng Kayu</span>
          <span class="hl-badge">Warisan Leluhur</span>
        </div>
      </div>
    </div>

    <!-- 2 -->
    <div class="highlight-row reverse reveal from-right">
      <div class="hl-img-wrap">
        <img src="../assets/batikk.jpg" alt="Batik Malangan">
        <span class="hl-tag">Kriya</span>
      </div>
      <div class="hl-content">
        <div class="hl-num">02</div>
        <h3 class="hl-title">Batik Malangan</h3>
        <p class="hl-desc">Motif batik khas Malang mengangkat simbol-simbol lokal: teratai, candi, flora khas pegunungan, dan ornamen Jawa Timur. Dikerjakan oleh perajin di berbagai sudut kota, batik Malangan kini menjadi kebanggaan identitas daerah dan sering dijadikan koleksi eksklusif.</p>
        <div class="hl-tag-row">
          <span class="hl-badge">Batik Tulis</span>
          <span class="hl-badge">Motif Lokal</span>
          <span class="hl-badge">Kerajinan Tangan</span>
        </div>
      </div>
    </div>

    <!-- 3 -->
    <div class="highlight-row reveal from-left">
      <div class="hl-img-wrap">
        <img src="../assets/jaranan.jpg" alt="Kuda Lumping">
        <span class="hl-tag">Kesenian Rakyat</span>
      </div>
      <div class="hl-content">
        <div class="hl-num">03</div>
        <h3 class="hl-title">Jaranan & Kuda Lumping</h3>
        <p class="hl-desc">Pertunjukan tari dengan properti kuda kepang yang diiringi tabuhan gamelan dan syair tradisional. Masih sering digelar di kampung-kampung dan acara perayaan warga. Kesenian ini dikenal dengan atraksi kesurupan yang menjadi daya tarik wisatawan.</p>
        <div class="hl-tag-row">
          <span class="hl-badge">Tari Rakyat</span>
          <span class="hl-badge">Gamelan</span>
          <span class="hl-badge">Festival Kampung</span>
        </div>
      </div>
    </div>

    <!-- 4 -->
    <div class="highlight-row reverse reveal from-right">
      <div class="hl-img-wrap">
        <img src="../assets/tariRemo.jpg" alt="Tari Remo">
        <span class="hl-tag">Seni Tari</span>
      </div>
      <div class="hl-content">
        <div class="hl-num">04</div>
        <h3 class="hl-title">Tari Remo Malangan</h3>
        <p class="hl-desc">Tari penyambutan khas Jawa Timur yang energik dan penuh semangat. Di Malang, Tari Remo memiliki gaya tersendiri yang mencerminkan karakter arek Malang yang lugas dan gagah. Sering ditampilkan dalam acara kenegaraan dan festival budaya.</p>
        <div class="hl-tag-row">
          <span class="hl-badge">Tari Penyambutan</span>
          <span class="hl-badge">Jawa Timur</span>
          <span class="hl-badge">Festival Resmi</span>
        </div>
      </div>
    </div>

    <!-- 5 -->
    <div class="highlight-row reveal from-left">
      <div class="hl-img-wrap">
        <img src="../assets/keramik.jpg" alt="Keramik Dinoyo">
        <span class="hl-tag">Teknologi Tradisional</span>
      </div>
      <div class="hl-content">
        <div class="hl-num">05</div>
        <h3 class="hl-title">Keramik & Gerabah Dinoyo</h3>
        <p class="hl-desc">Kampung Dinoyo dikenal sebagai sentra kerajinan keramik dan gerabah tertua di Malang. Teknik pembuatannya diwariskan turun-temurun, menghasilkan berbagai produk mulai dari hiasan dinding, guci, hingga peralatan rumah tangga bernilai seni tinggi.</p>
        <div class="hl-tag-row">
          <span class="hl-badge">Keramik</span>
          <span class="hl-badge">Gerabah</span>
          <span class="hl-badge">Kampung Dinoyo</span>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- ══ QUOTE ══════════════════════════════════════════ -->
<div class="quote-section">
  <div class="quote-inner reveal">
    <div class="quote-mark">"</div>
    <p class="quote-text">Budaya bukan sekadar warisan, ia adalah identitas yang terus hidup, bernafas, dan bergerak bersama masyarakatnya.</p>
    <div class="quote-source">Filosofi Pelestarian Budaya Malang</div>
  </div>
</div>

<!-- ══ EVENT BUDAYA ═══════════════════════════════════ -->
<div class="wrap section-gap">
  <div class="sec-eyebrow">Kalender Budaya</div>
  <h2 class="sec-title">Event Budaya Terbaru</h2>
  <p class="sec-sub">Festival, pertunjukan, dan pameran budaya yang diselenggarakan di Kota Malang dan sekitarnya.</p>

  <div class="event-grid reveal">

<?php while($row = mysqli_fetch_assoc($event)): ?>

<div class="event-banner">

    <div class="event-poster">
        <img
            src="../assets/uploads/<?= $row['gambar']; ?>"
            alt="<?= $row['nama_event']; ?>"
        >
    </div>

    <div class="event-date">
        <div class="event-day">
            <?= date('d', strtotime($row['tanggal_event'])); ?>
        </div>

        <div class="event-month">
            <?= date('M Y', strtotime($row['tanggal_event'])); ?>
        </div>
    </div>

    <div class="event-divider"></div>

    <div class="event-body">

        <div class="event-cat">
            <?= $row['kategori']; ?>
        </div>

        <div class="event-name">
            <?= $row['nama_event']; ?>
        </div>

        <div class="event-desc">
            <?= $row['deskripsi']; ?>
        </div>

        <div class="event-info">

            <span>
                <i class="fa-solid fa-location-dot"></i>
                <?= $row['lokasi']; ?>
            </span>

            <span>
                <i class="fa-regular fa-clock"></i>
                <?= $row['jam']; ?>
            </span>

            <span>
                <i class="fa-solid fa-ticket"></i>
                <?= $row['harga']; ?>
            </span>

        </div>

    </div>

    <div class="event-action">
        <a
            href="<?= $row['link']; ?>"
            target="_blank"
            class="btn-event"
        >
            Lihat Event
        </a>
    </div>

</div>

<?php endwhile; ?>

</div>
</div>


<!-- ══ LIGHTBOX MODAL ═════════════════════════════════ -->
<div id="lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Galeri foto">
  <div class="lightbox-inner">
    <button id="lb-close" class="lightbox-close" aria-label="Tutup">
      <i class="fa-solid fa-xmark"></i>
    </button>
    <button id="lb-prev" class="lightbox-nav lightbox-prev" aria-label="Foto sebelumnya">
      <i class="fa-solid fa-chevron-left"></i>
    </button>
    <img id="lb-img" class="lightbox-img" src="" alt="">
    <button id="lb-next" class="lightbox-nav lightbox-next" aria-label="Foto berikutnya">
      <i class="fa-solid fa-chevron-right"></i>
    </button>
    <div id="lb-caption" class="lightbox-caption"></div>
  </div>
</div>


<!-- ══ KATEGORI OBJEK BUDAYA ══════════════════════════ -->
<div class="wrap section-gap">
  <div class="sec-eyebrow">Kategori Budaya</div>
  <h2 class="sec-title">Objek Pemajuan Kebudayaan</h2>
  <p class="sec-sub">Kategori resmi objek kebudayaan yang tercatat di Kota Malang berdasarkan data Pemerintah Kota Malang.</p>

  <div class="kat-strip reveal">

<?php while($row = mysqli_fetch_assoc($kategoriBudaya)): ?>

<div class="kat-card">

    <div class="kat-img">
        <img
            src="../assets/uploads/<?= $row['gambar']; ?>"
            alt="<?= $row['nama']; ?>"
        >
    </div>

    <div class="kat-body">

        <div class="kat-count">
            <?= $row['jumlah_objek']; ?> Jenis
        </div>

        <div class="kat-name">
            <?= $row['nama']; ?>
        </div>

        <div class="kat-desc">
            <?= $row['deskripsi']; ?>
        </div>

        <a
            href="../pages/detail pages/detail_budaya.php?id=<?= $row['id']; ?>"
            class="kat-link"
        >
            Lihat Detail
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>

</div>

<?php endwhile; ?>

</div>

</div>

<!-- ══ PENUTUP ════════════════════════════════════════ -->
<div class="closing">
  <div class="reveal">
    <h2 class="closing-title">Menjaga Warisan, Merayakan Identitas</h2>
    <p class="closing-sub">Budaya Malang bukan sekadar masa lalu yang dikenang, ia adalah napas kehidupan yang terus berdetak dalam setiap tradisi, seni, dan kebiasaan masyarakatnya.</p>
    <p class="closing-source">
      Data diadaptasi dari laman resmi Pemerintah Kota Malang:
      <a href="https://malangkota.go.id/seni-budaya/" target="_blank" rel="noopener">malangkota.go.id/seni-budaya</a>
    </p>
  </div>
</div>

<?php include '../component/footer.php' ?>
<?php include '../component/backToTop.php' ?>
<script src="../js/budaya.js"></script>
</body>
</html>