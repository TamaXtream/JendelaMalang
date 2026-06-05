<?php
session_start();
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$page_title = 'Tambah Wisata';
$breadcrumb = [['label' => 'Wisata', 'url' => 'index.php'], ['label' => 'Tambah', 'url' => '']];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = sanitize($conn, $_POST['nama'] ?? '');
    $slug = sanitize($conn, $_POST['slug'] ?? makeSlug($nama));
    $kategori = sanitize($conn, $_POST['kategori'] ?? '');
    $lokasi = sanitize($conn, $_POST['lokasi'] ?? '');

    $rating = floatval($_POST['rating'] ?? 0);
    $jumlah_pengunjung = intval($_POST['jumlah_pengunjung'] ?? 0);

    $deskripsi = sanitize($conn, $_POST['deskripsi'] ?? '');
    $sejarah = sanitize($conn, $_POST['sejarah'] ?? '');
    $daya_tarik = sanitize($conn, $_POST['daya_tarik'] ?? '');
    $fasilitas = sanitize($conn, $_POST['fasilitas'] ?? '');

    $harga_tiket = sanitize($conn, $_POST['harga_tiket'] ?? '');
    $jam_operasional = sanitize($conn, $_POST['jam_operasional'] ?? '');
    $maps_link = sanitize($conn, $_POST['maps_link'] ?? '');

    $status = in_array($_POST['status'] ?? '', ['publish','draft']) ? $_POST['status'] : 'publish';

    if (empty($nama)) {
        $error = 'Nama wisata wajib diisi.';
    } else {

        $slug_check = $conn->query("SELECT id FROM wisata_detail WHERE slug='$slug' LIMIT 1");
        if ($slug_check && $slug_check->num_rows > 0) {
            $slug .= '-' . time();
        }

        $gambar = '';

        if (!empty($_FILES['gambar']['name'])) {
            $upload = uploadGambar('gambar', 'wisata');

            if (!$upload['success']) {
                $error = $upload['error'];
            } else {
                $gambar = $upload['filename'];
            }
        }

        if (!$error) {

            $stmt = $conn->prepare("
                INSERT INTO wisata_detail (
                    nama, slug, kategori, lokasi, gambar,
                    rating, jumlah_pengunjung,
                    deskripsi, sejarah, daya_tarik, fasilitas,
                    harga_tiket, jam_operasional, maps_link,
                    status
                ) VALUES (
                    ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?
                )
            ");

            $stmt->bind_param(
                "sssssdissssssss",
                $nama,
                $slug,
                $kategori,
                $lokasi,
                $gambar,
                $rating,
                $jumlah_pengunjung,
                $deskripsi,
                $sejarah,
                $daya_tarik,
                $fasilitas,
                $harga_tiket,
                $jam_operasional,
                $maps_link,
                $status
            );

            if ($stmt->execute()) {
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Wisata berhasil ditambahkan!'
                ];
                redirect('index.php');
            } else {
                $error = $stmt->error;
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
        <h5><i class="bi bi-plus-circle me-2 text-orange"></i>Tambah Wisata Baru</h5>
        <a href="index.php" class="btn-secondary-modern" style="padding:7px 14px;font-size:13px;">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body-modern">
        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label-modern">Nama Wisata <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control-modern" placeholder="Nama wisata..." value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required id="namaInput" oninput="autoSlug(this.value)">
                </div>

                <div class="col-md-4">
                    <label class="form-label-modern">Kategori</label>
                    <select name="kategori" class="form-select-modern">
                        <option value="">— Pilih Kategori —</option>
                        <?php foreach (['Alam','Pantai','Air Terjun','Gunung','Kota','Religi','Edukasi','Keluarga','sejarah'] as $k): ?>
                            <option value="<?= $k ?>" <?= ($_POST['kategori'] ?? '') === $k ? 'selected' : '' ?>><?= $k ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label-modern">Slug</label>
                    <input type="text" name="slug" id="slugInput" class="form-control-modern" placeholder="otomatis-dari-nama" value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>">
                    <p class="form-hint">URL-friendly. Otomatis diisi dari nama, bisa diubah manual.</p>
                </div>

                <div class="col-12">
                    <label class="form-label-modern">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control-modern" placeholder="Contoh: Kecamatan Batu, Kota Malang" value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>">
                </div>

                <div class="col-md-6">
    <label class="form-label-modern">Rating</label>
    <input type="number"
           step="0.1"
           min="0"
           max="5"
           name="rating"
           class="form-control-modern"
           placeholder="Contoh: 4.8">
</div>

<div class="col-md-6">
    <label class="form-label-modern">Jumlah Pengunjung / Tahun</label>
    <input type="number"
           name="jumlah_pengunjung"
           class="form-control-modern"
           placeholder="Contoh: 250000">
</div>

                <div class="col-12">
    <label class="form-label-modern">Deskripsi</label>
    <textarea
        name="deskripsi"
        rows="5"
        class="form-control-modern"
        placeholder="Deskripsi lengkap wisata..."
    ></textarea>
</div>

<div class="col-12">
    <label class="form-label-modern">Sejarah</label>
    <textarea
        name="sejarah"
        rows="5"
        class="form-control-modern"
        placeholder="Sejarah wisata..."
    ></textarea>
</div>

<div class="col-12">
    <label class="form-label-modern">Daya Tarik</label>
    <textarea
        name="daya_tarik"
        rows="5"
        class="form-control-modern"
        placeholder="Apa yang membuat wisata ini menarik?"
    ></textarea>
</div>

<div class="col-12">
    <label class="form-label-modern">Fasilitas</label>
    <textarea
        name="fasilitas"
        rows="4"
        class="form-control-modern"
        placeholder="Toilet, Mushola, Parkir, Food Court, dll"
    ></textarea>
</div>

<div class="col-md-4">
    <label class="form-label-modern">Harga Tiket</label>
    <input type="text"
           name="harga_tiket"
           class="form-control-modern"
           placeholder="Rp 15.000">
</div>

<div class="col-md-4">
    <label class="form-label-modern">Jam Operasional</label>
    <input type="text"
           name="jam_operasional"
           class="form-control-modern"
           placeholder="08:00 - 17:00">
</div>

<div class="col-md-4">
    <label class="form-label-modern">Google Maps Link</label>
    <input type="text"
           name="maps_link"
           class="form-control-modern"
           placeholder="https://maps.google.com/...">
</div>

                <div class="col-md-8">
                    <label class="form-label-modern">Thumbnail</label>
                    <div class="upload-zone" onclick="document.getElementById('gambarInput').click()">
                        <input type="file" name="gambar" id="gambarInput" accept="image/*" data-preview="previewImg" style="display:none;" onchange="previewImage(this)">
                        <div id="uploadPlaceholder">
                            <i class="bi bi-cloud-upload" style="font-size:28px;color:var(--muted);margin-bottom:8px;display:block;"></i>
                            <p style="margin:0;font-size:13px;color:var(--muted);">Klik untuk upload gambar</p>
                            <p style="margin:4px 0 0;font-size:12px;color:var(--subtle);">JPG, PNG, WebP — Maks 2MB</p>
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
                <button type="submit" class="btn-primary-modern"><i class="bi bi-check-lg"></i> Simpan Wisata</button>
                <a href="index.php" class="btn-secondary-modern">Batal</a>
            </div>
        </form>
    </div>
</div>

</div></div>

<script>
function autoSlug(val) {
    const slug = val.toLowerCase().replace(/[^a-z0-9\s-]/g,'').replace(/[\s]+/g,'-').replace(/-+/g,'-').replace(/^-|-$/g,'');
    document.getElementById('slugInput').value = slug;
}
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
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