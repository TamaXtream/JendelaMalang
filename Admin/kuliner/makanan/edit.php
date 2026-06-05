<?php
session_start();
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);

$row = $conn->query("SELECT * FROM kuliner_makanan WHERE id=$id LIMIT 1")->fetch_assoc();

if (!$row) {
    $_SESSION['flash'] = ['type'=>'error','message'=>'Data tidak ditemukan'];
    header("Location: index.php");
    exit;
}

$page_title = 'Edit Makanan';
$error = '';

/* =====================
   UPDATE DATA
===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = sanitize($conn, $_POST['nama']);
    $kategori = sanitize($conn, $_POST['kategori']);
    $rating = floatval($_POST['rating']);
    $deskripsi = sanitize($conn, $_POST['deskripsi']);

    $status = in_array($_POST['status'] ?? '', ['publish','draft'])
        ? $_POST['status']
        : 'publish';

    $gambar = $row['gambar'];

    /* upload gambar baru */
    if (!empty($_FILES['gambar']['name'])) {

        $upload = uploadGambar('gambar', 'makanan');

        if (!$upload['success']) {
            $error = $upload['error'];
        } else {
            deleteGambar($row['gambar']);
            $gambar = $upload['filename'];
        }
    }

    if (!$error) {

        $stmt = $conn->prepare("
    UPDATE kuliner_makanan SET
        nama=?,
        kategori=?,
        rating=?,
        deskripsi=?,
        gambar=?,
        status=?
    WHERE id=?
");

        $stmt->bind_param(
            "ssdsssi",
            $nama,
            $kategori,
            $rating,
            $deskripsi,
            $gambar,
            $status,
            $id
        );

        if ($stmt->execute()) {
            $_SESSION['flash'] = ['type'=>'success','message'=>'Makanan berhasil diupdate!'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal update data";
        }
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
        <h5><i class="bi bi-pencil-square me-2 text-orange"></i>Edit Makanan</h5>
        <a href="index.php" class="btn-secondary-modern" style="padding:7px 14px;font-size:13px;">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card-body-modern">

        <form method="POST" enctype="multipart/form-data">

            <div class="row g-3">

                <!-- NAMA -->
                <div class="col-md-8">
                    <label class="form-label-modern">Nama Makanan</label>
                    <input type="text"
                           name="nama"
                           class="form-control-modern"
                           value="<?= htmlspecialchars($row['nama']) ?>"
                           required>
                </div>

                <!-- KATEGORI -->
                <div class="col-md-4">
                    <label class="form-label-modern">Kategori</label>
                    <input type="text"
                           name="kategori"
                           class="form-control-modern"
                           value="<?= htmlspecialchars($row['kategori']) ?>">
                </div>

                <!-- RATING -->
                <div class="col-md-6">
                    <label class="form-label-modern">Rating</label>
                    <input type="number"
                           step="0.1"
                           max="5"
                           name="rating"
                           class="form-control-modern"
                           value="<?= $row['rating'] ?>">
                </div>

                <!-- STATUS -->
                <div class="col-md-6">
                    <label class="form-label-modern">Status</label>
                    <select name="status" class="form-select-modern">

                        <option value="publish" <?= $row['status']=='publish'?'selected':'' ?>>
                            Publish
                        </option>

                        <option value="draft" <?= $row['status']=='draft'?'selected':'' ?>>
                            Draft
                        </option>

                    </select>
                </div>

                <!-- DESKRIPSI -->
                <div class="col-12">
                    <label class="form-label-modern">Deskripsi</label>
                    <textarea name="deskripsi"
                              class="form-control-modern"
                              rows="5"><?= htmlspecialchars($row['deskripsi']) ?></textarea>
                </div>

                <!-- GAMBAR -->
                <div class="col-12">
                    <label class="form-label-modern">Gambar</label>

                    <?php if($row['gambar']): ?>
                        <div class="mb-2">
                            <img src="../../../src/assets/uploads/<?= $row['gambar'] ?>"
                                 style="height:90px;border-radius:10px;">
                        </div>
                    <?php endif; ?>

                    <input type="file"
                           name="gambar"
                           class="form-control-modern">
                </div>

            </div>

            <div class="d-flex gap-2 mt-4 pt-3"
                 style="border-top:1px solid var(--border);">

                <button class="btn-primary-modern">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>

                <a href="index.php" class="btn-secondary-modern">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

</div>
</div>

<?php include '../../template/footer.php'; ?>