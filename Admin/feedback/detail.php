<?php

session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';

requireLogin();

$id = (int)($_GET['id'] ?? 0);

$query = $conn->query("
    SELECT *
    FROM feedback
    WHERE id = '$id'
");

if($query->num_rows == 0){
    header("Location: index.php");
    exit;
}

$row = $query->fetch_assoc();

$page_title = "Detail Feedback";

include '../template/header.php';
include '../template/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Detail Feedback</h3>
        <p class="text-muted mb-0">
            Informasi lengkap feedback pengguna
        </p>
    </div>

    <a href="index.php" class="btn btn-secondary">
        Kembali
    </a>

</div>


<div class="card-modern">

    <div class="card-header-modern">
        <h5>Data Feedback</h5>
    </div>

    <div class="p-4">

        <div class="row g-4">

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Nama
                </label>

                <div class="detail-box">
                    <?= $row['anonim']
                        ? '<i>Anonim</i>'
                        : htmlspecialchars($row['nama']) ?>
                </div>

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Email
                </label>

                <div class="detail-box">
                    <?= htmlspecialchars($row['email']) ?>
                </div>

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Kategori
                </label>

                <div class="detail-box">
                    <?= htmlspecialchars($row['kategori']) ?>
                </div>

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Rating
                </label>

                <div class="detail-box">
                    <?= $row['rating'] ?> ⭐
                </div>

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Status
                </label>

                <div class="detail-box">

                    <?php if($row['status'] == 'selesai'): ?>

                        <span class="badge bg-success">
                            Sudah Dikerjakan
                        </span>

                    <?php else: ?>

                        <span class="badge bg-warning text-dark">
                            Belum Dikerjakan
                        </span>

                    <?php endif; ?>

                </div>

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Tanggal
                </label>

                <div class="detail-box">
                    <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
                </div>

            </div>

            <div class="col-12">

                <label class="form-label fw-semibold">
                    Pesan Feedback
                </label>

                <div class="detail-box message-box">

                    <?= nl2br(htmlspecialchars($row['pesan'])) ?>

                </div>

            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex gap-2">

            <?php if($row['status'] == 'belum'): ?>

                <a href="update_status.php?id=<?= $row['id'] ?>"
                   class="btn btn-success"
                   onclick="return confirm('Tandai feedback ini sudah selesai?')">

                    <i class="bi bi-check-lg"></i>
                    Tandai Selesai

                </a>

            <?php endif; ?>

            <a href="hapus.php?id=<?= $row['id'] ?>"
   class="btn btn-danger"
   onclick="return confirm('Yakin ingin menghapus feedback ini?')">

    <i class="bi bi-trash"></i>
    Hapus

</a>

        </div>

    </div>

</div>


<style>

.detail-box{
    background:#f8fafc;
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:12px 15px;
    min-height:50px;
    display:flex;
    align-items:center;
}

.message-box{
    align-items:flex-start;
    min-height:180px;
    line-height:1.7;
    white-space:pre-wrap;
}

</style>

<?php include '../template/footer.php'; ?>