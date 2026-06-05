<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);

$row = $conn->query("
    SELECT * FROM kuliner_tempat
    WHERE id=$id
    LIMIT 1
")->fetch_assoc();

if (!$row) {
    $_SESSION['flash'] = ['type'=>'error','message'=>'Data tidak ditemukan'];
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kategori = sanitize($conn, $_POST['kategori']);
    $nama = sanitize($conn, $_POST['nama']);
    $slug = sanitize($conn, $_POST['slug'] ?? makeSlug($nama));
    $alamat = sanitize($conn, $_POST['alamat']);
    $rating = floatval($_POST['rating']);
    $jam_buka = sanitize($conn, $_POST['jam_buka']);
    $maps_link = sanitize($conn, $_POST['maps_link']);

    $gambar = $row['gambar'];

    if (!empty($_FILES['gambar']['name'])) {

        $upload = uploadGambar('gambar','kuliner');

        if (!$upload['success']) {
            $error = $upload['error'];
        } else {
            deleteGambar($row['gambar']);
            $gambar = $upload['filename'];
        }
    }

    if (!$error) {

        $stmt = $conn->prepare("
            UPDATE kuliner_tempat SET
                kategori=?,
                nama=?,
                slug=?,
                alamat=?,
                rating=?,
                jam_buka=?,
                maps_link=?,
                gambar=?,
                updated_at=NOW()
            WHERE id=?
        ");

        $stmt->bind_param(
            "ssssssssi",
            $kategori,
            $nama,
            $slug,
            $alamat,
            $rating,
            $jam_buka,
            $maps_link,
            $gambar,
            $id
        );

        if ($stmt->execute()) {
            $_SESSION['flash'] = ['type'=>'success','message'=>'Data berhasil diupdate'];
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
    <div class="alert-modern error mb-3">
        <?= $error ?>
    </div>
<?php endif; ?>

<div class="card-modern">

    <div class="card-header-modern">
        <h5>Edit Kuliner Tempat</h5>
        <a href="index.php" class="btn-secondary-modern">Kembali</a>
    </div>

    <div class="card-body-modern">

        <form method="POST" enctype="multipart/form-data">

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Kategori</label>
                    <input type="text" name="kategori"
                           class="form-control-modern"
                           value="<?= htmlspecialchars($row['kategori']) ?>">
                </div>

                <div class="col-md-6">
                    <label>Nama</label>
                    <input type="text" name="nama"
                           class="form-control-modern"
                           value="<?= htmlspecialchars($row['nama']) ?>">
                </div>

                <div class="col-12">
                    <label>Slug</label>
                    <input type="text" name="slug"
                           class="form-control-modern"
                           value="<?= htmlspecialchars($row['slug']) ?>">
                </div>

                <div class="col-12">
                    <label>Alamat</label>
                    <input type="text" name="alamat"
                           class="form-control-modern"
                           value="<?= htmlspecialchars($row['alamat']) ?>">
                </div>

                <div class="col-md-4">
                    <label>Rating</label>
                    <input type="number" step="0.1"
                           name="rating"
                           class="form-control-modern"
                           value="<?= $row['rating'] ?>">
                </div>

                <div class="col-md-4">
                    <label>Jam Buka</label>
                    <input type="text"
                           name="jam_buka"
                           class="form-control-modern"
                           value="<?= htmlspecialchars($row['jam_buka']) ?>">
                </div>

                <div class="col-md-4">
                    <label>Maps Link</label>
                    <input type="text"
                           name="maps_link"
                           class="form-control-modern"
                           value="<?= htmlspecialchars($row['maps_link']) ?>">
                </div>

                <div class="col-12">
                    <label>Gambar</label>

                    <?php if($row['gambar']): ?>
                        <img src="../../../src/assets/uploads/<?= $row['gambar'] ?>"
                             style="height:80px;border-radius:10px;margin-bottom:10px;">
                    <?php endif; ?>

                    <input type="file" name="gambar"
                           class="form-control-modern">
                </div>

            </div>

            <div class="mt-4 d-flex gap-2">

                <button class="btn-primary-modern">
                    Simpan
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