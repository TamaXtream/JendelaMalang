<?php
session_start();
require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';
requireLogin();

$page_title = 'Galeri Wisata';
$breadcrumb = [['label' => 'Galeri Wisata', 'url' => '']];

$search = sanitize($conn, $_GET['search'] ?? '');

/* =====================
   INSERT / UPDATE
===================== */
$uploadDir = "../../uploads/gallery/";
if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $caption = $_POST['caption'];
    $urutan  = $_POST['urutan'] ?? 1;

    $gambarName = null;

    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambarName = time() . "_" . rand(1000,9999) . "." . $ext;

        move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadDir . $gambarName);
    }

    // CREATE
    if ($_POST['action'] === 'create') {
        $stmt = $conn->prepare("
            INSERT INTO wisata_galeri (gambar, caption, urutan)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("ssi", $gambarName, $caption, $urutan);
        $stmt->execute();
    }

    // UPDATE
    if ($_POST['action'] === 'update') {
        $id = $_POST['id'];

        if ($gambarName) {
            $old = $conn->query("SELECT gambar FROM wisata_galeri WHERE id=$id")->fetch_assoc();
            if ($old && $old['gambar']) {
                unlink($uploadDir . $old['gambar']);
            }

            $stmt = $conn->prepare("
                UPDATE wisata_galeri
                SET gambar=?, caption=?, urutan=?
                WHERE id=?
            ");
            $stmt->bind_param("ssii", $gambarName, $caption, $urutan, $id);
        } else {
            $stmt = $conn->prepare("
                UPDATE wisata_galeri
                SET caption=?, urutan=?
                WHERE id=?
            ");
            $stmt->bind_param("sii", $caption, $urutan, $id);
        }

        $stmt->execute();
    }
}

/* =====================
   DELETE
===================== */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $img = $conn->query("SELECT gambar FROM wisata_galeri WHERE id=$id")->fetch_assoc();
    if ($img && $img['gambar']) {
        unlink($uploadDir . $img['gambar']);
    }

    $conn->query("DELETE FROM wisata_galeri WHERE id=$id");
    header("Location: index.php");
    exit;
}

/* =====================
   EDIT
===================== */
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = $conn->query("SELECT * FROM wisata_galeri WHERE id=$id")->fetch_assoc();
}

/* =====================
   DATA
===================== */
$where = "1";
if ($search) {
    $where .= " AND caption LIKE '%$search%'";
}

$data = $conn->query("
    SELECT *
    FROM wisata_galeri
    WHERE $where
    ORDER BY urutan ASC
");

$total = $data->num_rows;

include '../template/header.php';
include '../template/sidebar.php';
?>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <h3 class="mb-1 fw-bold">Galeri Wisata</h3>
        <p class="text-muted mb-0">Kelola gambar dokumentasi wisata</p>
    </div>

</div>

<!-- FORM -->
<div class="card-modern mb-4">
    <div class="p-3">

        <h5 class="mb-3">
            <?= $editData ? "Edit Galeri" : "Tambah Galeri" ?>
        </h5>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="action" value="<?= $editData ? 'update' : 'create' ?>">
            <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

            <div class="row g-3">

                <div class="col-md-5">
                    <input type="text"
                           name="caption"
                           class="form-control-modern"
                           placeholder="Caption"
                           value="<?= $editData['caption'] ?? '' ?>">
                </div>

                <div class="col-md-2">
                    <input type="number"
                           name="urutan"
                           class="form-control-modern"
                           value="<?= $editData['urutan'] ?? 1 ?>">
                </div>

                <div class="col-md-3">
                    <input type="file"
                           name="gambar"
                           class="form-control-modern">
                </div>

                <div class="col-md-2">
                    <button class="btn-primary-modern w-100">
                        <?= $editData ? "Update" : "Simpan" ?>
                    </button>
                </div>

            </div>

        </form>
    </div>
</div>

<!-- TABLE -->
<div class="card-modern">

    <div class="card-header-modern">
        <h5><i class="bi bi-images me-2 text-orange"></i>Data Gallery</h5>
        <span style="font-size:13px;color:var(--muted);">
            <?= number_format($total) ?> data
        </span>
    </div>

    <?php if ($total > 0): ?>

    <div class="table-responsive">
        <table class="table-modern">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Caption</th>
                    <th>Urutan</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php $no = 1; while($row = $data->fetch_assoc()): ?>

                <tr>
                    <td><?= $no++ ?></td>

                    <td>
                        <img src="../../uploads/gallery/<?= $row['gambar'] ?>"
                             style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
                    </td>

                    <td style="font-weight:600;">
                        <?= htmlspecialchars($row['caption']) ?>
                    </td>

                    <td>
                        <?= $row['urutan'] ?>
                    </td>

                    <td>
                        <div class="d-flex justify-content-center gap-1">

                            <a href="?edit=<?= $row['id'] ?>"
                               class="btn-action edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="?delete=<?= $row['id'] ?>"
                               class="btn-action delete btn-delete-confirm"
                               data-name="<?= htmlspecialchars($row['caption']) ?>">
                                <i class="bi bi-trash"></i>
                            </a>

                        </div>
                    </td>
                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>
    </div>

    <?php else: ?>

        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-images"></i>
            </div>
            <p>Belum ada data gallery</p>
        </div>

    <?php endif; ?>

</div>

<?php include '../template/footer.php'; ?>