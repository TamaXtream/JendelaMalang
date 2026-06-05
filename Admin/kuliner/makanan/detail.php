<?php
session_start();
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);

$row = $conn->query("
    SELECT * FROM kuliner_makanan
    WHERE id=$id
    LIMIT 1
")->fetch_assoc();

if (!$row) {
    $_SESSION['flash'] = ['type'=>'error','message'=>'Data tidak ditemukan'];
    header("Location: index.php");
    exit;
}

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<div class="row g-3">

    <!-- LEFT -->
    <div class="col-lg-4">

        <div class="card-modern">

            <div class="card-body-modern">

                <img src="../../../src/assets/uploads/<?= $row['gambar'] ?>"
                     style="width:100%;height:260px;object-fit:cover;border-radius:14px;margin-bottom:15px;">

                <h3><?= htmlspecialchars($row['nama']) ?></h3>

                <span class="badge-status badge-<?= $row['status'] ?>">
                    <?= ucfirst($row['status']) ?>
                </span>

                <hr>

                <p><b>Kategori:</b> <?= htmlspecialchars($row['kategori']) ?></p>

                <p><b>Rating:</b> <?= number_format($row['rating'],1) ?> ⭐</p>

            </div>

        </div>

    </div>

    <!-- RIGHT -->
    <div class="col-lg-8">

        <div class="card-modern mb-3">

            <div class="card-header-modern">
                <h5>Deskripsi</h5>
            </div>

            <div class="card-body-modern">
                <?= nl2br(htmlspecialchars($row['deskripsi'])) ?>
            </div>

        </div>

        <div class="card-modern mb-3">

            <div class="card-header-modern">
                <h5>Informasi Makanan</h5>
            </div>

            <div class="card-body-modern">

                <p><b>Nama:</b> <?= htmlspecialchars($row['nama']) ?></p>
                <p><b>Kategori:</b> <?= htmlspecialchars($row['kategori']) ?></p>
                <p><b>Status:</b> <?= ucfirst($row['status']) ?></p>
                <p><b>Rating:</b> <?= number_format($row['rating'],1) ?></p>

            </div>

        </div>

        <a href="index.php" class="btn-secondary-modern">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

    </div>

</div>

<?php include '../../template/footer.php'; ?>