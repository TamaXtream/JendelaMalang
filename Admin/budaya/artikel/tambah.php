<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$page_title = 'Tambah Artikel Budaya';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = sanitize($conn, $_POST['nama']);
    $deskripsi = sanitize($conn, $_POST['deskripsi']);
    $status = ($_POST['status'] ?? 'publish') === 'draft'
        ? 'draft'
        : 'publish';

    $gambar = '';

    if (!$nama) {
        $error = "Nama artikel wajib diisi";
    }

    // Upload gambar
    if (!$error && !empty($_FILES['gambar']['name'])) {

        $upload = uploadGambar('gambar', 'budaya');

        if (!$upload['success']) {
            $error = $upload['error'];
        } else {
            $gambar = $upload['filename'];
        }
    }

    if (!$error) {

        $stmt = $conn->prepare("
            INSERT INTO budaya_artikel
            (
                nama,
                deskripsi,
                gambar,
                jumlah_objek,
                status,
                created_at
            )
            VALUES
            (
                ?, ?, ?, 0, ?, NOW()
            )
        ");

        $stmt->bind_param(
            "ssss",
            $nama,
            $deskripsi,
            $gambar,
            $status
        );

        if ($stmt->execute()) {

            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Artikel budaya berhasil ditambahkan'
            ];

            header("Location: index.php");
            exit;
        }

        $error = "Gagal menyimpan data";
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
            <i class="bi bi-plus-circle me-2 text-orange"></i>
            Tambah Artikel Budaya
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
                        value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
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

                        <option value="publish">
                            Publish
                        </option>

                        <option value="draft">
                            Draft
                        </option>

                    </select>
                </div>

                <!-- GAMBAR -->
                <div class="col-md-6">
                    <label class="form-label-modern">
                        Gambar
                    </label>

                    <input
                        type="file"
                        name="gambar"
                        class="form-control-modern">
                </div>

                <!-- DESKRIPSI -->
                <div class="col-12">
                    <label class="form-label-modern">
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        rows="6"
                        class="form-control-modern"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                </div>

            </div>

            <div class="d-flex gap-2 mt-4 pt-3"
                 style="border-top:1px solid var(--border);">

                <button type="submit" class="btn-primary-modern">
                    <i class="bi bi-check-lg"></i>
                    Simpan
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