<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';

requireLogin();

$page_title = 'Budaya Event';

/* =====================
   FORMAT TANGGAL
===================== */
function formatTanggal($date)
{
    if (!$date) return '-';

    $bulan = [
        1=>'Januari','Februari','Maret','April','Mei','Juni',
        'Juli','Agustus','September','Oktober','November','Desember'
    ];

    $ts = strtotime($date);

    return date('j',$ts).' '.$bulan[(int)date('n',$ts)].' '.date('Y',$ts);
}

/* =====================
   PARAMETER
===================== */
$search = sanitize($conn, $_GET['search'] ?? '');
$filter_kategori = sanitize($conn, $_GET['kategori'] ?? '');

/* 🔥 TAMBAHAN (STATUS) */
$filter_status = sanitize($conn, $_GET['status'] ?? '');

$sort = in_array($_GET['sort'] ?? '', [
    'nama_event',
    'kategori',
    'tanggal_event',
    'harga',
    'status' // 🔥 TAMBAHAN
]) ? $_GET['sort'] : 'created_at';

$order = ($_GET['order'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';

$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

/* 🔥 TAMBAHAN */
$hasFilter = $search || $filter_kategori || $filter_status;

/* =====================
   WHERE
===================== */
$where = "1";

if ($search) {
    $where .= " AND (
        be.nama_event LIKE '%$search%'
        OR be.deskripsi LIKE '%$search%'
        OR be.lokasi LIKE '%$search%'
    )";
}

if ($filter_kategori) {
    $where .= " AND be.kategori = '$filter_kategori'";
}

/* 🔥 TAMBAHAN STATUS FILTER */
if ($filter_status) {
    $where .= " AND be.status = '$filter_status'";
}

/* =====================
   TOTAL
===================== */
$total = $conn->query("
    SELECT COUNT(*) total
    FROM budaya_event be
    WHERE $where
")->fetch_assoc()['total'];

$total_event = $conn->query("
    SELECT COUNT(*) total
    FROM budaya_event
")->fetch_assoc()['total'];

$total_harga = $conn->query("
    SELECT COUNT(*) total
    FROM budaya_event
    WHERE harga IS NOT NULL AND harga != ''
")->fetch_assoc()['total'];

/* =====================
   DATA
===================== */
$data = $conn->query("
    SELECT *
    FROM budaya_event be
    WHERE $where
    ORDER BY $sort $order
    LIMIT $per_page OFFSET $offset
");

/* =====================
   SORT LINK
===================== */
$url_params = http_build_query(array_filter([
    'search' => $search,
    'kategori' => $filter_kategori,
    'status' => $filter_status // 🔥 TAMBAHAN
]));

if ($url_params) $url_params .= '&';

function sortLink($col,$label,$sort,$order,$url_params)
{
    $new_order = ($sort === $col && $order === 'ASC') ? 'DESC' : 'ASC';

    $icon = $sort === $col
        ? ($order === 'ASC' ? 'bi-arrow-up' : 'bi-arrow-down')
        : 'bi-arrow-down-up';

    return '<a href="?'.$url_params.'sort='.$col.'&order='.$new_order.'" class="sort-link">'
        .$label.' <i class="bi '.$icon.'"></i></a>';
}

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Budaya Event</h3>
        <p class="text-muted mb-0">Kelola event budaya</p>
    </div>

    <a href="tambah.php" class="btn-primary-modern">
        <i class="bi bi-plus-lg"></i>
        Tambah Event
    </a>

</div>

<!-- STAT -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card-modern p-3">
            <small>Total Event</small>
            <h3><?= $total_event ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern p-3">
            <small>Hasil Filter</small>
            <h3><?= $total ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern p-3">
            <small>Data Berharga</small>
            <h3><?= $total_harga ?></h3>
        </div>
    </div>

</div>

<!-- FILTER -->
<div class="card-modern mb-4">
<div class="p-3">

<form method="GET" class="row g-3">

    <div class="col-lg-6">
        <input type="text"
               name="search"
               class="form-control-modern"
               placeholder="Cari event..."
               value="<?= htmlspecialchars($search) ?>">
    </div>

    <div class="col-lg-2">
        <select name="kategori"
                class="form-select-modern"
                onchange="this.form.submit()">

            <option value="">Kategori</option>
            <option value="festival" <?= $filter_kategori=='festival'?'selected':'' ?>>Festival</option>
            <option value="pameran" <?= $filter_kategori=='pameran'?'selected':'' ?>>Pameran</option>
            <option value="pertunjukan" <?= $filter_kategori=='pertunjukan'?'selected':'' ?>>Pertunjukan</option>

        </select>
    </div>

    <!-- 🔥 STATUS FILTER (TAMBAHAN SAJA) -->
    <div class="col-lg-2">
        <select name="status"
                class="form-select-modern"
                onchange="this.form.submit()">

            <option value="">Status</option>
            <option value="publish" <?= $filter_status=='publish'?'selected':'' ?>>Publish</option>
            <option value="draft" <?= $filter_status=='draft'?'selected':'' ?>>Draft</option>

        </select>
    </div>

    <div class="col-lg-2">
         <?php if($search || $filter_kategori || $filter_status): ?>

    <a href="index.php"
       style="
            display:block;
            text-align:center;
            padding:10px 12px;
            border-radius:12px;
            background:#ff7a00;
            color:#fff;
            font-weight:600;
            text-decoration:none;
       ">
        Hapus Filter
    </a>

<?php else: ?>

    <div style="
        text-align:center;
        color:#888;
        font-size:13px;
        padding-top:10px;
    ">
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
    <h5>Data Event</h5>
    <span style="font-size:13px;color:var(--muted);">
        <?= number_format($total) ?> data ditemukan
    </span>
</div>

<?php if($data->num_rows > 0): ?>

<div class="table-responsive">

<table class="table-modern">

<thead>
<tr>

    <th>#</th>
    <th>Nama Event</th>
    <th>Kategori</th>
    <th>Tanggal</th>

    <!-- 🔥 STATUS COLUMN -->
    <th>Status</th>

    <th>Harga</th>
    <th>Lokasi</th>
    <th>Aksi</th>

</tr>
</thead>

<tbody>

<?php $no=$offset+1; while($row=$data->fetch_assoc()): ?>

<tr>

    <td><?= $no++ ?></td>

    <td>
        <strong><?= htmlspecialchars($row['nama_event']) ?></strong>
    </td>

    <td><?= htmlspecialchars($row['kategori']) ?></td>

    <td><?= formatTanggal($row['tanggal_event']) ?></td>

    <!-- 🔥 STATUS DISPLAY -->
    <td>
        <span class="badge-status badge-<?= $row['status'] ?>">
            <?= ucfirst($row['status']) ?>
        </span>
    </td>

    <td>
        <?= $row['harga'] ? 'Rp '.htmlspecialchars($row['harga']) : '-' ?>
    </td>

    <td><?= htmlspecialchars($row['lokasi']) ?></td>

    <td>

        <div class="d-flex gap-1">

            <a href="detail.php?id=<?= $row['id'] ?>" class="btn-action view">
                <i class="bi bi-eye"></i>
            </a>

            <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action edit">
                <i class="bi bi-pencil"></i>
            </a>

            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-action delete btn-delete-confirm">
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
    Tidak ada data event
</div>

<?php endif; ?>

</div>

<?php include '../../template/footer.php'; ?>