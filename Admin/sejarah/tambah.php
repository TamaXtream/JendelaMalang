<?php
session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';
requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul = sanitize($conn, $_POST['judul']);
    $subjudul = sanitize($conn, $_POST['subjudul']);
    $isi = $_POST['isi'];
    $kategori = sanitize($conn, $_POST['kategori']);
    $keterangan_gambar = sanitize($conn, $_POST['keterangan_gambar']);
    $status = $_POST['status'] ?? 'publish';

    $slug = makeSlug($judul);

    $gambar = '';

    if (!empty($_FILES['gambar']['name'])) {

        $upload = uploadGambar('gambar', 'sejarah');

        if (!$upload['success']) {
            $error = $upload['error'];
        } else {
            $gambar = $upload['filename'];
        }
    }

    if (!$error) {

        $stmt = $conn->prepare("
            INSERT INTO sejarah
            (judul, slug, subjudul, isi, gambar, keterangan_gambar, kategori, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->bind_param(
            "ssssssss",
            $judul,
            $slug,
            $subjudul,
            $isi,
            $gambar,
            $keterangan_gambar,
            $kategori,
            $status
        );

        if ($stmt->execute()) {
            $_SESSION['flash'] = ['type'=>'success','message'=>'Sejarah berhasil ditambahkan'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data";
        }
    }
}

include '../template/header.php';
include '../template/sidebar.php';
?>

<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card-modern">

    <div class="card-header-modern">
        <h5>Tambah Sejarah</h5>
        <a href="index.php" class="btn-secondary-modern">Kembali</a>
    </div>

    <div class="card-body-modern">

        <?php if($error): ?>
            <div class="alert-modern error mb-3"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control-modern" required>
                </div>

                <div class="col-md-6">
                    <label>Sub Judul</label>
                    <input type="text" name="subjudul" class="form-control-modern">
                </div>

                <div class="col-12">
                    <label>Isi</label>
                    <textarea name="isi" class="form-control-modern" rows="5"></textarea>
                </div>

                <div class="col-md-6">
                    <label>Kategori</label>
                    <input type="text" name="kategori" class="form-control-modern">
                </div>

                <div class="col-md-6">
                    <label>Status</label>
                    <select name="status" class="form-select-modern">
                        <option value="publish">Publish</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>

                <div class="col-12">
                    <label>Keterangan Gambar</label>
                    <input type="text" name="keterangan_gambar" class="form-control-modern">
                </div>

                <div class="col-12">
                    <label>Gambar</label>
                    <input type="file" name="gambar" class="form-control-modern">
                </div>

            </div>

            <div class="mt-4">
                <button class="btn-primary-modern">Simpan</button>
            </div>

        </form>

    </div>

</div>

</div>
</div>

<?php include '../template/footer.php'; ?>