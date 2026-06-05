<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kategori = sanitize($conn, $_POST['kategori'] ?? '');
    $nama = sanitize($conn, $_POST['nama'] ?? '');
    $slug = makeSlug($nama);
    $alamat = sanitize($conn, $_POST['alamat'] ?? '');
    $rating = floatval($_POST['rating'] ?? 0);
    $jam_buka = sanitize($conn, $_POST['jam_buka'] ?? '');
    $maps_link = sanitize($conn, $_POST['maps_link'] ?? '');

    $gambar = '';

    // upload gambar
    if (!empty($_FILES['gambar']['name'])) {

        $upload = uploadGambar('gambar', 'kuliner_tempat');

        if (!$upload['success']) {
            $error = $upload['error'];
        } else {
            $gambar = $upload['filename'];
        }
    }

    if (!$error) {

        // 🔥 PASTI KE TABLE kuliner_tempat
        $stmt = $conn->prepare("
            INSERT INTO kuliner_tempat
            (kategori, nama, slug, alamat, rating, jam_buka, maps_link, gambar, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->bind_param(
            "ssssssss",
            $kategori,
            $nama,
            $slug,
            $alamat,
            $rating,
            $jam_buka,
            $maps_link,
            $gambar
        );

        if ($stmt->execute()) {

            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Kuliner tempat berhasil ditambahkan!'
            ];

            header("Location: index.php");
            exit;

        } else {
            $error = "Gagal menyimpan ke database";
        }
    }
}

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card-modern">

    <div class="card-header-modern">
        <h5>Tambah Kuliner Tempat</h5>
        <a href="index.php" class="btn-secondary-modern">Kembali</a>
    </div>

    <div class="card-body-modern">

        <?php if($error): ?>
            <div class="alert-modern error mb-3">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Kategori</label>
                    <input type="text" name="kategori" class="form-control-modern">
                </div>

                <div class="col-md-6">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control-modern" required>
                </div>

                <div class="col-12">
                    <label>Alamat</label>
                    <input type="text" name="alamat" class="form-control-modern">
                </div>

                <div class="col-md-4">
                    <label>Rating</label>
                    <input type="number" step="0.1" name="rating" class="form-control-modern">
                </div>

                <div class="col-md-4">
                    <label>Jam Buka</label>
                    <input type="text" name="jam_buka" class="form-control-modern">
                </div>

                <div class="col-md-4">
                    <label>Maps Link</label>
                    <input type="text" name="maps_link" class="form-control-modern">
                </div>

                <div class="col-12">
                    <label>Gambar</label>
                    <input type="file" name="gambar" class="form-control-modern">
                </div>

            </div>

            <div class="mt-4">
                <button class="btn-primary-modern">
                    Simpan
                </button>
            </div>

        </form>

    </div>

</div>

</div>
</div>

<?php include '../../template/footer.php'; ?>