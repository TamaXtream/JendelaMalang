<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$page_title = 'Detail Budaya';

$id = intval($_GET['id'] ?? 0);

$data = $conn->query("
    SELECT *
    FROM budaya_detail
    WHERE id = $id
")->fetch_assoc();

if(!$data){
    header("Location:index.php");
    exit;
}

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<div class="container-fluid">

<div class="row justify-content-center">
<div class="col-lg-10">

<!-- CARD UTAMA -->
<div class="card-modern">

    <!-- HEADER -->
    <div class="card-header-modern d-flex justify-content-between align-items-center">

        <div>
            <h5 class="mb-0">
                <?= htmlspecialchars($data['nama']) ?>
            </h5>

            <small style="color:var(--muted);">
                <?= htmlspecialchars($data['lokasi']) ?>
            </small>
        </div>

        <div class="d-flex gap-2">

            <a href="edit.php?id=<?= $data['id'] ?>"
               class="btn-primary-modern">
                <i class="bi bi-pencil"></i>
                Edit
            </a>

            <a href="index.php?kategori_id=<?= $data['kategori_id'] ?>"
               class="btn-secondary-modern">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>

    </div>

    <!-- BODY -->
    <div class="card-body-modern">

        <!-- GAMBAR UTAMA -->
        <?php if($data['gambar']): ?>
        <img
            src="../../../src/assets/uploads/<?= $data['gambar'] ?>"
            style="
                width:100%;
                max-height:420px;
                object-fit:cover;
                border-radius:16px;
                margin-bottom:20px;
            ">
        <?php endif; ?>

        <!-- INFO -->
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div style="padding:12px;border:1px solid var(--border);border-radius:12px;">
                    <small>Status</small><br>
                    <b><?= ucfirst($data['status']) ?></b>
                </div>
            </div>

            <div class="col-md-4">
                <div style="padding:12px;border:1px solid var(--border);border-radius:12px;">
                    <small>Slug</small><br>
                    <b><?= htmlspecialchars($data['slug']) ?></b>
                </div>
            </div>

            <div class="col-md-4">
                <div style="padding:12px;border:1px solid var(--border);border-radius:12px;">
                    <small>Lokasi</small><br>
                    <b><?= htmlspecialchars($data['lokasi']) ?></b>
                </div>
            </div>

        </div>

        <!-- DESKRIPSI -->
        <div class="mb-4">

            <h6>Deskripsi</h6>

            <p style="color:#555;line-height:1.6;">
                <?= nl2br(htmlspecialchars($data['deskripsi'])) ?>
            </p>

        </div>

        <!-- ISI -->
        <div class="mb-4">

            <h6>Isi Lengkap</h6>

            <div style="color:#444;line-height:1.8;">
                <?= nl2br(htmlspecialchars($data['isi'])) ?>
            </div>

        </div>

        <!-- GALLERY -->
        <div class="mb-3">

            <h6>Galeri</h6>

            <div class="row g-3">

                <?php if($data['gallery1']): ?>
                <div class="col-md-4">
                    <img src="../../../src/assets/uploads/<?= $data['gallery1'] ?>"
                         style="width:100%;height:160px;object-fit:cover;border-radius:12px;">
                </div>
                <?php endif; ?>

                <?php if($data['gallery2']): ?>
                <div class="col-md-4">
                    <img src="../../../src/assets/uploads/<?= $data['gallery2'] ?>"
                         style="width:100%;height:160px;object-fit:cover;border-radius:12px;">
                </div>
                <?php endif; ?>

                <?php if($data['gallery3']): ?>
                <div class="col-md-4">
                    <img src="../../../src/assets/uploads/<?= $data['gallery3'] ?>"
                         style="width:100%;height:160px;object-fit:cover;border-radius:12px;">
                </div>
                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

</div>
</div>

</div>

<?php include '../../template/footer.php'; ?>