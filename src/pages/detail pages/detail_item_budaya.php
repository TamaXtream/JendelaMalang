<?php
require_once '../../backend/koneksi.php';

if(!isset($_GET['slug'])){
    die("Data tidak ditemukan");
}

$slug = mysqli_real_escape_string($conn,$_GET['slug']);

$data = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT d.*, a.nama as kategori
        FROM budaya_detail d
        JOIN budaya_artikel a
        ON d.kategori_id = a.id
        WHERE d.slug = '$slug'
    ")
);

if(!$data){
    die("Data tidak ditemukan");
}

$related = mysqli_query($conn,"
    SELECT * FROM budaya_detail
    WHERE kategori_id = {$data['kategori_id']}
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
        --o:      #FF9C27;
        --od:     #d97f00;
        --og:     #fff7ed;
        --ink:    #18181b;
        --sub:    #52525b;
        --dim:    #a1a1aa;
        --border: #e4e4e7;
        --bg:     #fafafa;
        --white:  #ffffff;
        --radius: 16px;
        --shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.06);
    }

    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior:smooth; }
    body { font-family:'Plus Jakarta Sans', sans-serif; background:var(--bg); color:var(--ink); -webkit-font-smoothing:antialiased; }
    img  { display:block; width:100%; }
    a    { text-decoration:none; }

    .wrap { width:min(960px, 92%); margin:auto; }

    /* HERO IMG */
    .hero-img {
        width:100%;
        height:420px;
        object-fit:cover;
        display:block;
    }

    /* PAGE */
    .page { padding:40px 0 80px; }

    .layout {
        display:grid;
        grid-template-columns:1fr 280px;
        gap:32px;
        align-items:start;
    }

    /* LEFT */
    .content-col > * + * { margin-top:32px; }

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

    .page-title {
        font-size:clamp(1.8rem, 3.5vw, 2.4rem);
        font-weight:600;
        line-height:1.2;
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

    .block-title {
        font-size:12px;
        font-weight:600;
        letter-spacing:.07em;
        text-transform:uppercase;
        color:var(--dim);
        margin-bottom:14px;
    }
    .block-body {
        font-size:15px;
        line-height:1.9;
        color:var(--sub);
        font-weight:300;
    }

    /* GALLERY */
    .gallery-grid {
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:10px;
    }
    .gallery-item {
        border-radius:12px;
        overflow:hidden;
        cursor:pointer;
        aspect-ratio:4/3;
    }
    .gallery-item img {
        height:100%;
        object-fit:cover;
        transition:transform .35s;
    }
    .gallery-item:hover img { transform:scale(1.05); }

    /* SIDEBAR */
    .sidebar { position:sticky; top:24px; }
    .sidebar > * + * { margin-top:16px; }

    .card {
        background:var(--white);
        border:1px solid var(--border);
        border-radius:var(--radius);
        overflow:hidden;
    }

    .info-row {
        display:flex;
        align-items:center;
        justify-content:space-between;
        padding:15px 20px;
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
    .info-label i { color:var(--o); font-size:13px; width:14px; text-align:center; }
    .info-value { font-size:13px; font-weight:600; color:var(--ink); text-align:right; }

    /* RELATED */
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
    .related-header span { font-size:13px; color:var(--dim); }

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
    .related-card:hover { transform:translateY(-4px); box-shadow:var(--shadow); }
    .related-card__thumb { height:150px; overflow:hidden; }
    .related-card__thumb img { height:100%; object-fit:cover; transition:transform .35s; }
    .related-card:hover .related-card__thumb img { transform:scale(1.05); }
    .related-card__body { padding:16px; }
    .related-card__body h3 { font-size:14px; font-weight:600; margin-bottom:6px; line-height:1.3; }
    .related-card__body p  { font-size:13px; color:var(--sub); line-height:1.6; margin-bottom:12px; font-weight:300; }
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

    /* LIGHTBOX */
    .lightbox {
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.88);
        display:none;
        justify-content:center;
        align-items:center;
        z-index:999;
        cursor:zoom-out;
    }
    .lightbox.active { display:flex; }
    .lightbox img { max-width:90%; max-height:88vh; border-radius:12px; cursor:default; }
    .lightbox-close {
        position:absolute;
        top:24px; right:28px;
        color:rgba(255,255,255,.7);
        font-size:28px;
        cursor:pointer;
        transition:color .2s;
    }
    .lightbox-close:hover { color:#fff; }

    /* RESPONSIVE */
    @media(max-width:768px){
        .layout { grid-template-columns:1fr; }
        .sidebar { position:static; }
        .gallery-grid { grid-template-columns:repeat(2,1fr); }
        .related-grid { grid-template-columns:repeat(2,1fr); }
        .hero-img { height:260px; }
    }
    @media(max-width:480px){
        .gallery-grid { grid-template-columns:1fr; }
        .related-grid { grid-template-columns:1fr; }
    }
</style>
</head>
<body>

<?php include '../../component/navbar.php'; ?>

<img class="hero-img"
     src="../../assets/uploads/<?= $data['gambar']; ?>"
     alt="<?= $data['nama']; ?>">

<div class="page">
<div class="wrap">

    <div class="layout">

        <!-- LEFT -->
        <div class="content-col">

            <div class="page-header">
                <div class="category-tag">
                    <i class="fa-solid fa-landmark"></i>
                    <?= $data['kategori']; ?>
                </div>
                <h1 class="page-title"><?= $data['nama']; ?></h1>
                <div class="meta-row">
                    <div class="meta-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <?= $data['lokasi']; ?>
                    </div>
                    <div class="meta-item">
                        <i class="fa-solid fa-award"></i>
                        Warisan Budaya Malang
                    </div>
                </div>
            </div>

            <div class="block">
                <div class="block-title">Tentang</div>
                <div class="block-body"><?= nl2br($data['isi']); ?></div>
            </div>

            <?php
            $gallery = array_filter([
                $data['gallery1'] ?? '',
                $data['gallery2'] ?? '',
                $data['gallery3'] ?? '',
            ]);
            if(!empty($gallery)):
            ?>
            <div class="block">
                <div class="block-title">Galeri</div>
                <div class="gallery-grid">
                    <?php foreach($gallery as $img): ?>
                    <div class="gallery-item">
                        <img class="gallery-img"
                             src="../../assets/uploads/<?= $img; ?>"
                             alt="<?= $data['nama']; ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </div><!-- /content-col -->

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="card">
                <div class="info-row">
                    <div class="info-label"><i class="fa-solid fa-location-dot"></i> Lokasi</div>
                    <div class="info-value"><?= $data['lokasi']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fa-solid fa-landmark"></i> Kategori</div>
                    <div class="info-value"><?= $data['kategori']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fa-solid fa-award"></i> Status</div>
                    <div class="info-value">Warisan Budaya</div>
                </div>
            </div>
        </aside>

    </div><!-- /layout -->

    <!-- RELATED -->
    <?php
    $related_rows = [];
    while($row = mysqli_fetch_assoc($related)) $related_rows[] = $row;
    if(!empty($related_rows)):
    ?>
    <div class="related-section">
        <div class="related-header">
            <h2>Budaya Terkait</h2>
            <span><?= $data['kategori']; ?></span>
        </div>
        <div class="related-grid">
            <?php foreach($related_rows as $row): ?>
            <div class="related-card">
                <div class="related-card__thumb">
                    <img src="../../assets/uploads/<?= $row['gambar']; ?>" alt="<?= $row['nama']; ?>">
                </div>
                <div class="related-card__body">
                    <h3><?= $row['nama']; ?></h3>
                    <p><?= substr($row['deskripsi'], 0, 90); ?>…</p>
                    <a href="detail_item_budaya.php?slug=<?= $row['slug']; ?>" class="link-detail">
                        Jelajahi <i class="fa-solid fa-arrow-right" style="font-size:11px;"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div><!-- /wrap -->
</div><!-- /page -->

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox">
    <span class="lightbox-close">&times;</span>
    <img id="lightbox-img">
</div>

<?php include '../../component/footer.php'; ?>

<script>
const lightbox    = document.getElementById('lightbox');
const lightboxImg = document.getElementById('lightbox-img');

document.querySelectorAll('.gallery-img').forEach(img => {
    img.addEventListener('click', () => {
        lightboxImg.src = img.src;
        lightbox.classList.add('active');
    });
});

lightbox.addEventListener('click', e => {
    if(e.target !== lightboxImg) lightbox.classList.remove('active');
});

document.querySelector('.lightbox-close').addEventListener('click', () => {
    lightbox.classList.remove('active');
});
</script>

</body>
</html>