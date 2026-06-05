<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$page_title = 'Tambah Budaya';

$error = '';

$kategori = $conn->query("
    SELECT *
    FROM budaya_artikel
    ORDER BY nama ASC
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kategori_id = intval($_POST['kategori_id'] ?? 0);
    $nama        = sanitize($conn, $_POST['nama']);
    $deskripsi   = sanitize($conn, $_POST['deskripsi']);
    $lokasi      = sanitize($conn, $_POST['lokasi']);
    $slug        = sanitize($conn, $_POST['slug']);
    $isi         = sanitize($conn, $_POST['isi']);

    $status = ($_POST['status'] ?? 'publish') == 'draft'
        ? 'draft'
        : 'publish';

    $gambar   = '';
    $gallery1 = '';
    $gallery2 = '';
    $gallery3 = '';

    if (!$kategori_id) {
        $error = "Kategori wajib dipilih";
    }

    if (!$error && !$nama) {
        $error = "Nama budaya wajib diisi";
    }

    /* ======================
       GAMBAR UTAMA
    ====================== */
    if (!$error && !empty($_FILES['gambar']['name'])) {

        $upload = uploadGambar('gambar', 'budaya');

        if (!$upload['success']) {
            $error = $upload['error'];
        } else {
            $gambar = $upload['filename'];
        }
    }

    /* ======================
       GALLERY 1
    ====================== */
    if (!$error && !empty($_FILES['gallery1']['name'])) {

        $upload = uploadGambar('gallery1', 'budaya');

        if (!$upload['success']) {
            $error = $upload['error'];
        } else {
            $gallery1 = $upload['filename'];
        }
    }

    /* ======================
       GALLERY 2
    ====================== */
    if (!$error && !empty($_FILES['gallery2']['name'])) {

        $upload = uploadGambar('gallery2', 'budaya');

        if (!$upload['success']) {
            $error = $upload['error'];
        } else {
            $gallery2 = $upload['filename'];
        }
    }

    /* ======================
       GALLERY 3
    ====================== */
    if (!$error && !empty($_FILES['gallery3']['name'])) {

        $upload = uploadGambar('gallery3', 'budaya');

        if (!$upload['success']) {
            $error = $upload['error'];
        } else {
            $gallery3 = $upload['filename'];
        }
    }

    if (!$error) {

        $stmt = $conn->prepare("
            INSERT INTO budaya_detail
            (
                kategori_id,
                nama,
                deskripsi,
                gambar,
                lokasi,
                slug,
                isi,
                status,
                gallery1,
                gallery2,
                gallery3,
                created_at
            )
            VALUES
            (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW()
            )
        ");

        $stmt->bind_param(
            "issssssssss",
            $kategori_id,
            $nama,
            $deskripsi,
            $gambar,
            $lokasi,
            $slug,
            $isi,
            $status,
            $gallery1,
            $gallery2,
            $gallery3
        );

        if ($stmt->execute()) {

            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Data budaya berhasil ditambahkan'
            ];

            header("Location: index.php?kategori_id=" . $kategori_id);
            exit;
        }

        $error = "Gagal menyimpan data";
    }
}

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<div class="row justify-content-center">
<div class="col-lg-10">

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
            Tambah Budaya
        </h5>

        <a href="javascript:history.back()"
           class="btn-secondary-modern"
           style="padding:7px 14px;font-size:13px;">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

    </div>

    <div class="card-body-modern">

        <form method="POST" enctype="multipart/form-data">

            <div class="row g-3">

                <!-- KATEGORI -->
                <div class="col-md-6">

                    <label class="form-label-modern">
                        Kategori
                    </label>

                    <select
                        name="kategori_id"
                        class="form-select-modern"
                        required>

                        <option value="">
                            Pilih Kategori
                        </option>

                        <?php
                        mysqli_data_seek($kategori, 0);
                        while($kat = $kategori->fetch_assoc()):
                        ?>

                        <option
                            value="<?= $kat['id'] ?>"
                            <?= (($_POST['kategori_id'] ?? '') == $kat['id']) ? 'selected' : '' ?>>

                            <?= htmlspecialchars($kat['nama']) ?>

                        </option>

                        <?php endwhile; ?>

                    </select>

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

                <!-- NAMA -->
                <div class="col-12">

                    <label class="form-label-modern">
                        Nama Budaya
                    </label>

                    <input
    type="text"
    name="nama"
    id="nama"
    class="form-control-modern"
    value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
    required>

                </div>

                <!-- LOKASI -->
                <div class="col-md-6">

                    <label class="form-label-modern">
                        Lokasi
                    </label>

                    <input
                        type="text"
                        name="lokasi"
                        class="form-control-modern"
                        value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>">

                </div>

                <!-- SLUG -->
                <div class="col-md-6">

                    <label class="form-label-modern">
                        Slug
                    </label>

                    <input
    type="text"
    name="slug"
    id="slug"
    class="form-control-modern"
    value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>">

                </div>

                <!-- GAMBAR -->
                <div class="col-md-6">

                    <label class="form-label-modern">
                        Gambar Utama
                    </label>

                    <input
                        type="file"
                        name="gambar"
                        class="form-control-modern">

                </div>

                <!-- GALLERY 1 -->
                <div class="col-md-6">

                    <label class="form-label-modern">
                        Gallery 1
                    </label>

                    <input
                        type="file"
                        name="gallery1"
                        class="form-control-modern">

                </div>

                <!-- GALLERY 2 -->
                <div class="col-md-6">

                    <label class="form-label-modern">
                        Gallery 2
                    </label>

                    <input
                        type="file"
                        name="gallery2"
                        class="form-control-modern">

                </div>

                <!-- GALLERY 3 -->
                <div class="col-md-6">

                    <label class="form-label-modern">
                        Gallery 3
                    </label>

                    <input
                        type="file"
                        name="gallery3"
                        class="form-control-modern">

                </div>

                <!-- DESKRIPSI -->
                <div class="col-12">

                    <label class="form-label-modern">
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        rows="4"
                        class="form-control-modern"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>

                </div>

                <!-- ISI -->
                <div class="col-12">

                    <label class="form-label-modern">
                        Isi Lengkap
                    </label>

                    <textarea
                        name="isi"
                        rows="10"
                        class="form-control-modern"><?= htmlspecialchars($_POST['isi'] ?? '') ?></textarea>

                </div>

            </div>

            <div
                class="d-flex gap-2 mt-4 pt-3"
                style="border-top:1px solid var(--border);">

                <button
                    type="submit"
                    class="btn-primary-modern">

                    <i class="bi bi-check-lg"></i>
                    Simpan

                </button>

                <a
                    href="javascript:history.back()"
                    class="btn-secondary-modern">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

</div>
</div>

<script>
document.getElementById('nama').addEventListener('input', function() {

    let slug = this.value
        .toLowerCase()
        .trim()
        .replace(/\s+/g, '-')      // spasi jadi -
        .replace(/[^\w\-]+/g, '')  // hapus karakter aneh
        .replace(/\-\-+/g, '-');   // hindari --

    document.getElementById('slug').value = slug;

});
</script>

<?php include '../../template/footer.php'; ?>