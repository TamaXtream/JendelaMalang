<?php
require_once '../../backend/koneksi.php';

if (!isset($_GET['slug'])) {
    die("Wisata tidak ditemukan");
}

$slug = mysqli_real_escape_string($conn, $_GET['slug']);
$id = $_GET['slug'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM wisata_detail WHERE id = " . intval($id)
);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data wisata tidak ditemukan");
}

$related = mysqli_query($conn, "
    SELECT * FROM wisata_detail
    WHERE kategori='{$data['kategori']}'
    AND id != {$data['id']}
    LIMIT 3
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['nama']; ?> | JendelaMalang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --o:   #FF9C27;
            --od:  #d97f00;
            --og:  #fff7ed;
            --ink: #18181b;
            --sub: #52525b;
            --dim: #a1a1aa;
            --border: #e4e4e7;
            --bg: #fafafa;
            --white: #ffffff;
            --radius: 16px;
            --shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.06);
        }

        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body { font-family:'Plus Jakarta Sans', sans-serif; background:var(--bg); color:var(--ink); -webkit-font-smoothing:antialiased; }
        img  { display:block; width:100%; }
        a    { text-decoration:none; }

        .wrap { width:min(960px, 92%); margin:auto; }

        /* ── HERO IMAGE ── */
        .hero-img {
            width:100%;
            height:420px;
            object-fit:cover;
            display:block;
        }

        /* ── MAIN LAYOUT ── */
        .page {
            padding:40px 0 80px;
        }

        .layout {
            display:grid;
            grid-template-columns:1fr 300px;
            gap:32px;
            align-items:start;
        }

        /* ── LEFT COLUMN ── */
        .content-col > * + * { margin-top:32px; }

        /* Header */
        .page-header { padding-bottom:24px; border-bottom:1px solid var(--border); }

        .category-tag {
            display:inline-flex;
            align-items:center;
            gap:6px;
            font-size:12px;
            font-weight:600;
            letter-spacing:.06em;
            text-transform:uppercase;
            color:var(--o);
            margin-bottom:12px;
        }
        .category-tag i { font-size:11px; }

        .page-title {
            font-size:clamp(1.8rem, 3.5vw, 2.4rem);
            font-weight:600;
            line-height:1.2;
            color:var(--ink);
            margin-bottom:16px;
        }

        .meta-row {
            display:flex;
            align-items:center;
            flex-wrap:wrap;
            gap:20px;
        }
        .meta-item {
            display:flex;
            align-items:center;
            gap:7px;
            font-size:14px;
            color:var(--sub);
        }
        .meta-item i { color:var(--o); font-size:13px; }

        /* Content blocks */
        .block-title {
            font-size:13px;
            font-weight:600;
            letter-spacing:.07em;
            text-transform:uppercase;
            color:var(--dim);
            margin-bottom:14px;
        }
        .block-body {
            font-size:15px;
            line-height:1.85;
            color:var(--sub);
            font-weight:300;
        }

        /* Daya tarik grid */
        .attract-grid {
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:14px;
        }
        .attract-item {
            padding:20px 18px;
            border:1px solid var(--border);
            border-radius:var(--radius);
            background:var(--white);
            transition:border-color .2s, box-shadow .2s;
        }
        .attract-item:hover {
            border-color:var(--o);
            box-shadow:0 4px 18px rgba(255,156,39,.12);
        }
        .attract-item i {
            font-size:20px;
            color:var(--o);
            margin-bottom:10px;
        }
        .attract-item h4 { font-size:14px; font-weight:600; margin-bottom:6px; }
        .attract-item p  { font-size:13px; color:var(--sub); line-height:1.7; font-weight:300; }

        /* Fasilitas chips */
        .chips {
            display:flex;
            flex-wrap:wrap;
            gap:10px;
        }
        .chip {
            display:inline-flex;
            align-items:center;
            gap:7px;
            padding:8px 16px;
            font-size:13px;
            font-weight:500;
            border-radius:999px;
            background:var(--white);
            border:1px solid var(--border);
            color:var(--sub);
            transition:background .2s, border-color .2s, color .2s;
        }
        .chip:hover { background:var(--og); border-color:var(--o); color:var(--od); }
        .chip i { font-size:13px; color:var(--o); }

        /* ── SIDEBAR ── */
        .sidebar { position:sticky; top:24px; }
        .sidebar > * + * { margin-top:16px; }

        .card {
            background:var(--white);
            border:1px solid var(--border);
            border-radius:var(--radius);
            overflow:hidden;
        }

        /* Info card */
        .info-row {
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:16px 20px;
            border-bottom:1px solid var(--border);
            gap:12px;
        }
        .info-row:last-child { border-bottom:none; }
        .info-label {
            display:flex;
            align-items:center;
            gap:9px;
            font-size:13px;
            color:var(--dim);
        }
        .info-label i { color:var(--o); font-size:13px; width:16px; text-align:center; }
        .info-value {
            font-size:14px;
            font-weight:600;
            color:var(--ink);
            text-align:right;
        }

        /* Maps card */
        
        .maps-placeholder {
            height:160px;
            background:
                repeating-linear-gradient(0deg,transparent,transparent 28px,rgba(0,0,0,.04) 28px,rgba(0,0,0,.04) 29px),
                repeating-linear-gradient(90deg,transparent,transparent 28px,rgba(0,0,0,.04) 28px,rgba(0,0,0,.04) 29px),
                #f4f4f5;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .maps-placeholder i { font-size:28px; color:var(--o); opacity:.6; }
        .maps-body { padding:16px 20px; }
        .maps-address {
            font-size:13px;
            color:var(--sub);
            line-height:1.6;
            margin-bottom:14px;
        }
        .btn-maps {
            display:flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            width:100%;
            padding:11px;
            background:var(--o);
            color:#fff;
            border-radius:10px;
            font-size:13px;
            font-weight:600;
            transition:background .2s;
        }
        .btn-maps:hover { background:var(--od); }

        /* ── RELATED ── */
        .related-section {
            margin-top:64px;
            padding-top:40px;
            border-top:1px solid var(--border);
        }
        .related-header {
            display:flex;
            align-items:baseline;
            justify-content:space-between;
            margin-bottom:24px;
        }
        .related-header h2 {
            font-size:20px;
            font-weight:600;
        }
        .related-header span {
            font-size:13px;
            color:var(--dim);
        }
        .related-grid {
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:16px;
        }
        .related-card {
            background:var(--white);
            border:1px solid var(--border);
            border-radius:var(--radius);
            overflow:hidden;
            transition:box-shadow .2s, transform .2s;
        }
        .related-card:hover {
            transform:translateY(-4px);
            box-shadow:var(--shadow);
        }
        .related-card__thumb {
            height:160px;
            overflow:hidden;
        }
        .related-card__thumb img {
            height:100%;
            object-fit:cover;
            transition:transform .4s;
        }
        .related-card:hover .related-card__thumb img { transform:scale(1.05); }
        .related-card__body { padding:16px; }
        .related-card__body h3 {
            font-size:15px;
            font-weight:600;
            margin-bottom:6px;
            line-height:1.3;
        }
        .related-card__body p {
            font-size:13px;
            color:var(--sub);
            line-height:1.6;
            margin-bottom:14px;
            font-weight:300;
        }
        .link-detail {
            font-size:13px;
            font-weight:600;
            color:var(--o);
            display:inline-flex;
            align-items:center;
            gap:5px;
            transition:gap .2s;
        }
        .link-detail:hover { gap:9px; }

        /* ── RESPONSIVE ── */
        @media(max-width:768px) {
            .layout { grid-template-columns:1fr; }
            .sidebar { position:static; }
            .attract-grid { grid-template-columns:1fr 1fr; }
            .related-grid { grid-template-columns:1fr 1fr; }
            .hero-img { height:260px; }
        }
        @media(max-width:480px) {
            .attract-grid { grid-template-columns:1fr; }
            .related-grid { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<?php include '../../component/navbar.php'; ?>

<img class="hero-img"
     src="../../../src/assets/uploads/<?= $data['gambar']; ?>"
     alt="<?= $data['nama']; ?>">

<div class="page">
    <div class="wrap">

        <div class="layout">

            <!-- ── LEFT ── -->
            <div class="content-col">

                <!-- Header -->
                <div class="page-header">
                    <div class="category-tag">
                        <i class="fa-solid fa-location-dot"></i>
                        <?= $data['kategori']; ?>
                    </div>
                    <h1 class="page-title"><?= $data['nama']; ?></h1>
                    <div class="meta-row">
                        <div class="meta-item">
                            <i class="fa-solid fa-star"></i>
                            <?= $data['rating']; ?> / 5.0
                        </div>
                        <div class="meta-item">
                            <i class="fa-solid fa-users"></i>
                            <?= number_format($data['jumlah_pengunjung']); ?> pengunjung
                        </div>
                        <div class="meta-item">
                            <i class="fa-solid fa-clock"></i>
                            <?= $data['jam_operasional']; ?>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="block">
                    <div class="block-title">Tentang Tempat Ini</div>
                    <div class="block-body"><?= nl2br($data['deskripsi']); ?></div>
                </div>

                <!-- Daya Tarik -->
                <div class="block">
                    <div class="block-title">Daya Tarik</div>
                    <div class="attract-grid">
                        <div class="attract-item">
                            <i class="fa-solid fa-camera"></i>
                            <h4>Spot Foto</h4>
                            <p><?= nl2br($data['daya_tarik']); ?></p>
                        </div>
                        <div class="attract-item">
                            <i class="fa-solid fa-mountain-sun"></i>
                            <h4>Pemandangan</h4>
                            <p>Panorama khas Malang Raya yang memikat.</p>
                        </div>
                        <div class="attract-item">
                            <i class="fa-solid fa-heart"></i>
                            <h4>Pengalaman</h4>
                            <p>Cocok untuk keluarga, pasangan, dan teman.</p>
                        </div>
                    </div>
                </div>

                <!-- Sejarah -->
                <div class="block">
                    <div class="block-title">Sejarah</div>
                    <div class="block-body"><?= nl2br($data['sejarah']); ?></div>
                </div>

                <!-- Fasilitas -->
                <div class="block">
                    <div class="block-title">Fasilitas</div>
                    <div class="chips">
                        <?php
                        $icons_map = [
                            'toilet'     => 'fa-restroom',
                            'mushola'    => 'fa-mosque',
                            'masjid'     => 'fa-mosque',
                            'parkir'     => 'fa-square-parking',
                            'food'       => 'fa-utensils',
                            'cafe'       => 'fa-mug-hot',
                            'wifi'       => 'fa-wifi',
                            'atm'        => 'fa-credit-card',
                            'souvenir'   => 'fa-bag-shopping',
                            'kolam'      => 'fa-person-swimming',
                            'penginapan' => 'fa-bed',
                            'hotel'      => 'fa-bed',
                            'gazebo'     => 'fa-umbrella-beach',
                            'foto'       => 'fa-camera',
                            'medis'      => 'fa-kit-medical',
                        ];
                        $raw   = $data['fasilitas'];
                        $items = array_filter(array_map('trim', explode(',', $raw)));
                        if (count($items) <= 1) $items = array_filter(array_map('trim', explode("\n", $raw)));
                        if (empty($items)) $items = [$raw];
                        foreach ($items as $item):
                            $icon = 'fa-circle-check';
                            foreach ($icons_map as $k => $fa) {
                                if (stripos($item, $k) !== false) { $icon = $fa; break; }
                            }
                        ?>
                        <span class="chip">
                            <i class="fa-solid <?= $icon; ?>"></i>
                            <?= htmlspecialchars($item); ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div><!-- /content-col -->

            <!-- ── SIDEBAR ── -->
            <aside class="sidebar">

                <!-- Info -->
                <div class="card">
                    <div class="info-list">
                        <div class="info-row">
                            <div class="info-label"><i class="fa-solid fa-ticket"></i> Harga Tiket</div>
                            <div class="info-value"><?= $data['harga_tiket']; ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa-solid fa-clock"></i> Jam Buka</div>
                            <div class="info-value"><?= $data['jam_operasional']; ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa-solid fa-star"></i> Rating</div>
                            <div class="info-value"><?= $data['rating']; ?> / 5.0</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa-solid fa-users"></i> Pengunjung</div>
                            <div class="info-value"><?= number_format($data['jumlah_pengunjung']); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Maps -->
                <div class="card maps-card">
                    
                    <div class="maps-body">
                        <p class="maps-address"><?= $data['lokasi']; ?></p>
                        <a href="<?= $data['maps_link']; ?>" target="_blank" class="btn-maps">
                            <i class="fa-solid fa-map-location-dot"></i>
                            Buka Google Maps
                        </a>
                    </div>
                </div>

            </aside>

        </div><!-- /layout -->

        <!-- ── RELATED ── -->
        <?php
        $related_rows = [];
        while ($row = mysqli_fetch_assoc($related)) $related_rows[] = $row;
        if (!empty($related_rows)):
        ?>
        <div class="related-section">
            <div class="related-header">
                <h2>Wisata Serupa</h2>
                <span><?= $data['kategori']; ?></span>
            </div>
            <div class="related-grid">
                <?php foreach ($related_rows as $row): ?>
                <div class="related-card">
                    <div class="related-card__thumb">
                        <img src="../../../src/assets/uploads/<?= $row['gambar']; ?>" alt="<?= $row['nama']; ?>">
                    </div>
                    <div class="related-card__body">
                        <h3><?= $row['nama']; ?></h3>
                        <p><?= substr($row['deskripsi'], 0, 90); ?>…</p>
                        <a href="detail_wisata.php?slug=<?= $row['id']; ?>" class="link-detail">
                            Lihat Detail <i class="fa-solid fa-arrow-right" style="font-size:11px;"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div><!-- /wrap -->
</div><!-- /page -->

<?php include '../../component/footer.php'; ?>

</body>
</html>