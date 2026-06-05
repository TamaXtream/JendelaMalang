<?php
include '../../backend/koneksi.php';

if (!isset($_GET['id'])) {
    die("Kuliner tidak ditemukan");
}

$id = intval($_GET['id']);

$query = mysqli_query($conn, "SELECT * FROM kuliner_makanan WHERE id = $id");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data kuliner tidak ditemukan");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($data['nama']) ?> | JendelaMalang</title>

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

    .back-btn {
        display:inline-flex;
        align-items:center;
        gap:8px;
        font-size:13px;
        font-weight:500;
        color:var(--sub);
        margin-bottom:28px;
        transition:color .2s;
    }
    .back-btn:hover { color:var(--o); }
    .back-btn i { font-size:12px; }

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

    .stars {
        display:flex;
        gap:2px;
    }
    .stars i { font-size:13px; color:#f59e0b; }
    .stars i.empty { color:var(--border); }

    /* RESPONSIVE */
    @media(max-width:768px){
        .layout { grid-template-columns:1fr; }
        .sidebar { position:static; }
        .hero-img { height:260px; }
    }
</style>
</head>
<body>

<?php include '../../component/navbar.php' ?>

<img class="hero-img"
     src="../../assets/uploads/<?= htmlspecialchars($data['gambar']) ?>"
     alt="<?= htmlspecialchars($data['nama']) ?>">

<div class="page">
<div class="wrap">

    <a href="../kuliner.php" class="back-btn">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Kuliner
    </a>

    <div class="layout">

        <!-- LEFT -->
        <div class="content-col">

            <div class="page-header">
                <div class="category-tag">
                    <i class="fa-solid fa-bowl-food"></i>
                    <?= htmlspecialchars($data['kategori']) ?>
                </div>
                <h1 class="page-title"><?= htmlspecialchars($data['nama']) ?></h1>
                <div class="meta-row">
                    <div class="meta-item">
                        <i class="fa-solid fa-location-dot"></i>
                        Kuliner Khas Malang
                    </div>
                </div>
            </div>

            <div class="block">
                <div class="block-title">Deskripsi</div>
                <div class="block-body"><?= nl2br(htmlspecialchars($data['deskripsi'])) ?></div>
            </div>

        </div>

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="card">
                <div class="info-row">
                    <div class="info-label"><i class="fa-solid fa-bowl-food"></i> Kategori</div>
                    <div class="info-value"><?= htmlspecialchars($data['kategori']) ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label"><i class="fa-solid fa-location-dot"></i> Asal</div>
                    <div class="info-value">Malang</div>
                </div>
                
            </div>
        </aside>

    </div>

</div>
</div>

<?php include '../../component/footer.php' ?>
<?php include '../../component/backToTop.php' ?>

</body>
</html>