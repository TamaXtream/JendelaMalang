<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';

requireLogin();

$page_title = 'Detail Event';

/* =====================
   GET ID
===================== */
$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("
    SELECT *
    FROM budaya_event
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Data tidak ditemukan'
    ];

    header("Location: index.php");
    exit;
}
?>

<?php include '../../template/header.php'; ?>
<?php include '../../template/sidebar.php'; ?>

<!-- DETAIL WRAPPER -->
<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold"><?= htmlspecialchars($data['nama_event']) ?></h3>
            <p class="text-muted mb-0">
                Detail event budaya
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="edit.php?id=<?= $data['id'] ?>"
               class="btn btn-primary-modern">
                <i class="bi bi-pencil"></i> Edit
            </a>

            <a href="index.php"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </div>

    <!-- CONTENT -->
    <div class="row g-4">

        <!-- IMAGE -->
        <div class="col-lg-5">

            <div class="card-modern p-3">

                <?php if($data['gambar']): ?>
                    <img src="../../../src/assets/uploads/<?= $data['gambar'] ?>"
                         style="width:100%;border-radius:15px;object-fit:cover;">
                <?php else: ?>
                    <div style="text-align:center;color:#999;padding:50px;">
                        Tidak ada gambar
                    </div>
                <?php endif; ?>

                <div class="mt-3">

                    <span class="badge-status badge-<?= $data['status'] ?>">
                        <?= ucfirst($data['status']) ?>
                    </span>

                    <span style="margin-left:10px;color:#666;">
                        <?= ucfirst($data['kategori']) ?>
                    </span>

                </div>

            </div>

        </div>

        <!-- INFO -->
        <div class="col-lg-7">

            <div class="card-modern p-4">

                <h5 class="mb-3">Informasi Event</h5>

                <table class="table table-borderless">

                    <tr>
                        <td><strong>Nama Event</strong></td>
                        <td><?= htmlspecialchars($data['nama_event']) ?></td>
                    </tr>

                    <tr>
                        <td><strong>Tanggal</strong></td>
                        <td><?= $data['tanggal_event'] ?></td>
                    </tr>

                    <tr>
                        <td><strong>Jam</strong></td>
                        <td><?= htmlspecialchars($data['jam']) ?></td>
                    </tr>

                    <tr>
                        <td><strong>Lokasi</strong></td>
                        <td><?= htmlspecialchars($data['lokasi']) ?></td>
                    </tr>

                    <tr>
                        <td><strong>Harga</strong></td>
                        <td>
                            <?= $data['harga'] ? 'Rp '.htmlspecialchars($data['harga']) : '-' ?>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Link</strong></td>
                        <td>
                            <?php if($data['link']): ?>
                                <a href="<?= htmlspecialchars($data['link']) ?>" target="_blank">
                                    <?= htmlspecialchars($data['link']) ?>
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>

                </table>

            </div>

        </div>

        <!-- DESKRIPSI FULL -->
        <div class="col-12">

            <div class="card-modern p-4">

                <h5>Deskripsi</h5>

                <p style="color:#555;line-height:1.7;">
                    <?= nl2br(htmlspecialchars($data['deskripsi'])) ?>
                </p>

            </div>

        </div>

    </div>

</div>

<?php include '../../template/footer.php'; ?>