<?php
session_start();
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$row = $conn->query("SELECT * FROM wisata_detail WHERE id = $id LIMIT 1")->fetch_assoc();
if (!$row) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Data tidak ditemukan'];
    redirect('index.php');
}

$page_title = 'Edit Wisata';
$breadcrumb = [['label' => 'Wisata', 'url' => 'index.php'], ['label' => 'Edit', 'url' => '']];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama              = sanitize($conn, $_POST['nama'] ?? '');
    $slug              = sanitize($conn, $_POST['slug'] ?? makeSlug($nama));
    $kategori          = sanitize($conn, $_POST['kategori'] ?? '');
    $lokasi            = sanitize($conn, $_POST['lokasi'] ?? '');
    $rating = floatval($_POST['rating'] ?? 0);
    $jumlah_pengunjung = intval($_POST['jumlah_pengunjung'] ?? 0);

    $deskripsi = sanitize($conn, $_POST['deskripsi'] ?? '');
    $sejarah = sanitize($conn, $_POST['sejarah'] ?? '');
    $daya_tarik = sanitize($conn, $_POST['daya_tarik'] ?? '');
    $fasilitas = sanitize($conn, $_POST['fasilitas'] ?? '');

    $harga_tiket = sanitize($conn, $_POST['harga_tiket'] ?? '');
    $jam_operasional = sanitize($conn, $_POST['jam_operasional'] ?? '');
    $maps_link = sanitize($conn, $_POST['maps_link'] ?? '');

    $status = in_array($_POST['status'] ?? '', ['publish', 'draft'])
        ? $_POST['status']
        : 'publish';

    if (empty($nama)) {
        $error = 'Nama wisata wajib diisi.';
    } else {
        $thumbnail = $row['gambar'];

        if (!empty($_FILES['gambar']['name'])) {
            $upload = uploadGambar('gambar', 'wisata');
            if (!$upload['success']) {
                $error = $upload['error'];
            } else {
                deleteGambar($row['gambar']);
                $thumbnail = $upload['filename'];
            }
        }

        // Hapus gambar?
        if (isset($_POST['hapus_gambar']) && $_POST['hapus_gambar']) {
            deleteGambar($row['gambar']);
            $thumbnail = '';
        }

        if (!$error) {
            $stmt = $conn->prepare("
UPDATE wisata_detail SET
    nama=?,
    slug=?,
    kategori=?,
    lokasi=?,
    gambar=?,
    rating=?,
    jumlah_pengunjung=?,
    deskripsi=?,
    sejarah=?,
    daya_tarik=?,
    fasilitas=?,
    harga_tiket=?,
    jam_operasional=?,
    maps_link=?,
    status=?,
    updated_at=NOW()
WHERE id=?
");

            $stmt->bind_param(
                "sssssdissssssssi",
                $nama,
                $slug,
                $kategori,
                $lokasi,
                $thumbnail,
                $rating,
                $jumlah_pengunjung,
                $deskripsi,
                $sejarah,
                $daya_tarik,
                $fasilitas,
                $harga_tiket,
                $jam_operasional,
                $maps_link,
                $status,
                $id
            );
            if ($stmt->execute()) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Wisata berhasil diperbarui!'];
                redirect('index.php');
            } else {
                $error = 'Gagal menyimpan data.';
            }
        }
    }
}

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <?php if ($error): ?>
            <div class="alert-modern error mb-4"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-pencil-square me-2 text-orange"></i>Edit Wisata</h5>
                <a href="index.php" class="btn-secondary-modern" style="padding:7px 14px;font-size:13px;">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body-modern">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label-modern">Nama Wisata <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control-modern" required value="<?= htmlspecialchars($row['nama']) ?>" oninput="autoSlug(this.value)">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-modern">Kategori</label>
                            <select name="kategori" class="form-select-modern">
                                <option value="">— Pilih Kategori —</option>
                                <?php foreach (['Alam','Pantai','Air Terjun','Gunung','Kota','Religi','Edukasi','Keluarga','sejarah'] as $k): ?>
                                    <option value="<?= $k ?>" <?= $row['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label-modern">Slug</label>
                            <input type="text" name="slug" id="slugInput" class="form-control-modern" value="<?= htmlspecialchars($row['slug']) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label-modern">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control-modern" value="<?= htmlspecialchars($row['lokasi'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-modern">Rating</label>
                            <input
                                type="number"
                                step="0.1"
                                min="0"
                                max="5"
                                name="rating"
                                class="form-control-modern"
                                value="<?= $row['rating'] ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-modern">Jumlah Pengunjung / Tahun</label>
                            <input
                                type="number"
                                name="jumlah_pengunjung"
                                class="form-control-modern"
                                value="<?= $row['jumlah_pengunjung'] ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label-modern">Deskripsi</label>
                            <textarea
                                name="deskripsi"
                                class="form-control-modern"
                                rows="5"><?= htmlspecialchars($row['deskripsi']) ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label-modern">Sejarah</label>
                            <textarea
                                name="sejarah"
                                class="form-control-modern"
                                rows="5"><?= htmlspecialchars($row['sejarah']) ?></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label-modern">Daya Tarik</label>
                            <textarea
                                name="daya_tarik"
                                class="form-control-modern"
                                rows="5"><?= htmlspecialchars($row['daya_tarik']) ?></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label-modern">Fasilitas</label>
                            <textarea
                                name="fasilitas"
                                class="form-control-modern"
                                rows="4"><?= htmlspecialchars($row['fasilitas']) ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-modern">Harga Tiket</label>
                            <input
                                type="text"
                                name="harga_tiket"
                                class="form-control-modern"
                                value="<?= htmlspecialchars($row['harga_tiket']) ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-modern">Jam Operasional</label>
                            <input
                                type="text"
                                name="jam_operasional"
                                class="form-control-modern"
                                value="<?= htmlspecialchars($row['jam_operasional']) ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label-modern">Google Maps</label>
                            <input
                                type="text"
                                name="maps_link"
                                class="form-control-modern"
                                value="<?= htmlspecialchars($row['maps_link']) ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label-modern">Thumbnail</label>
                            <?php if ($row['gambar']): ?>
                                <div class="mb-2 d-flex align-items-center gap-3">
                                    <img src="<?= getGambarUrl($row['gambar']) ?>" style="height:80px;border-radius:10px;object-fit:cover;border:1px solid var(--border);">
                                    <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:var(--muted);cursor:pointer;">
                                        <input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar
                                    </label>
                                </div>
                            <?php endif; ?>
                            <div class="upload-zone" onclick="document.getElementById('gambarInput').click()">
                                <input type="file" name="gambar" id="gambarInput" accept="image/*" style="display:none;" onchange="previewImage(this)">
                                <div id="uploadPlaceholder">
                                    <i class="bi bi-cloud-upload" style="font-size:28px;color:var(--muted);margin-bottom:8px;display:block;"></i>
                                    <p style="margin:0;font-size:13px;color:var(--muted);">Klik untuk ganti gambar</p>
                                </div>
                                <img id="previewImg" class="upload-preview" src="" alt="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-modern">Status</label>
                            <select name="status" class="form-select-modern">
                                <option value="publish">Publish</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4 pt-3" style="border-top:1px solid var(--border);">
                        <button type="submit" class="btn-primary-modern"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
                        <a href="index.php" class="btn-secondary-modern">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function autoSlug(val) {
        const slug = val.toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/[\s]+/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, '');
        document.getElementById('slugInput').value = slug;
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.getElementById('previewImg');
                img.src = e.target.result;
                img.style.display = 'block';
                document.getElementById('uploadPlaceholder').style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?php include '../../template/footer.php'; ?>