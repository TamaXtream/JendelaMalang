<?php
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';

$id = intval($_GET['id'] ?? 0);

$row = $conn->query("
    SELECT * FROM kuliner_tempat
    WHERE id=$id
")->fetch_assoc();

if (!$row) {
    header("Location: index.php");
    exit;
}

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<div class="row g-3">

    <div class="col-lg-4">

        <div class="card-modern">

            <img src="../../../src/assets/uploads/<?= $row['gambar'] ?>"
                 style="width:100%;height:260px;object-fit:cover;border-radius:12px;margin-bottom:10px;">

            <h3><?= htmlspecialchars($row['nama']) ?></h3>

            <hr>

            <p><b>Kategori:</b> <?= $row['kategori'] ?></p>
            <p><b>Alamat:</b> <?= $row['alamat'] ?></p>
            <p><b>Jam Buka:</b> <?= $row['jam_buka'] ?></p>
            <p><b>Rating:</b> <?= number_format($row['rating'],1) ?> ⭐</p>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="card-modern">

            <div class="card-header-modern">
                <h5>Lokasi</h5>
            </div>

            <div class="card-body-modern">

                <?php if($row['maps_link']): ?>
                    <a href="<?= $row['maps_link'] ?>" target="_blank"
                       class="btn-primary-modern">
                        Buka Google Maps
                    </a>
                <?php else: ?>
                    <p class="text-muted">Tidak ada maps</p>
                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?php include '../../template/footer.php'; ?>