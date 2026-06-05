<?php
session_start();
require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';
requireLogin();

/* =====================
   GET DATA
===================== */
$id = intval($_GET['id'] ?? 0);

$row = $conn->query("SELECT * FROM sejarah WHERE id=$id LIMIT 1")->fetch_assoc();

if (!$row) {
    $_SESSION['flash'] = ['type'=>'error','message'=>'Data tidak ditemukan'];
    header("Location: index.php");
    exit;
}

$page_title = "Edit Sejarah";
$error = '';

/* =====================
   SLUG FUNCTION
===================== */
function slugify($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

/* =====================
   UPDATE
===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul     = sanitize($conn, $_POST['judul']);
    $slug      = slugify($judul);
    $subjudul  = sanitize($conn, $_POST['subjudul']);
    $isi       = sanitize($conn, $_POST['isi']);
    $kategori  = sanitize($conn, $_POST['kategori']);
    $status    = sanitize($conn, $_POST['status']);
    $ket_gbr   = sanitize($conn, $_POST['keterangan_gambar']);

    $gambar = $row['gambar'];

    /* upload gambar baru (optional) */
    if (!empty($_FILES['gambar']['name'])) {

        $newName = time().'_'.$_FILES['gambar']['name'];
        $target  = '../../src/assets/uploads/'.$newName;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {

            // hapus lama
            if ($row['gambar']) {
                @unlink('../../src/assets/uploads/'.$row['gambar']);
            }

            $gambar = $newName;
        }
    }

    $stmt = $conn->prepare("
        UPDATE sejarah SET
            judul=?,
            slug=?,
            subjudul=?,
            isi=?,
            gambar=?,
            keterangan_gambar=?,
            kategori=?,
            status=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssssssssi",
        $judul,
        $slug,
        $subjudul,
        $isi,
        $gambar,
        $ket_gbr,
        $kategori,
        $status,
        $id
    );

    if ($stmt->execute()) {
        $_SESSION['flash'] = [
            'type'=>'success',
            'message'=>'Data sejarah berhasil diupdate!'
        ];
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal update data";
    }
}

include '../template/header.php';
include '../template/sidebar.php';
?>

<!-- HEADER (STYLE WISATA) -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <h3 class="fw-bold mb-1">Edit Sejarah</h3>
        <p class="text-muted mb-0">Perbarui konten sejarah</p>
    </div>

    <a href="index.php" class="btn-secondary-modern">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

</div>

<!-- ERROR -->
<?php if($error): ?>
<div class="alert-modern error mb-3">
    <i class="bi bi-exclamation-circle me-2"></i>
    <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<!-- CARD -->
<div class="card-modern">

    <div class="card-header-modern">
        <h5><i class="bi bi-pencil-square me-2 text-orange"></i>Edit Sejarah</h5>
    </div>

    <div class="card-body-modern">

        <form method="POST" enctype="multipart/form-data">

            <div class="row g-3">

                <!-- JUDUL -->
                <div class="col-md-8">
                    <label class="form-label-modern">Judul</label>
                    <input type="text"
                           name="judul"
                           class="form-control-modern"
                           value="<?= htmlspecialchars($row['judul']) ?>"
                           required>
                </div>

                <!-- SUBJUDUL -->
                <div class="col-md-4">
                    <label class="form-label-modern">Subjudul</label>
                    <input type="text"
                           name="subjudul"
                           class="form-control-modern"
                           value="<?= htmlspecialchars($row['subjudul']) ?>">
                </div>

                <!-- ISI -->
                <div class="col-12">
                    <label class="form-label-modern">Isi</label>
                    <textarea name="isi"
                              rows="6"
                              class="form-control-modern"><?= htmlspecialchars($row['isi']) ?></textarea>
                </div>

                <!-- GAMBAR -->
                <div class="col-12">
                    <label class="form-label-modern">Gambar</label>

                    <?php if($row['gambar']): ?>
                        <div class="mb-2">
                            <img src="../../src/assets/uploads/<?= $row['gambar'] ?>"
                                 style="height:110px;border-radius:12px;">
                        </div>
                    <?php endif; ?>

                    <input type="file" name="gambar" class="form-control-modern">
                </div>

                <!-- KETERANGAN GAMBAR -->
                <div class="col-md-6">
                    <label class="form-label-modern">Keterangan Gambar</label>
                    <input type="text"
                           name="keterangan_gambar"
                           class="form-control-modern"
                           value="<?= htmlspecialchars($row['keterangan_gambar']) ?>">
                </div>

                <!-- KATEGORI -->
                <div class="col-md-3">
                    <label class="form-label-modern">Kategori</label>
                    <select name="kategori" class="form-select-modern">
                        <?php foreach(['kolonial','modern','mitos'] as $k): ?>
                            <option value="<?= $k ?>" <?= $row['kategori']==$k?'selected':'' ?>>
                                <?= ucfirst($k) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- STATUS -->
                <div class="col-md-3">
                    <label class="form-label-modern">Status</label>
                    <select name="status" class="form-select-modern">
                        <option value="publish" <?= $row['status']=='publish'?'selected':'' ?>>Publish</option>
                        <option value="draft" <?= $row['status']=='draft'?'selected':'' ?>>Draft</option>
                    </select>
                </div>

            </div>

            <!-- BUTTON -->
            <div class="d-flex gap-2 mt-4 pt-3"
                 style="border-top:1px solid var(--border);">

                <button class="btn-primary-modern">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>

                <a href="index.php" class="btn-secondary-modern">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

<?php include '../template/footer.php'; ?>