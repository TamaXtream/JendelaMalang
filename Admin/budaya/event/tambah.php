<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';

requireLogin();

$page_title = 'Tambah Event';

/* =====================
   INIT
===================== */
$error = '';
$success = '';

/* =====================
   SUBMIT FORM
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

    /* =====================
       UPLOAD GAMBAR
    ===================== */
    $gambar = null;

    if (!empty($_FILES['gambar']['name'])) {

        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','webp'];

        if (!in_array(strtolower($ext), $allowed)) {
            $error = "Format gambar tidak valid";
        } else {

            $newName = time() . '_' . rand(1000,9999) . '.' . $ext;
            $target = '../../../src/assets/uploads/' . $newName;

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
                $gambar = $newName;
            } else {
                $error = "Gagal upload gambar";
            }
        }
    }

    /* =====================
       INSERT
    ===================== */
    if (!$error) {

        $stmt = $conn->prepare("
            INSERT INTO budaya_event
            (nama_event, kategori, deskripsi, gambar, tanggal_event, jam, lokasi, harga, link, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssssssss",
            $nama_event,
            $kategori,
            $deskripsi,
            $gambar,
            $tanggal_event,
            $jam,
            $lokasi,
            $harga,
            $link,
            $status
        );

        if ($stmt->execute()) {

            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Event berhasil ditambahkan'
            ];

            header("Location: index.php");
            exit;

        } else {
            $error = "Gagal menyimpan data";
        }
    }
}

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<!-- HEADER -->
<div class="mb-4">
    <h3 class="fw-bold">Tambah Event</h3>
    <p class="text-muted">Tambahkan event budaya baru</p>
</div>

<!-- FORM -->
<div class="card-modern p-4">

<?php if($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="row g-3">

    <div class="col-md-6">
        <label>Nama Event</label>
        <input type="text" name="nama_event" class="form-control-modern" required>
    </div>

    <div class="col-md-6">
        <label>Kategori</label>
        <select name="kategori" class="form-select-modern" required>
            <option value="">Pilih Kategori</option>
            <option value="festival">Festival</option>
            <option value="pameran">Pameran</option>
            <option value="pertunjukan">Pertunjukan</option>
        </select>
    </div>

    <div class="col-md-12">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control-modern" rows="4"></textarea>
    </div>

    <div class="col-md-4">
        <label>Tanggal Event</label>
        <input type="date" name="tanggal_event" class="form-control-modern">
    </div>

    <div class="col-md-4">
        <label>Jam</label>
        <input type="text" name="jam" class="form-control-modern" placeholder="19:00 WIB">
    </div>

    <div class="col-md-4">
        <label>Harga</label>
        <input type="text" name="harga" class="form-control-modern">
    </div>

    <div class="col-md-6">
        <label>Lokasi</label>
        <input type="text" name="lokasi" class="form-control-modern">
    </div>

    <div class="col-md-6">
        <label>Link</label>
        <input type="text" name="link" class="form-control-modern">
    </div>

    <div class="col-md-6">
        <label>Gambar</label>
        <input type="file" name="gambar" class="form-control-modern">
    </div>

    <div class="col-md-6">
        <label>Status</label>
        <select name="status" class="form-select-modern">
            <option value="publish">Publish</option>
            <option value="draft">Draft</option>
        </select>
    </div>

    <div class="col-12 d-flex justify-content-between">

        <a href="index.php" class="btn btn-secondary">
            Kembali
        </a>

        <button class="btn btn-primary-modern">
            Simpan Event
        </button>

    </div>

</form>

</div>

<?php include '../../template/footer.php'; ?>