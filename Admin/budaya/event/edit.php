<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';

requireLogin();

$page_title = 'Edit Event';

/* =====================
   GET DATA
===================== */
$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM budaya_event WHERE id = ?");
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

/* =====================
   INIT
===================== */
$error = '';

/* =====================
   UPDATE DATA
===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_event = sanitize($conn, $_POST['nama_event'] ?? '');
    $kategori = sanitize($conn, $_POST['kategori'] ?? '');
    $deskripsi = sanitize($conn, $_POST['deskripsi'] ?? '');
    $tanggal_event = sanitize($conn, $_POST['tanggal_event'] ?? '');
    $jam = sanitize($conn, $_POST['jam'] ?? '');
    $lokasi = sanitize($conn, $_POST['lokasi'] ?? '');
    $harga = sanitize($conn, $_POST['harga'] ?? '');
    $link = sanitize($conn, $_POST['link'] ?? '');
    $status = sanitize($conn, $_POST['status'] ?? 'publish');

    $gambar = $data['gambar'];

    /* =====================
       UPLOAD GAMBAR BARU
    ===================== */
    if (!empty($_FILES['gambar']['name'])) {

        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','webp'];

        if (!in_array(strtolower($ext), $allowed)) {
            $error = "Format gambar tidak valid";
        } else {

            $newName = time() . '_' . rand(1000,9999) . '.' . $ext;
            $target = __DIR__ . '/../../../src/assets/uploads/' . $newName;

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {

                /* HAPUS GAMBAR LAMA */
                if (!empty($data['gambar'])) {
                    $old = '../../../src/assets/uploads/' . $data['gambar'];
                    if (file_exists($old)) unlink($old);
                }

                $gambar = $newName;
            } else {
                $error = "Gagal upload gambar";
            }
        }
    }

    /* =====================
       UPDATE DB
    ===================== */
    if (!$error) {

        $stmt = $conn->prepare("
            UPDATE budaya_event
            SET nama_event=?,
                kategori=?,
                deskripsi=?,
                gambar=?,
                tanggal_event=?,
                jam=?,
                lokasi=?,
                harga=?,
                link=?,
                status=?
            WHERE id=?
        ");

        $stmt->bind_param(
            "ssssssssssi",
            $nama_event,
            $kategori,
            $deskripsi,
            $gambar,
            $tanggal_event,
            $jam,
            $lokasi,
            $harga,
            $link,
            $status,
            $id
        );

        if ($stmt->execute()) {

            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Event berhasil diupdate'
            ];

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

<!-- HEADER -->
<div class="mb-4">
    <h3 class="fw-bold">Edit Event</h3>
    <p class="text-muted">Perbarui data event budaya</p>
</div>

<!-- FORM -->
<div class="card-modern p-4">

<?php if($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="row g-3">

    <div class="col-md-6">
        <label>Nama Event</label>
        <input type="text"
               name="nama_event"
               class="form-control-modern"
               value="<?= htmlspecialchars($data['nama_event']) ?>"
               required>
    </div>

    <div class="col-md-6">
        <label>Kategori</label>
        <select name="kategori" class="form-select-modern">

            <option value="festival" <?= $data['kategori']=='festival'?'selected':'' ?>>Festival</option>
            <option value="pameran" <?= $data['kategori']=='pameran'?'selected':'' ?>>Pameran</option>
            <option value="pertunjukan" <?= $data['kategori']=='pertunjukan'?'selected':'' ?>>Pertunjukan</option>

        </select>
    </div>

    <div class="col-md-12">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control-modern" rows="4"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
    </div>

    <div class="col-md-4">
        <label>Tanggal Event</label>
        <input type="date"
               name="tanggal_event"
               class="form-control-modern"
               value="<?= $data['tanggal_event'] ?>">
    </div>

    <div class="col-md-4">
        <label>Jam</label>
        <input type="text"
               name="jam"
               class="form-control-modern"
               value="<?= htmlspecialchars($data['jam']) ?>">
    </div>

    <div class="col-md-4">
        <label>Harga</label>
        <input type="text"
               name="harga"
               class="form-control-modern"
               value="<?= htmlspecialchars($data['harga']) ?>">
    </div>

    <div class="col-md-6">
        <label>Lokasi</label>
        <input type="text"
               name="lokasi"
               class="form-control-modern"
               value="<?= htmlspecialchars($data['lokasi']) ?>">
    </div>

    <div class="col-md-6">
        <label>Link</label>
        <input type="text"
               name="link"
               class="form-control-modern"
               value="<?= htmlspecialchars($data['link']) ?>">
    </div>

    <div class="col-md-6">
        <label>Gambar</label>
        <input type="file" name="gambar" class="form-control-modern">

        <?php if($data['gambar']): ?>
            <img src="../../../src/assets/uploads/<?= $data['gambar'] ?>"
                 style="width:100px;margin-top:10px;border-radius:10px;">
        <?php endif; ?>
    </div>

    <div class="col-md-6">
        <label>Status</label>
        <select name="status" class="form-select-modern">

            <option value="publish" <?= $data['status']=='publish'?'selected':'' ?>>
                Publish
            </option>

            <option value="draft" <?= $data['status']=='draft'?'selected':'' ?>>
                Draft
            </option>

        </select>
    </div>

    <div class="col-12 d-flex justify-content-between">

        <a href="index.php" class="btn btn-secondary">
            Kembali
        </a>

        <button class="btn btn-primary-modern">
            Update Event
        </button>

    </div>

</form>

</div>

<?php include '../../template/footer.php'; ?>