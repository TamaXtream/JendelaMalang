<?php
session_start();
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$page_title = 'Kuliner Makanan';

/* =====================
   FORMAT TANGGAL INDONESIA
===================== */
function formatTanggalID($date) {
    if (!$date) return '-';

    $bulan = [
        1=>'Januari','Februari','Maret','April','Mei','Juni',
        'Juli','Agustus','September','Oktober','November','Desember'
    ];

    $ts = strtotime($date);
    return date('j', $ts).' '.$bulan[(int)date('n', $ts)].' '.date('Y', $ts);
}

/* =====================
   PARAMS
===================== */
$search = sanitize($conn, $_GET['search'] ?? '');
$filter_kategori = sanitize($conn, $_GET['kategori'] ?? '');
$filter_status = sanitize($conn, $_GET['status'] ?? '');

$sort = in_array($_GET['sort'] ?? '', ['nama','kategori','rating','status','created_at'])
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
    $where .= " AND (nama LIKE '%$search%' OR kategori LIKE '%$search%')";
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
$total = $conn->query("SELECT COUNT(*) as total FROM kuliner_makanan WHERE $where")
    ->fetch_assoc()['total'];

$total_publish = $conn->query("SELECT COUNT(*) as total FROM kuliner_makanan WHERE status='publish'")
    ->fetch_assoc()['total'];

$total_draft = $conn->query("SELECT COUNT(*) as total FROM kuliner_makanan WHERE status='draft'")
    ->fetch_assoc()['total'];

$total_kategori = $conn->query("SELECT COUNT(DISTINCT kategori) as total FROM kuliner_makanan")
    ->fetch_assoc()['total'];

/* =====================
   DATA
===================== */
$data = $conn->query("
    SELECT *
    FROM kuliner_makanan
    WHERE $where
    ORDER BY $sort $order
    LIMIT $per_page OFFSET $offset
");

$cats = $conn->query("
    SELECT DISTINCT kategori
    FROM kuliner_makanan
    WHERE kategori IS NOT NULL AND kategori!=''
    ORDER BY kategori
");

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
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <h3 class="fw-bold">Kelola Kuliner</h3>
        <p class="text-muted mb-0">Data makanan</p>
    </div>

    <a href="tambah.php" class="btn-primary-modern">
        Tambah
    </a>

</div>

<!-- STATS -->
<div class="row g-3 mb-4">

    <div class="col-md-3"><div class="card-modern p-3">Total <h3><?= $total ?></h3></div></div>
    <div class="col-md-3"><div class="card-modern p-3">Publish <h3><?= $total_publish ?></h3></div></div>
    <div class="col-md-3"><div class="card-modern p-3">Draft <h3><?= $total_draft ?></h3></div></div>
    <div class="col-md-3"><div class="card-modern p-3">Kategori <h3><?= $total_kategori ?></h3></div></div>

</div>

<!-- FILTER -->
<div class="card-modern mb-4">
    <div class="p-3">

        <form method="GET" class="row g-3">

            <div class="col-lg-5">
                <input type="text"
                       name="search"
                       class="form-control-modern"
                       placeholder="Cari makanan..."
                       value="<?= htmlspecialchars($search) ?>">
            </div>

            <div class="col-lg-3">
                <select name="kategori" class="form-select-modern" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php while($c=$cats->fetch_assoc()): ?>
                        <option value="<?= $c['kategori'] ?>" <?= $filter_kategori==$c['kategori']?'selected':'' ?>>
                            <?= htmlspecialchars($c['kategori']) ?>
                        </option>
                    <?php endwhile; ?>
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
                    <a href="index.php"
                       style="display:block;text-align:center;
                              padding:10px;border-radius:12px;
                              background:#ff7a00;color:#fff;
                              font-weight:600;text-decoration:none;">
                        Hapus Filter
                    </a>
                <?php else: ?>
                    <div style="text-align:center;color:#888;font-size:13px;padding-top:10px;">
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
        <h5>Data Kuliner</h5>
        <span style="font-size:13px;color:var(--muted);">
            <?= number_format($total) ?> data
        </span>
    </div>

    <div class="table-responsive">

        <table class="table-modern">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Foto</th>
                    <th><?= sortLink('nama','Nama',$sort,$order,$url_params) ?></th>
                    <th><?= sortLink('kategori','Kategori',$sort,$order,$url_params) ?></th>
                    <th>Rating</th>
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
                        <img src="../../../src/assets/uploads/<?= $row['gambar'] ?>"
                             style="width:55px;height:55px;object-fit:cover;border-radius:10px;">
                    </td>

                    <td><?= htmlspecialchars($row['nama']) ?></td>

                    <td><?= htmlspecialchars($row['kategori']) ?></td>

                    <td><?= number_format($row['rating'],1) ?></td>

                    <td>
                        <span class="badge-status badge-<?= $row['status'] ?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </td>

                    <td style="font-size:13px;color:var(--muted);">
                        <?= formatTanggalID($row['created_at']) ?>
                    </td>

                    <td>
                        <div class="d-flex justify-content-center gap-2">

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

    <!-- PAGINATION -->
    <div class="d-flex justify-content-between p-3">

        <div>
            Menampilkan <?= $offset+1 ?> - <?= min($offset+$per_page,$total) ?>
        </div>

        <div>
            <?= buildPagination($total,$page,$per_page,$url_params) ?>
        </div>

    </div>

</div>

<?php include '../../template/footer.php'; ?>