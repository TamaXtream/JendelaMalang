<?php
session_start();
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$page_title = 'Budaya Artikel';

/* =====================
   FORMAT TANGGAL
===================== */
function formatTanggal($date)
{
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
$filter_status = sanitize($conn, $_GET['status'] ?? '');

$sort = in_array($_GET['sort'] ?? '', [
    'nama',
    'status',
    'created_at'
]) ? $_GET['sort'] : 'created_at';

$order = ($_GET['order'] ?? 'DESC') === 'ASC'
    ? 'ASC'
    : 'DESC';

$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

$hasFilter = $search || $filter_status;

/* =====================
   WHERE
===================== */
$where = "1";

if ($search) {
    $where .= " AND (
        ba.nama LIKE '%$search%'
        OR ba.deskripsi LIKE '%$search%'
    )";
}

if ($filter_status) {
    $where .= " AND ba.status='$filter_status'";
}

/* =====================
   TOTAL
===================== */
$total = $conn->query("
    SELECT COUNT(*) total
    FROM budaya_artikel ba
    WHERE $where
")->fetch_assoc()['total'];

$total_publish = $conn->query("
    SELECT COUNT(*) total
    FROM budaya_artikel
    WHERE status='publish'
")->fetch_assoc()['total'];

$total_draft = $conn->query("
    SELECT COUNT(*) total
    FROM budaya_artikel
    WHERE status='draft'
")->fetch_assoc()['total'];

/* =====================
   DATA
===================== */
$data = $conn->query("
    SELECT
        ba.*,
        COUNT(bd.id) AS total_objek
    FROM budaya_artikel ba
    LEFT JOIN budaya_detail bd
        ON bd.kategori_id = ba.id
    WHERE $where
    GROUP BY ba.id
    ORDER BY $sort $order
    LIMIT $per_page OFFSET $offset
");

/* =====================
   SORT LINK
===================== */
$url_params = http_build_query(array_filter([
    'search' => $search,
    'status' => $filter_status
]));

if ($url_params) {
    $url_params .= '&';
}

function sortLink($col,$label,$sort,$order,$url_params)
{
    $new_order = ($sort === $col && $order === 'ASC')
        ? 'DESC'
        : 'ASC';

    $icon = $sort === $col
        ? ($order === 'ASC'
            ? 'bi-arrow-up'
            : 'bi-arrow-down')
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
        <h3 class="fw-bold">Budaya Artikel</h3>
        <p class="text-muted mb-0">
            Kelola kategori budaya
        </p>
    </div>

    <a href="tambah.php" class="btn-primary-modern">
        <i class="bi bi-plus-lg"></i>
        Tambah Artikel
    </a>

</div>

<!-- STAT -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card-modern p-3">
            <small>Total Data</small>
            <h3><?= $total ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern p-3">
            <small>Publish</small>
            <h3><?= $total_publish ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern p-3">
            <small>Draft</small>
            <h3><?= $total_draft ?></h3>
        </div>
    </div>

</div>

<!-- FILTER -->
<div class="card-modern mb-4">
<div class="p-3">

<form method="GET" class="row g-3">

    <div class="col-lg-8">
        <input type="text"
               name="search"
               class="form-control-modern"
               placeholder="Cari artikel budaya..."
               value="<?= htmlspecialchars($search) ?>">
    </div>

    <div class="col-lg-2">
        <select name="status"
                class="form-select-modern"
                onchange="this.form.submit()">

            <option value="">Status</option>

            <option value="publish"
                <?= $filter_status=='publish'?'selected':'' ?>>
                Publish
            </option>

            <option value="draft"
                <?= $filter_status=='draft'?'selected':'' ?>>
                Draft
            </option>

        </select>
    </div>

    <div class="col-lg-2">

        <?php if($hasFilter): ?>

            <a href="index.php"
               style="
                    display:block;
                    text-align:center;
                    padding:10px;
                    border-radius:12px;
                    background:#ff7a00;
                    color:#fff;
                    text-decoration:none;
                    font-weight:600;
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
    <h5>Data Budaya Artikel</h5>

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

    <th>
        <?= sortLink('nama','Nama',$sort,$order,$url_params) ?>
    </th>

    <th>Jumlah Objek</th>

    <th>
        <?= sortLink('status','Status',$sort,$order,$url_params) ?>
    </th>

    <th>
        <?= sortLink('created_at','Dibuat',$sort,$order,$url_params) ?>
    </th>

    <th>Aksi</th>

</tr>
</thead>

<tbody>

<?php $no=$offset+1; while($row=$data->fetch_assoc()): ?>

<tr>

    <td><?= $no++ ?></td>

    <td>
        <strong><?= htmlspecialchars($row['nama']) ?></strong>
    </td>

    <td>
        <?= $row['total_objek'] ?>
    </td>

    <td>
        <span class="badge-status badge-<?= $row['status'] ?>">
            <?= ucfirst($row['status']) ?>
        </span>
    </td>

    <td style="font-size:13px;color:var(--muted);">
        <?= formatTanggal($row['created_at']) ?>
    </td>

    <td>

        <div class="d-flex justify-content-center gap-1">

            <a href="../detail/index.php?kategori_id=<?= $row['id'] ?>"
               class="btn-action view">
                <i class="bi bi-eye"></i>
            </a>

            <a href="edit.php?id=<?= $row['id'] ?>"
               class="btn-action edit">
                <i class="bi bi-pencil"></i>
            </a>

            <a href="hapus.php?id=<?= $row['id'] ?>"
               class="btn-action delete btn-delete-confirm">
                <i class="bi bi-trash"></i>
            </a>

        </div>

    </td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

<div class="d-flex justify-content-between align-items-center p-3">

    <div style="font-size:13px;color:var(--muted);">
        Menampilkan
        <?= $offset + 1 ?>
        -
        <?= min($offset + $per_page, $total) ?>
        dari
        <?= $total ?>
        data
    </div>

    <div>
        <?= buildPagination($total,$page,$per_page,$url_params) ?>
    </div>

</div>

<?php else: ?>

<div class="text-center p-5 text-muted">
    Tidak ada data ditemukan
</div>

<?php endif; ?>

</div>

<?php include '../../template/footer.php'; ?>