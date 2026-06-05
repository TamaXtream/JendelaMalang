<?php
include '../backend/koneksi.php';

$kuliner = mysqli_query(
    $conn,
    "SELECT * FROM kuliner_makanan ORDER BY id DESC"
);

$resto = mysqli_query(
    $conn,
    "SELECT * FROM kuliner_tempat ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kuliner Khas Malang — JendelaMalang</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../style/kuliner.cs">
</head>
<style>
  :root {
      --orange:       #FF9C27;
      --orange-dark:  #e07d00;
      --orange-light: rgba(255,156,39,0.11);
      --orange-glow:  rgba(255,156,39,0.22);

      --text:    #1a1a1a;
      --muted:   #6b7280;
      --subtle:  #9ca3af;

      --light:   #f8f7f5;
      --white:   #ffffff;
      --card-bg: #fcfcfa;

      --border:       rgba(0,0,0,0.07);
      --border-hover: rgba(255,156,39,0.45);

      --shadow:       0 4px 20px rgba(0,0,0,0.07);
      --shadow-hover: 0 16px 48px rgba(0,0,0,0.14);

      --radius:    18px;
      --radius-sm: 12px;
      --radius-xs:  8px;
    }

    *, *::before, *::after {
      margin: 0; padding: 0; box-sizing: border-box;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--light);
      color: var(--text);
      overflow-x: hidden;
    }

    img { display: block; width: 100%; height: 100%; object-fit: cover; }

    /* ── SCROLL BAR ───────────────────────── */
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--orange-glow); border-radius: 99px; }

    /* ── NAV ──────────────────────────────── */
    header {
      position: sticky; top: 0; z-index: 100;
      background: rgba(248,247,245,0.88);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--border);
    }

    .nav-container {
      max-width: 1200px; margin: 0 auto;
      padding: 0 24px; height: 60px;
      display: flex; align-items: center; gap: 20px;
    }

    .logo {
      font-size: 18px; font-weight: 700;
      color: var(--text); white-space: nowrap; text-decoration: none;
    }
    .logo span { color: var(--orange); }

    .nav-center { flex: 1; display: flex; justify-content: center; }
    .nav-center ul { list-style: none; display: flex; gap: 4px; }
    .nav-center a {
      font-size: 13px; font-weight: 500; text-decoration: none;
      color: var(--muted); padding: 6px 12px; border-radius: 99px;
      transition: all .2s;
    }
    .nav-center a:hover { color: var(--orange); background: var(--orange-light); }
    .nav-aktif { color: var(--orange) !important; background: var(--orange-light) !important; }

    .nav-right { display: flex; align-items: center; gap: 8px; }
    .nav-search-wrap {
      display: flex; align-items: center; gap: 6px;
      padding: 6px 12px; border-radius: 99px;
      border: 1px solid var(--border); background: var(--white);
    }
    .nav-search-wrap i { font-size: 11px; color: var(--muted); }
    .nav-search {
      border: none; outline: none; background: transparent;
      font-family: 'Poppins', sans-serif; font-size: 12px;
      color: var(--text); width: 100px;
    }
    .nav-search::placeholder { color: var(--subtle); }

    /* ── PAGE HEADER ─────────────────────── */
    .page-header {
      max-width: 1200px; margin: 0 auto;
      padding: 40px 24px 24px;
    }

    .header-tag {
      display: inline-flex; align-items: center; gap: 6px;
      font-size: 11px; font-weight: 600; letter-spacing: .06em;
      text-transform: uppercase; color: var(--orange);
      background: var(--orange-light); padding: 4px 12px;
      border-radius: 99px; margin-bottom: 14px;
    }

    .page-title {
      font-size: 38px; font-weight: 700; line-height: 1.18;
      color: var(--text); margin-bottom: 10px;
    }
    .page-title em { font-style: italic; color: var(--orange); }

    .page-sub {
      font-size: 13px; color: var(--muted); max-width: 500px;
      line-height: 1.6;
    }

    .header-meta {
      display: flex; align-items: center; gap: 16px;
      margin-top: 18px; flex-wrap: wrap;
    }
    .meta-pill {
      font-size: 11px; color: var(--muted);
      display: flex; align-items: center; gap: 5px;
    }
    .meta-pill i { color: var(--orange); font-size: 10px; }

    .header-divider {
      height: 1px; background: var(--border);
      max-width: 1200px; margin: 0 24px;
    }

    /* ── FILTER BAR ──────────────────────── */
    .filter-section {
      max-width: 1200px; margin: 0 auto;
      padding: 20px 24px 0;
    }

    .filter-label {
      font-size: 11px; font-weight: 600; color: var(--muted);
      text-transform: uppercase; letter-spacing: .06em;
      margin-bottom: 10px;
    }

    .filter-bar {
      display: flex; flex-wrap: wrap; gap: 8px;
    }

    .filter-chip {
      font-family: 'Poppins', sans-serif;
      font-size: 12px; font-weight: 500;
      padding: 6px 16px; border-radius: 99px;
      border: 1.5px solid var(--border);
      background: var(--white); color: var(--muted);
      cursor: pointer; transition: all .22s;
      white-space: nowrap;
    }
    .filter-chip:hover {
      border-color: var(--orange); color: var(--orange);
      background: var(--orange-light);
    }
    .filter-chip.active {
      background: var(--orange); border-color: var(--orange);
      color: var(--white); box-shadow: 0 4px 14px var(--orange-glow);
    }

    /* ── FOOD GRID ───────────────────────── */
    .explore-section {
      max-width: 1200px; margin: 0 auto;
      padding: 24px 24px 0;
    }

    .section-head {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 16px;
    }

    .section-title {
      font-size: 20px; font-weight: 600; color: var(--text);
    }

    .section-count {
      font-size: 12px; color: var(--muted);
      background: var(--white); border: 1px solid var(--border);
      padding: 4px 12px; border-radius: 99px;
    }
    #count-num { color: var(--orange); font-weight: 600; }

    /* FOOD CARDS GRID */
    .food-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
    }

    .food-card {
      background: var(--white);
      border-radius: var(--radius);
      overflow: hidden;
      border: 1.5px solid var(--border);
      box-shadow: var(--shadow);
      cursor: pointer;
      transition: transform .28s cubic-bezier(.34,1.56,.64,1),
                  box-shadow .28s ease,
                  border-color .28s ease;
      animation: fadeUp .5s both;
    }

    .food-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-hover);
      border-color: var(--border-hover);
    }

    .food-card.hidden {
      display: none;
    }

    .card-img-wrap {
      height: 150px; overflow: hidden;
      position: relative;
    }
    .card-img-wrap img {
      transition: transform .4s ease;
    }
    .food-card:hover .card-img-wrap img {
      transform: scale(1.07);
    }

    .card-badge {
      position: absolute; top: 10px; left: 10px;
      font-size: 10px; font-weight: 600; text-transform: uppercase;
      letter-spacing: .04em; color: var(--white);
      background: rgba(26,26,26,0.65); backdrop-filter: blur(6px);
      padding: 3px 9px; border-radius: 99px;
    }

    .card-body { padding: 12px 14px 14px; }

    .card-name {
      font-size: 14px; font-weight: 600; color: var(--text);
      margin-bottom: 5px; line-height: 1.3;
    }

    .card-desc {
      font-size: 11px; color: var(--muted);
      line-height: 1.55; display: -webkit-box;
      -webkit-line-clamp: 2; -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .card-footer {
      display: flex; align-items: center; justify-content: space-between;
      margin-top: 10px; padding-top: 10px;
      border-top: 1px solid var(--border);
    }

    .card-rating {
      display: flex; align-items: center; gap: 4px;
      font-size: 11px; font-weight: 600; color: var(--text);
    }
    .card-rating i { color: var(--orange); font-size: 10px; }

    .card-detail {
      font-size: 11px; font-weight: 500; color: var(--orange);
      text-decoration: none; padding: 4px 10px;
      border-radius: 99px; border: 1px solid var(--orange-light);
      transition: all .2s;
    }
    .card-detail:hover {
      background: var(--orange); color: var(--white);
    }

    /* EMPTY STATE */
    .empty-state {
      grid-column: 1 / -1; text-align: center;
      padding: 48px 24px; display: none;
    }
    .empty-state i { font-size: 32px; color: var(--border); margin-bottom: 12px; }
    .empty-state p { font-size: 13px; color: var(--subtle); }

    /* SOURCE NOTE */
    .source-note {
      max-width: 1200px; margin: 16px auto 0;
      padding: 0 24px;
      font-size: 10px; color: var(--subtle);
      line-height: 1.5;
    }

    /* ── EDITORIAL QUOTE ─────────────────── */
    .quote-band {
      max-width: 1200px; margin: 40px auto 0;
      padding: 0 24px;
    }
    .quote-inner {
      background: var(--white); border-radius: var(--radius);
      border: 1.5px solid var(--border);
      padding: 28px 36px;
      display: flex; align-items: center; gap: 28px;
      position: relative; overflow: hidden;
    }
    .quote-inner::before {
      content: '';
      position: absolute; left: 0; top: 0; bottom: 0;
      width: 4px; background: var(--orange); border-radius: 0 4px 4px 0;
    }
    .quote-mark {
      font-size: 72px; line-height: 1; color: var(--orange-light);
      flex-shrink: 0; margin-top: -12px; user-select: none;
    }
    .quote-text {
      font-size: 17px; font-style: italic;
      color: var(--text); line-height: 1.65;
    }
    .quote-author {
      font-family: 'Poppins', sans-serif;
      font-size: 11px; color: var(--muted);
      margin-top: 8px; font-style: normal;
    }

    /* ── RESTAURANT SECTION ──────────────── */
    .resto-section {
      max-width: 1200px; margin: 40px auto 0;
      padding: 0 24px;
    }

    .resto-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 14px;
      margin-top: 16px;
    }

    .resto-card {
      background: var(--white);
      border-radius: var(--radius-sm);
      border: 1.5px solid var(--border);
      box-shadow: var(--shadow);
      display: flex; gap: 0;
      overflow: hidden;
      transition: transform .26s ease, box-shadow .26s ease, border-color .26s;
    }
    .resto-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-hover);
      border-color: var(--border-hover);
    }

    .resto-img {
      width: 100px; flex-shrink: 0; position: relative;
    }
    .resto-img img { height: 100%; }

    .resto-body {
      padding: 12px 14px; flex: 1;
      display: flex; flex-direction: column; gap: 3px;
    }

    .resto-name {
      font-size: 13px; font-weight: 600; color: var(--text);
      line-height: 1.3;
    }

    .resto-cat {
      font-size: 10px; font-weight: 600; text-transform: uppercase;
      letter-spacing: .05em; color: var(--orange);
    }

    .resto-addr {
      font-size: 11px; color: var(--muted);
      display: flex; align-items: flex-start; gap: 5px;
      margin-top: 2px;
    }
    .resto-addr i { font-size: 10px; color: var(--subtle); margin-top: 2px; flex-shrink: 0; }

    .resto-meta {
      display: flex; align-items: center; gap: 12px;
      margin-top: 4px;
    }

    .resto-rating {
      display: flex; align-items: center; gap: 4px;
      font-size: 11px; font-weight: 600; color: var(--text);
    }
    .resto-rating i { color: var(--orange); font-size: 10px; }

    .resto-hours {
      font-size: 10px; color: var(--muted);
      display: flex; align-items: center; gap: 4px;
    }
    .resto-hours i { font-size: 9px; }

    .resto-footer {
      margin-top: 8px;
    }

    .btn-maps {
      display: inline-flex; align-items: center; gap: 5px;
      font-family: 'Poppins', sans-serif;
      font-size: 11px; font-weight: 500; color: var(--white);
      background: var(--orange); border: none; border-radius: 99px;
      padding: 5px 12px; text-decoration: none;
      cursor: pointer; transition: all .2s;
    }
    .btn-maps i { font-size: 10px; }
    .btn-maps:hover {
      background: var(--orange-dark);
      box-shadow: 0 4px 12px var(--orange-glow);
      transform: translateY(-1px);
    }

    /* ── FOOTER ──────────────────────────── */
    footer {
      background: #111; color: #fff;
      margin-top: 56px;
    }
    .footer-inner {
      max-width: 1200px; margin: 0 auto;
      padding: 36px 24px 24px;
      display: flex; justify-content: space-between; gap: 48px;
      flex-wrap: wrap;
    }
    .footer-logo { font-size: 18px; font-weight: 700; margin-bottom: 8px; }
    .footer-logo span { color: var(--orange); }
    .footer-desc { font-size: 12px; color: #9ca3af; max-width: 280px; line-height: 1.6; }

    .footer-contact h4 { font-size: 13px; font-weight: 600; margin-bottom: 10px; }
    .footer-contact p { font-size: 12px; color: #9ca3af; margin-bottom: 4px; }

    .footer-bottom {
      border-top: 1px solid #1f1f1f;
      padding: 14px 24px;
      text-align: center;
      font-size: 11px; color: #6b7280;
    }

    /* ── ANIMATIONS ───────────────────────── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .food-card:nth-child(1)  { animation-delay: .04s }
    .food-card:nth-child(2)  { animation-delay: .08s }
    .food-card:nth-child(3)  { animation-delay: .12s }
    .food-card:nth-child(4)  { animation-delay: .16s }
    .food-card:nth-child(5)  { animation-delay: .20s }
    .food-card:nth-child(6)  { animation-delay: .24s }
    .food-card:nth-child(7)  { animation-delay: .28s }
    .food-card:nth-child(8)  { animation-delay: .32s }
    .food-card:nth-child(9)  { animation-delay: .36s }
    .food-card:nth-child(10) { animation-delay: .40s }
    .food-card:nth-child(11) { animation-delay: .44s }
    .food-card:nth-child(12) { animation-delay: .48s }

    .reveal {
      opacity: 0; transform: translateY(24px);
      transition: opacity .5s ease, transform .5s ease;
    }
    .reveal.visible { opacity: 1; transform: translateY(0); }

    /* ── RESPONSIVE ───────────────────────── */
    @media (max-width: 1024px) {
      .food-grid { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 768px) {
      .food-grid { grid-template-columns: repeat(2, 1fr); }
      .resto-grid { grid-template-columns: 1fr; }
      .page-title { font-size: 28px; }
      .nav-center ul { gap: 0; }
      .nav-center a { padding: 6px 8px; font-size: 12px; }
    }

    @media (max-width: 480px) {
      .food-grid { grid-template-columns: 1fr; }
      .nav-center { display: none; }
      .page-title { font-size: 24px; }
      .quote-inner { flex-direction: column; gap: 12px; padding: 20px; }
      .resto-img { width: 80px; }
    }
</style>
<body>
<?php include '../component/navbar.php' ?>
<!-- ══ PAGE HEADER ════════════════════════════ -->
<div class="page-header">
  <div class="header-tag"><i class="fa-solid fa-utensils"></i> Eksplorasi Kuliner</div>
  <h1 class="page-title">Kuliner Khas <em>Malang</em></h1>
  <p class="page-sub">Jelajahi cita rasa otentik Malang dari bakso legendaris, rawon hitam pekat, hingga jajanan street food yang tak tergantikan.</p>
  <div class="header-meta">
    <span class="meta-pill"><i class="fa-solid fa-bowl-food"></i> Kuliner</span>
    <span class="meta-pill"><i class="fa-solid fa-location-dot"></i> Malang Raya</span>
    <span class="meta-pill"><i class="fa-solid fa-star"></i> Dikurasi Lokal</span>
  </div>
</div>
<div class="header-divider"></div>

<!-- ══ FILTER ══════════════════════════════════ -->
<div class="filter-section">
  <div class="filter-label">Filter Kategori</div>
  <div class="filter-bar" id="filterBar">
    <button class="filter-chip active" data-filter="semua">Semua</button>
    <button class="filter-chip" data-filter="bakso">Bakso</button>
    <button class="filter-chip" data-filter="nasi">Nasi</button>
    <button class="filter-chip" data-filter="mie">Mie</button>
    <button class="filter-chip" data-filter="street food">Street Food</button>
    <button class="filter-chip" data-filter="dessert">Dessert</button>
    <button class="filter-chip" data-filter="tradisional">Tradisional</button>
    <button class="filter-chip" data-filter="camilan">Camilan</button>
    <button class="filter-chip" data-filter="pedas">Pedas</button>
  </div>
</div>

<!-- FOOD -->
<section class="explore-section">

  <div class="section-head">
    <h2 class="section-title">Daftar Makanan</h2>

    <span class="section-count">
      Menampilkan
      <span id="count-num">
        <?= mysqli_num_rows($kuliner) ?>
      </span>
      kuliner
    </span>
  </div>

  <div class="food-grid" id="foodGrid">

    <?php if(mysqli_num_rows($kuliner) > 0) : ?>

      <?php while($row = mysqli_fetch_assoc($kuliner)) : ?>

      <article
        class="food-card"
        data-cat="<?= strtolower($row['kategori']) ?>"
      >

        <div class="card-img-wrap">

          <img
            src="../assets/uploads/<?= htmlspecialchars($row['gambar']) ?>"
            alt="<?= htmlspecialchars($row['nama']) ?>"
            loading="lazy"
          >

          <span class="card-badge">
            <?= htmlspecialchars($row['kategori']) ?>
          </span>

        </div>

        <div class="card-body">

          <div class="card-name">
            <?= htmlspecialchars($row['nama']) ?>
          </div>

          <p class="card-desc">
            <?= htmlspecialchars($row['deskripsi']) ?>
          </p>

          <div class="card-footer">

           

            <a
              href="./detail pages/detail_kuliner.php?id=<?= $row['id'] ?>"
              class="card-detail"
            >
              Detail 
            </a>

          </div>

        </div>

      </article>

      <?php endwhile; ?>

    <?php else : ?>

      <div class="empty-state">
        <i class="fa-solid fa-bowl-rice"></i>
        <p>Belum ada data kuliner.</p>
      </div>

    <?php endif; ?>

  </div>

</section>

<!-- ══ EDITORIAL QUOTE ═══════════════════════ -->
<div class="quote-band reveal">
  <div class="quote-inner">
    <div class="quote-mark">"</div>
    <div>
      <p class="quote-text">Rasa Tradisional yang Tak Lekang Waktu, setiap suapan kuliner Malang adalah perjalanan ke jantung budaya Jawa Timur yang kaya.</p>
      <p class="quote-author">— JendelaMalang, Portal Wisata Kuliner</p>
    </div>
  </div>
</div>

<!-- RESTO -->
<section class="resto-section reveal">

  <div class="section-head">
    <h2 class="section-title">
      Rekomendasi Tempat Makan
    </h2>

    <span class="section-count">
      <span style="color:var(--orange);font-weight:600">
        <?= mysqli_num_rows($resto) ?>
      </span>
      tempat pilihan
    </span>
  </div>

  <div class="resto-grid">

    <?php if(mysqli_num_rows($resto) > 0) : ?>

      <?php while($r = mysqli_fetch_assoc($resto)) : ?>

      <article class="resto-card">

        <div class="resto-img">

          <img
            src="../assets/uploads/<?= htmlspecialchars($r['gambar']) ?>"
            alt="<?= htmlspecialchars($r['nama']) ?>"
          >

        </div>

        <div class="resto-body">

          <div class="resto-cat">
            <?= htmlspecialchars($r['kategori']) ?>
          </div>

          <div class="resto-name">
            <?= htmlspecialchars($r['nama']) ?>
          </div>

          <div class="resto-addr">
            <i class="fa-solid fa-location-dot"></i>
            <?= htmlspecialchars($r['alamat']) ?>
          </div>

          <div class="resto-meta">

            <span class="resto-rating">
              <i class="fa-solid fa-star"></i>
              <?= $r['rating'] ?>
            </span>

            <span class="resto-hours">
              <i class="fa-regular fa-clock"></i>
              <?= htmlspecialchars($r['jam_buka']) ?>
            </span>

          </div>

          <div class="resto-footer">

            <a
              href="<?= htmlspecialchars($r['maps_link']) ?>"
              target="_blank"
              class="btn-maps"
            >
              <i class="fa-solid fa-map-location-dot"></i>
              Buka di Maps
            </a>

          </div>

        </div>

      </article>

      <?php endwhile; ?>

    <?php endif; ?>

  </div>

</section>

<?php include '../component/footer.php' ?>
<?php include '../component/backToTop.php' ?>
<script src="../js/kuliner.js"></script>
</body>
</html>