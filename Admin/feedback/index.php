<?php
session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';

requireLogin();

$page_title = 'Feedback';

/* =====================
   PARAMETER
===================== */
$search = sanitize($conn, $_GET['search'] ?? '');
$kategori = sanitize($conn, $_GET['kategori'] ?? '');
$rating = intval($_GET['rating'] ?? 0);
$status = sanitize($conn, $_GET['status'] ?? '');

$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

$hasFilter = $search || $kategori || $rating;

/* =====================
   WHERE
===================== */
$where = "1";

if ($search) {
    $where .= " AND (
        nama LIKE '%$search%'
        OR email LIKE '%$search%'
        OR pesan LIKE '%$search%'
    )";
}

if ($kategori) {
    $where .= " AND kategori='$kategori'";
}

if ($rating > 0) {
    $where .= " AND rating='$rating'";
}

if ($status) {
    $where .= " AND status='$status'";
}

/* =====================
   STAT
===================== */
$total = $conn->query("
    SELECT COUNT(*) total
    FROM feedback
    WHERE $where
")->fetch_assoc()['total'];

$avg_rating = $conn->query("
    SELECT AVG(rating) avg
    FROM feedback
")->fetch_assoc()['avg'];

/* =====================
   DATA
===================== */
$data = $conn->query("
    SELECT *
    FROM feedback
    WHERE $where
    ORDER BY created_at DESC
    LIMIT $per_page OFFSET $offset
");

/* =====================
   PAGINATION
===================== */
$url_params = http_build_query(array_filter([
    'search' => $search,
    'kategori' => $kategori,
    'rating' => $rating,
    'status' => $status
]));

if ($url_params) $url_params .= '&';

include '../template/header.php';
include '../template/sidebar.php';
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Feedback User</h3>
        <p class="text-muted mb-0">Kelola feedback dari pengguna</p>
    </div>

</div>

<!-- STAT -->
<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="card-modern p-3">
            <small>Total Feedback</small>
            <h3><?= $total ?></h3>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-modern p-3">
            <small>Rata-rata Rating</small>
            <h3><?= number_format($avg_rating,1) ?>/5</h3>
        </div>
    </div>

</div>

<!-- FILTER -->
<div class="card-modern mb-4">
<div class="p-3">

<form method="GET" class="row g-3">

    <div class="col-lg-5">
        <input type="text"
               name="search"
               class="form-control-modern"
               placeholder="Cari nama, email, pesan..."
               value="<?= htmlspecialchars($search) ?>">
    </div>

    <div class="col-lg-3">
    <select name="kategori" class="form-select-modern" onchange="this.form.submit()">

        <option value="">Semua Kategori</option>

        <option value="Tampilan Website" <?= $kategori=='Tampilan Website'?'selected':'' ?>>
            Tampilan Website
        </option>

        <option value="Konten & Informasi" <?= $kategori=='Konten & Informasi'?'selected':'' ?>>
            Konten & Informasi
        </option>

        <option value="Kecepatan & Performa" <?= $kategori=='Kecepatan & Performa'?'selected':'' ?>>
            Kecepatan & Performa
        </option>

        <option value="Navigasi & Kemudahan" <?= $kategori=='Navigasi & Kemudahan'?'selected':'' ?>>
            Navigasi & Kemudahan
        </option>

        <option value="Fitur & Saran Baru" <?= $kategori=='Fitur & Saran Baru'?'selected':'' ?>>
            Fitur & Saran Baru
        </option>

        <option value="Lainnya" <?= $kategori=='Lainnya'?'selected':'' ?>>
            Lainnya
        </option>

    </select>
</div>

<div class="col-lg-2">
    <select name="status" class="form-select-modern" onchange="this.form.submit()">

        <option value="">Semua Status</option>

        <option value="belum" <?= $status=='belum'?'selected':'' ?>>
            Belum Dikerjakan
        </option>

        <option value="selesai" <?= $status=='selesai'?'selected':'' ?>>
            Sudah Dikerjakan
        </option>

    </select>
</div>

    <div class="col-lg-2">
        <select name="rating" class="form-select-modern" onchange="this.form.submit()">
            <option value="0">Rating</option>
            <?php for($i=5;$i>=1;$i--): ?>
                <option value="<?= $i ?>" <?= $rating==$i?'selected':'' ?>>
                    <?= $i ?> ⭐
                </option>
            <?php endfor; ?>
        </select>
    </div>

    <div class="col-lg-2">
        <?php if($hasFilter): ?>
            <a href="index.php"
                       style="display:block;text-align:center;
                              padding:10px;border-radius:12px;
                              background:#ff7a00;color:#fff;
                              font-weight:600;text-decoration:none;">
                        Hapus Filter
                    </a>
        <?php else: ?>
            <div style="text-align:center;font-size:13px;color:#888;padding-top:10px;">
                Tidak ada filter
            </div>
        <?php endif; ?>
    </div>

</form>

</div>
</div>

<!-- TABLE -->
<div class="card-modern">

<div class="card-header-modern">
    <h5>Data Feedback</h5>
    <span style="color:var(--muted);font-size:13px;">
        <?= number_format($total) ?> data
    </span>
</div>

<?php if($data->num_rows > 0): ?>

<div class="table-responsive">

<table class="table-modern">

<thead>
<tr>
    <th>#</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Kategori</th>
    <th>Rating</th>
    <th>Anonim</th>
    <th>Status</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=$offset+1; while($row=$data->fetch_assoc()): ?>

<tr>

    <td><?= $no++ ?></td>

    <td>
        <?= $row['anonim'] ? '<i>Anonim</i>' : htmlspecialchars($row['nama']) ?>
    </td>

    <td><?= htmlspecialchars($row['email']) ?></td>

    <td>
        <span class="badge-status">
            <?= htmlspecialchars($row['kategori']) ?>
        </span>
    </td>

    <td style="width: 100px;">
        <span style="
            padding:4px 10px;
            border-radius:8px;
            background:#ff7a00;
            color:#fff;
            font-size:12px;
            font-weight:600;
        ">
            <?= $row['rating'] ?> ⭐
        </span>
    </td>


    <td>
        <?= $row['anonim'] ? 'Yes' : 'No' ?>
    </td>

    <td>

<?php if($row['status']=='selesai'): ?>

<span style="
background:#16a34a;
color:white;
padding:6px 10px;
border-radius:8px;
font-size:12px;
font-weight:600;
">
Sudah
</span>

<?php else: ?>

<span style="
background:#f59e0b;
color:white;
padding:6px 10px;
border-radius:8px;
font-size:12px;
font-weight:600;
">
Belum
</span>

<?php endif; ?>

</td>

    <td style="font-size:13px;color:var(--muted);">
        <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
    </td>

   <td>
    <div class="d-flex justify-content-center gap-2">

        <a href="detail.php?id=<?= $row['id'] ?>" class="btn-action view">
            <i class="bi bi-eye"></i>
        </a>

        <?php if($row['status'] == 'belum'): ?>
            <a href="update_status.php?id=<?= $row['id'] ?>"
               class="btn-action done"
               title="Tandai Selesai">
                <i class="bi bi-check-lg"></i>
            </a>
        <?php endif; ?>

        <a href="hapus.php?id=<?= $row['id'] ?>"
   class="btn-action delete"
   onclick="return confirm('Yakin ingin menghapus feedback ini?')">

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

<div class="text-center p-5 text-muted">
    Tidak ada feedback
</div>

<?php endif; ?>

</div>


<?php include '../template/footer.php'; ?>