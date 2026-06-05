<?php
require_once '../../backend/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id == 0) {
    die("Kategori tidak valid");
}
$kategori = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT *
        FROM budaya_artikel
        WHERE id = $id
    ")
);

if (!$kategori) {
    die("Kategori tidak ditemukan");
}

$data = mysqli_query($conn, "
    SELECT *
    FROM budaya_detail
    WHERE kategori_id = $id
    ORDER BY nama ASC
");

$totalData = mysqli_num_rows($data);
mysqli_data_seek($data, 0);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">

    <title><?= $kategori['nama']; ?> | JendelaMalang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --orange: #FF9C27;
            --orange-light: rgba(255, 156, 39, .12);
            --orange-dark: #e07d00;

            --cream: #fdf8f2;
            --light: #f8f7f5;
            --white: #fff;

            --text: #1a1a1a;
            --muted: #6b7280;

            --border: rgba(0, 0, 0, .07);

            --shadow: 0 8px 30px rgba(0, 0, 0, .08);
            --shadow-hover: 0 18px 45px rgba(0, 0, 0, .14);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light);
            color: var(--text);
        }

        .container {
            width: min(1200px, 92%);
            margin: auto;
        }

        /* HEADER */

        .page-header {
            padding: 90px 0 50px;
            text-align: center;
            background: linear-gradient(to bottom,
                    #fff,
                    #fdf8f2);
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--orange-light);
            color: var(--orange-dark);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .page-title {
            font-size: 52px;
            margin-bottom: 14px;
        }

        .page-desc {
            max-width: 750px;
            margin: auto;
            color: var(--muted);
            line-height: 1.8;
        }

        .stat-box {
            margin-top: 35px;
            display: inline-flex;
            gap: 40px;
            padding: 18px 30px;
            background: #fff;
            border-radius: 18px;
            box-shadow: var(--shadow);
        }

        .stat-item {
            text-align: center;
        }

        .stat-num {
            font-size: 30px;
            font-weight: 700;
            color: var(--orange);
        }

        .stat-label {
            font-size: 12px;
            color: var(--muted);
        }

        /* CONTENT */

        .section {
            padding: 70px 0;
        }

        .grid {
            display: grid;
            grid-template-columns:
                repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: .35s;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
        }

        .card-img {
            height: 240px;
        }

        .card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-body {
            padding: 24px;
        }

        .card-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .card-desc {
            color: var(--muted);
            line-height: 1.8;
            font-size: 14px;
            margin-bottom: 18px;

            display: -webkit-box;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-loc {
            color: var(--orange-dark);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .card-loc i {
            margin-right: 6px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            text-decoration: none;

            padding: 10px 18px;

            border-radius: 999px;

            background: var(--orange-light);

            color: var(--orange-dark);

            font-size: 13px;
            font-weight: 600;

            transition: .3s;
        }

        .btn:hover {
            background: var(--orange);
            color: white;
        }

        /* reveal */

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: .6s;
        }

        .reveal.show {
            opacity: 1;
            transform: none;
        }

        @media(max-width:768px) {

            .page-title {
                font-size: 36px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .stat-box {
                flex-direction: column;
                gap: 20px;
            }

        }
    </style>
</head>

<body>

    <?php include '../../component/navbar.php'; ?>

    <section class="page-header">

        <div class="container">

            <div class="badge">
                Kategori Budaya
            </div>

            <h1 class="page-title">
                <?= $kategori['nama']; ?>
            </h1>

            <p class="page-desc">
                <?= $kategori['deskripsi']; ?>
            </p>

            <div class="stat-box">

                <div class="stat-item">
                    <div class="stat-num">
                        <?= $totalData; ?>
                    </div>
                    <div class="stat-label">
                        Data Budaya
                    </div>
                </div>

            </div>

        </div>

    </section>

    <section class="section">

        <div class="container">

            <div class="grid">

                <?php while ($row = mysqli_fetch_assoc($data)): ?>

                    <div class="card reveal">

                        <div class="card-img">
                            <img
                                src="../../assets/uploads/<?= $row['gambar']; ?>"
                                alt="<?= $row['nama']; ?>">
                        </div>

                        <div class="card-body">

                            <h3 class="card-title">
                                <?= $row['nama']; ?>
                            </h3>

                            <p class="card-desc">
                                <?= $row['deskripsi']; ?>
                            </p>

                            <div class="card-loc">
                                <i class="fa-solid fa-location-dot"></i>
                                <?= $row['lokasi']; ?>
                            </div>

                            <a href="detail_item_budaya.php?slug=<?= $row['slug']; ?>" class="btn">
                                Baca Selengkapnya
                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        </div>

    </section>

    <?php include '../../component/footer.php'; ?>

    <script>
        const reveals =
            document.querySelectorAll('.reveal');

        const observer =
            new IntersectionObserver(entries => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add('show');

                    }

                });

            }, {
                threshold: 0.15
            });

        reveals.forEach(el => {
            observer.observe(el);
        });
    </script>

</body>

</html>