<?php
session_start();
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);

$row = $conn->query("SELECT * FROM wisata_detail WHERE id = $id LIMIT 1")->fetch_assoc();

if (!$row) {
    $_SESSION['flash'] = ['type'=>'error','message'=>'Data tidak ditemukan'];
    redirect('index.php');
}

$galeri = $conn->query("
    SELECT *
    FROM wisata_galeri
    WHERE wisata_id = $id
    ORDER BY urutan ASC
");

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<div class="row g-3">

    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-body-modern">

                <img src="<?= getGambarUrl($row['gambar']) ?>"
                     style="width:100%;height:260px;object-fit:cover;border-radius:14px;margin-bottom:15px;">

                <h3><?= htmlspecialchars($row['nama']) ?></h3>

                <span class="badge-status badge-<?= $row['status'] ?>">
                    <?= ucfirst($row['status']) ?>
                </span>

                <hr>

                <p><b>Kategori:</b> <?= htmlspecialchars($row['kategori']) ?></p>
                <p><b>Lokasi:</b> <?= htmlspecialchars($row['lokasi']) ?></p>
                <p><b>Slug:</b> <?= htmlspecialchars($row['slug']) ?></p>

                <div class="row text-center mt-3">
                    <div class="col-6">
                        <h4><?= number_format($row['rating'],1) ?></h4>
                        <small>Rating</small>
                    </div>
                    <div class="col-6">
                        <h4><?= number_format($row['jumlah_pengunjung']) ?></h4>
                        <small>Pengunjung</small>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-8">

        <div class="card-modern mb-3">
            <div class="card-header-modern">
                <h5>Deskripsi</h5>
            </div>
            <div class="card-body-modern">
                <?= nl2br(htmlspecialchars($row['deskripsi'])) ?>
            </div>
        </div>

        <?php if(!empty($row['sejarah'])): ?>
        <div class="card-modern mb-3">
            <div class="card-header-modern">
                <h5>Sejarah</h5>
            </div>
            <div class="card-body-modern">
                <?= nl2br(htmlspecialchars($row['sejarah'])) ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!empty($row['daya_tarik'])): ?>
        <div class="card-modern mb-3">
            <div class="card-header-modern">
                <h5>Daya Tarik</h5>
            </div>
            <div class="card-body-modern">
                <?= nl2br(htmlspecialchars($row['daya_tarik'])) ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!empty($row['fasilitas'])): ?>
        <div class="card-modern mb-3">
            <div class="card-header-modern">
                <h5>Fasilitas</h5>
            </div>
            <div class="card-body-modern">
                <?= nl2br(htmlspecialchars($row['fasilitas'])) ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="card-modern mb-3">
            <div class="card-header-modern">
                <h5>Informasi Wisata</h5>
            </div>
            <div class="card-body-modern">
                <p><b>Harga Tiket:</b> <?= htmlspecialchars($row['harga_tiket']) ?></p>
                <p><b>Jam Operasional:</b> <?= htmlspecialchars($row['jam_operasional']) ?></p>

                <?php if($row['maps_link']): ?>
                    <a href="<?= htmlspecialchars($row['maps_link']) ?>" target="_blank" class="btn-primary-modern">
                        Buka Google Maps
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if($galeri && $galeri->num_rows > 0): ?>
        <div class="card-modern">
            <div class="card-header-modern">
                <h5>Galeri</h5>
            </div>

            <div class="card-body-modern">
                <div class="row g-3">

                    <?php while($g = $galeri->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <img src="<?= getGambarUrl($g['gambar']) ?>"
                             style="width:100%;height:150px;object-fit:cover;border-radius:12px;">

                        <?php if($g['caption']): ?>
                            <div class="mt-2 text-center">
                                <?= htmlspecialchars($g['caption']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php endwhile; ?>

                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php include '../../template/footer.php'; ?>
