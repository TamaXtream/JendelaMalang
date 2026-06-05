<?php
session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);

$row = $conn->query("SELECT * FROM sejarah WHERE id=$id")->fetch_assoc();

if (!$row) {
    header("Location: index.php");
    exit;
}

include '../template/header.php';
include '../template/sidebar.php';
?>

<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card-modern">

    <div class="card-header-modern">
        <h5><?= htmlspecialchars($row['judul']) ?></h5>
        <a href="index.php" class="btn-secondary-modern">Kembali</a>
    </div>

    <div class="card-body-modern">

        <?php if($row['gambar']): ?>
            <img src="../../src/assets/uploads/<?= $row['gambar'] ?>"
                 style="width:100%;border-radius:12px;margin-bottom:15px;">
        <?php endif; ?>

        <h6><?= htmlspecialchars($row['subjudul']) ?></h6>

        <p class="text-muted"><?= htmlspecialchars($row['keterangan_gambar']) ?></p>

        <hr>

        <div>
            <?= nl2br($row['isi']) ?>
        </div>

        <hr>

        <small>
            Kategori: <?= htmlspecialchars($row['kategori']) ?> |
            Status: <?= $row['status'] ?> |
            Dibuat: <?= date('d M Y', strtotime($row['created_at'])) ?>
        </small>

    </div>

</div>

</div>
</div>

<?php include '../template/footer.php'; ?>