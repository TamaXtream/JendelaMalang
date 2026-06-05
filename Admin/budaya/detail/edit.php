<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$page_title = 'Edit Budaya';

$id = intval($_GET['id'] ?? 0);

$data = $conn->query("
    SELECT *
    FROM budaya_detail
    WHERE id = $id
")->fetch_assoc();

if(!$data){
    header("Location:index.php");
    exit;
}

$error = '';

$kategori = $conn->query("
    SELECT *
    FROM budaya_artikel
    ORDER BY nama ASC
");

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $kategori_id = intval($_POST['kategori_id']);
    $nama        = sanitize($conn,$_POST['nama']);
    $deskripsi   = sanitize($conn,$_POST['deskripsi']);
    $lokasi      = sanitize($conn,$_POST['lokasi']);
    $slug        = sanitize($conn,$_POST['slug']);
    $isi         = sanitize($conn,$_POST['isi']);

    $status =
        ($_POST['status'] ?? 'publish') === 'draft'
        ? 'draft'
        : 'publish';

    // DATA LAMA
    $gambar   = $data['gambar'];
    $gallery1 = $data['gallery1'];
    $gallery2 = $data['gallery2'];
    $gallery3 = $data['gallery3'];

    if(!$nama){
        $error = "Nama budaya wajib diisi";
    }

    /* =========================
        GAMBAR UTAMA
    ========================= */
    if(!$error && !empty($_FILES['gambar']['name'])){

        $upload = uploadGambar('gambar','budaya');

        if(!$upload['success']){
            $error = $upload['error'];
        } else {

            if($gambar && file_exists("../../../src/assets/uploads/".$gambar)){
                unlink("../../../src/assets/uploads/".$gambar);
            }

            $gambar = $upload['filename'];
        }
    }

    /* =========================
        GALLERY 1
    ========================= */
    if(!$error && !empty($_FILES['gallery1']['name'])){

        $upload = uploadGambar('gallery1','budaya');

        if(!$upload['success']){
            $error = $upload['error'];
        } else {

            if($gallery1 && file_exists("../../../src/assets/uploads/".$gallery1)){
                unlink("../../../src/assets/uploads/".$gallery1);
            }

            $gallery1 = $upload['filename'];
        }
    }

    /* =========================
        GALLERY 2
    ========================= */
    if(!$error && !empty($_FILES['gallery2']['name'])){

        $upload = uploadGambar('gallery2','budaya');

        if(!$upload['success']){
            $error = $upload['error'];
        } else {

            if($gallery2 && file_exists("../../../src/assets/uploads/".$gallery2)){
                unlink("../../../src/assets/uploads/".$gallery2);
            }

            $gallery2 = $upload['filename'];
        }
    }

    /* =========================
        GALLERY 3
    ========================= */
    if(!$error && !empty($_FILES['gallery3']['name'])){

        $upload = uploadGambar('gallery3','budaya');

        if(!$upload['success']){
            $error = $upload['error'];
        } else {

            if($gallery3 && file_exists("../../../src/assets/uploads/".$gallery3)){
                unlink("../../../src/assets/uploads/".$gallery3);
            }

            $gallery3 = $upload['filename'];
        }
    }

    if(!$error){

        $stmt = $conn->prepare("
            UPDATE budaya_detail
            SET
                kategori_id=?,
                nama=?,
                deskripsi=?,
                gambar=?,
                lokasi=?,
                slug=?,
                isi=?,
                status=?,
                gallery1=?,
                gallery2=?,
                gallery3=?
            WHERE id=?
        ");

        $stmt->bind_param(
            "issssssssssi",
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
            $gallery3,
            $id
        );

        if($stmt->execute()){

            $_SESSION['flash'] = [
                'type'=>'success',
                'message'=>'Data budaya berhasil diperbarui'
            ];

            header("Location:index.php?kategori_id=".$kategori_id);
            exit;
        }

        $error = "Gagal menyimpan perubahan";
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
            <i class="bi bi-pencil-square me-2 text-orange"></i>
            Edit Budaya
        </h5>

        <a href="index.php?kategori_id=<?= $data['kategori_id'] ?>"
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

                    <select name="kategori_id" class="form-select-modern">

                        <?php while($kat = $kategori->fetch_assoc()): ?>
                        <option value="<?= $kat['id'] ?>"
                            <?= $kat['id'] == $data['kategori_id'] ? 'selected' : '' ?>>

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

                    <select name="status" class="form-select-modern">

                        <option value="publish"
                            <?= $data['status']=='publish'?'selected':'' ?>>
                            Publish
                        </option>

                        <option value="draft"
                            <?= $data['status']=='draft'?'selected':'' ?>>
                            Draft
                        </option>

                    </select>

                </div>

                <!-- NAMA -->
                <div class="col-12">

                    <label class="form-label-modern">Nama</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        class="form-control-modern"
                        value="<?= htmlspecialchars($data['nama']) ?>">

                </div>

                <!-- SLUG -->
                <div class="col-12">

                    <label class="form-label-modern">Slug</label>

                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        class="form-control-modern"
                        value="<?= htmlspecialchars($data['slug']) ?>">

                </div>

                <!-- LOKASI -->
                <div class="col-md-6">

                    <label class="form-label-modern">Lokasi</label>

                    <input
                        type="text"
                        name="lokasi"
                        class="form-control-modern"
                        value="<?= htmlspecialchars($data['lokasi']) ?>">

                </div>

                <!-- GAMBAR -->
                <div class="col-md-6">

                    <label class="form-label-modern">Gambar</label>

                    <input type="file" name="gambar" class="form-control-modern">

                    <?php if($data['gambar']): ?>
                        <img src="../../../src/assets/uploads/<?= $data['gambar'] ?>"
                             style="width:120px;height:80px;object-fit:cover;margin-top:10px;border-radius:10px;">
                    <?php endif; ?>

                </div>

                <!-- GALLERY -->
                <div class="col-md-4">
                    <label class="form-label-modern">Gallery 1</label>
                    <input type="file" name="gallery1" class="form-control-modern">

                    <?php if($data['gallery1']): ?>
                    <img src="../../../src/assets/uploads/<?= $data['gallery1'] ?>"
                         style="width:100px;height:70px;object-fit:cover;margin-top:10px;border-radius:10px;">
                    <?php endif; ?>
                </div>

                <div class="col-md-4">
                    <label class="form-label-modern">Gallery 2</label>
                    <input type="file" name="gallery2" class="form-control-modern">

                    <?php if($data['gallery2']): ?>
                    <img src="../../../src/assets/uploads/<?= $data['gallery2'] ?>"
                         style="width:100px;height:70px;object-fit:cover;margin-top:10px;border-radius:10px;">
                    <?php endif; ?>
                </div>

                <div class="col-md-4">
                    <label class="form-label-modern">Gallery 3</label>
                    <input type="file" name="gallery3" class="form-control-modern">

                    <?php if($data['gallery3']): ?>
                    <img src="../../../src/assets/uploads/<?= $data['gallery3'] ?>"
                         style="width:100px;height:70px;object-fit:cover;margin-top:10px;border-radius:10px;">
                    <?php endif; ?>
                </div>

                <!-- DESKRIPSI -->
                <div class="col-12">
                    <label class="form-label-modern">Deskripsi</label>

                    <textarea name="deskripsi" rows="4"
                        class="form-control-modern"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
                </div>

                <!-- ISI -->
                <div class="col-12">
                    <label class="form-label-modern">Isi Lengkap</label>

                    <textarea name="isi" rows="10"
                        class="form-control-modern"><?= htmlspecialchars($data['isi']) ?></textarea>
                </div>

            </div>

            <div class="d-flex gap-2 mt-4 pt-3"
                 style="border-top:1px solid var(--border);">

                <button type="submit" class="btn-primary-modern">
                    <i class="bi bi-save"></i> Update
                </button>

                <a href="index.php?kategori_id=<?= $data['kategori_id'] ?>"
                   class="btn-secondary-modern">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

</div>
</div>

<!-- SLUG AUTO -->
<script>
document.getElementById('nama').addEventListener('input', function(){

    let slug = this.value
        .toLowerCase()
        .trim()
        .replace(/\s+/g,'-')
        .replace(/[^\w\-]+/g,'')
        .replace(/\-\-+/g,'-');

    document.getElementById('slug').value = slug;

});
</script>

<?php include '../../template/footer.php'; ?>