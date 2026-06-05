<?php
session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';
requireLogin();

$page_title = 'Sejarah';

/* =====================
   PARAMS
===================== */
$search = sanitize($conn, $_GET['search'] ?? '');
$filter_kategori = sanitize($conn, $_GET['kategori'] ?? '');
$filter_status = sanitize($conn, $_GET['status'] ?? '');

$sort = in_array($_GET['sort'] ?? '', ['judul','kategori','status','created_at'])
    ? $_GET['sort']
    : 'created_at';

$order = ($_GET['order'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';

$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

$hasFilter = $search || $filter_kategori || $filter_status;

/* =====================
   WHERE
===================== */
$where = "1";

if ($search) {
    $where .= " AND (judul LIKE '%$search%' OR subjudul LIKE '%$search%')";
}

if ($filter_kategori) {
    $where .= " AND kategori='$filter_kategori'";
}

if ($filter_status) {
    $where .= " AND status='$filter_status'";
}

/* =====================
   TOTAL
===================== */
$total = $conn->query("SELECT COUNT(*) as t FROM sejarah WHERE $where")
    ->fetch_assoc()['t'];

$total_publish = $conn->query("SELECT COUNT(*) t FROM sejarah WHERE status='publish'")
    ->fetch_assoc()['t'];

$total_draft = $conn->query("SELECT COUNT(*) t FROM sejarah WHERE status='draft'")
    ->fetch_assoc()['t'];

$total_kategori = $conn->query("SELECT COUNT(DISTINCT kategori) t FROM sejarah")
    ->fetch_assoc()['t'];

/* =====================
   DATA
===================== */
$data = $conn->query("
    SELECT * FROM sejarah
    WHERE $where
    ORDER BY $sort $order
    LIMIT $per_page OFFSET $offset
");

$kategoriList = ['kolonial','modern','mitos'];

/* =====================
   SORT LINK
===================== */
$url_params = http_build_query(array_filter([
    'search'=>$search,
    'kategori'=>$filter_kategori,
    'status'=>$filter_status,
    'sort'=>$sort,
    'order'=>$order
]));
if ($url_params) $url_params .= '&';

function sortLink($col, $label, $sort, $order, $url_params) {
    $new_order = ($sort === $col && $order === 'ASC') ? 'DESC' : 'ASC';
    $icon = $sort === $col ? ($order === 'ASC' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up';

    return '<a href="?'.$url_params.'sort='.$col.'&order='.$new_order.'" class="sort-link">'
        .$label.' <i class="bi '.$icon.'"></i></a>';
}

/* =====================
   FORMAT TANGGAL
===================== */
function formatID($date){
    return date('j F Y', strtotime($date));
}

include '../template/header.php';
include '../template/sidebar.php';
?>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Sejarah</h3>
        <p class="text-muted">Kelola konten sejarah</p>
    </div>

    <a href="tambah.php" class="btn-primary-modern">
        <i class="bi bi-plus-lg"></i> Tambah
    </a>
</div>

<!-- STATS -->
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card-modern p-3">
            Total <h3><?= $total ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern p-3">
            Publish <h3><?= $total_publish ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern p-3">
            Draft <h3><?= $total_draft ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern p-3">
            Kategori <h3><?= $total_kategori ?></h3>
        </div>
    </div>

</div>

<!-- FILTER -->
<div class="card-modern mb-4 p-3">
<form method="GET" class="row g-3 align-items-center">

    <div class="col-lg-5">
        <input type="text"
               name="search"
               class="form-control-modern"
               placeholder="Cari judul..."
               value="<?= htmlspecialchars($search) ?>">
    </div>

    <div class="col-lg-3">
        <select name="kategori" class="form-select-modern" onchange="this.form.submit()">
            <option value="">Kategori</option>
            <?php foreach($kategoriList as $k): ?>
                <option value="<?= $k ?>" <?= $filter_kategori==$k?'selected':'' ?>>
                    <?= ucfirst($k) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-lg-2">
        <select name="status" class="form-select-modern" onchange="this.form.submit()">
            <option value="">Status</option>
            <option value="publish" <?= $filter_status=='publish'?'selected':'' ?>>Publish</option>
            <option value="draft" <?= $filter_status=='draft'?'selected':'' ?>>Draft</option>
        </select>
    </div>

    <div class="col-lg-2">
        <?php if($hasFilter): ?>
            <a href="index.php" class="btn btn-warning w-100 text-white fw-bold">
                Hapus Filter
            </a>
        <?php else: ?>
            <div class="text-center text-muted" style="font-size:13px;">Tidak ada filter</div>
        <?php endif; ?>
    </div>

</form>
</div>

<!-- TABLE -->
<div class="card-modern">

<div class="card-header-modern">
    <h5>Data Sejarah</h5>
    <span style="font-size:13px;color:var(--muted);">
        <?= number_format($total) ?> data ditemukan
    </span>
</div>

<div class="table-responsive" style="overflow-x:auto;">

<table class="table-modern">

<thead>
<tr>
    <th>#</th>
    <th><?= sortLink('judul','Judul',$sort,$order,$url_params) ?></th>
    <th><?= sortLink('kategori','Kategori',$sort,$order,$url_params) ?></th>
    <th><?= sortLink('status','Status',$sort,$order,$url_params) ?></th>
    <th><?= sortLink('created_at','Dibuat',$sort,$order,$url_params) ?></th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=$offset+1; while($row=$data->fetch_assoc()): ?>

<tr>
    <td><?= $no++ ?></td>

    <td>
        <b><?= htmlspecialchars($row['judul']) ?></b><br>
        <small class="text-muted"><?= htmlspecialchars($row['subjudul']) ?></small>
    </td>

    <td><?= ucfirst($row['kategori']) ?></td>

    <td>
        <span class="badge-status badge-<?= $row['status'] ?>">
            <?= ucfirst($row['status']) ?>
        </span>
    </td>

    <td style="font-size:12px;color:var(--muted);">
        <?= formatID($row['created_at']) ?>
    </td>

    <td>
        <div class="d-flex gap-1 justify-content-center">

            <a href="detail.php?id=<?= $row['id'] ?>" class="btn-action view">
                <i class="bi bi-eye"></i>
            </a>

            <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action edit">
                <i class="bi bi-pencil"></i>
            </a>

            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-action delete">
                <i class="bi bi-trash"></i>
            </a>

        </div>
    </td>
</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

<!-- PAGINATION + INFO -->
<div class="d-flex justify-content-between align-items-center px-4 py-3 border-top">

    <div style="font-size:13px;color:var(--muted);">
        Menampilkan <?= $offset+1 ?> - <?= min($offset+$per_page,$total) ?> dari <?= $total ?> data
    </div>

    <?= buildPagination($total,$page,$per_page,$url_params) ?>

</div>

</div>

<?php include '../template/footer.php'; ?>