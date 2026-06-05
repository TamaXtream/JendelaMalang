<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);

$row = $conn->query("
    SELECT *
    FROM budaya_artikel
    WHERE id = $id
    LIMIT 1
")->fetch_assoc();

if (!$row) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Data tidak ditemukan'
    ];

    header("Location: index.php");
    exit;
}

$page_title = 'Edit Artikel Budaya';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = sanitize($conn, $_POST['nama']);
    $deskripsi = sanitize($conn, $_POST['deskripsi']);

    $status = ($_POST['status'] ?? 'publish') === 'draft'
        ? 'draft'
        : 'publish';

    if (!$nama) {
        $error = "Nama artikel wajib diisi";
    }

    $gambar = $row['gambar'];

    // Upload gambar baru
    if (!$error && !empty($_FILES['gambar']['name'])) {

        $upload = uploadGambar('gambar', 'budaya');

        if (!$upload['success']) {

            $error = $upload['error'];

        } else {

            if (!empty($row['gambar'])) {
                deleteGambar($row['gambar']);
            }

            $gambar = $upload['filename'];
        }
    }

    if (!$error) {

        $stmt = $conn->prepare("
            UPDATE budaya_artikel
            SET
                nama = ?,
                deskripsi = ?,
                gambar = ?,
                status = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssi",
            $nama,
            $deskripsi,
            $gambar,
            $status,
            $id
        );

        if ($stmt->execute()) {

            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Artikel budaya berhasil diperbarui'
            ];

            header("Location: index.php");
            exit;
        }

        $error = "Gagal memperbarui data";
    }
}

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<div class="row justify-content-center">
<div class="col-lg-8">

<?php if($error): ?>
<div class="alert-modern error mb-4">
    <i class="bi bi-exclamation-circle me-2"></i>
    <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<div class="card-modern">

    <div class="card-header-modern">
        <h5>
            <i class="bi bi-pencil-square me-2 text-orange"></i>
            Edit Artikel Budaya
        </h5>

        <a href="index.php"
           class="btn-secondary-modern"
           style="padding:7px 14px;font-size:13px;">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="card-body-modern">

        <form method="POST" enctype="multipart/form-data">

            <div class="row g-3">

                <!-- NAMA -->
                <div class="col-12">
                    <label class="form-label-modern">
                        Nama Artikel
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control-modern"
                        value="<?= htmlspecialchars($row['nama']) ?>"
                        required>
                </div>

                <!-- STATUS -->
                <div class="col-md-6">
                    <label class="form-label-modern">
                        Status
                    </label>

                    <select
                        name="status"
                        class="form-select-modern">

                        <option value="publish"
                            <?= $row['status']=='publish' ? 'selected' : '' ?>>
                            Publish
                        </option>

                        <option value="draft"
                            <?= $row['status']=='draft' ? 'selected' : '' ?>>
                            Draft
                        </option>

                    </select>
                </div>

                <!-- CREATED -->
                <div class="col-md-6">
                    <label class="form-label-modern">
                        Dibuat
                    </label>

                    <input
                        type="text"
                        class="form-control-modern"
                        value="<?= date('d F Y', strtotime($row['created_at'])) ?>"
                        readonly>
                </div>

                <!-- DESKRIPSI -->
                <div class="col-12">
                    <label class="form-label-modern">
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        rows="6"
                        class="form-control-modern"><?= htmlspecialchars($row['deskripsi']) ?></textarea>
                </div>

                <!-- GAMBAR -->
                <div class="col-12">
                    <label class="form-label-modern">
                        Gambar
                    </label>

                    <?php if(!empty($row['gambar'])): ?>
                    <div class="mb-3">
                        <img
                            src="../../../src/assets/uploads/<?= $row['gambar'] ?>"
                            style="
                                height:120px;
                                border-radius:12px;
                                object-fit:cover;
                                border:1px solid #eee;
                            ">
                    </div>
                    <?php endif; ?>

                    <input
                        type="file"
                        name="gambar"
                        class="form-control-modern">
                </div>

                <!-- INFO -->
                <div class="col-md-6">
                    <label class="form-label-modern">
                        Jumlah Objek Budaya
                    </label>

                    <input
                        type="text"
                        class="form-control-modern"
                        value="<?= $row['jumlah_objek'] ?>"
                        readonly>
                </div>

            </div>

            <div class="d-flex gap-2 mt-4 pt-3"
                 style="border-top:1px solid var(--border);">

                <button
                    type="submit"
                    class="btn-primary-modern">

                    <i class="bi bi-check-lg"></i>
                    Update
                </button>

                <a href="index.php"
                   class="btn-secondary-modern">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

</div>
</div>

<?php include '../../template/footer.php'; ?>