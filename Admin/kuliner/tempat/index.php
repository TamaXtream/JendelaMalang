<?php
session_start();
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$page_title = 'Kuliner Tempat';

/* =====================
   PARAMS
===================== */
$search = sanitize($conn, $_GET['search'] ?? '');
$filter_kategori = sanitize($conn, $_GET['kategori'] ?? '');

$sort = in_array($_GET['sort'] ?? '', ['nama','kategori','rating','created_at'])
    ? $_GET['sort']
    : 'created_at';

$order = ($_GET['order'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';

$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

$hasFilter = $search || $filter_kategori;

/* =====================
   WHERE
===================== */
$where = "1";

if ($search) {
    $where .= " AND (nama LIKE '%$search%' OR alamat LIKE '%$search%')";
}

if ($filter_kategori) {
    $where .= " AND kategori='$filter_kategori'";
}

/* =====================
   TOTAL
===================== */
$total = $conn->query("SELECT COUNT(*) as total FROM kuliner_tempat WHERE $where")
    ->fetch_assoc()['total'];

/* =====================
   DATA
===================== */
$data = $conn->query("
    SELECT *
    FROM kuliner_tempat
    WHERE $where
    ORDER BY $sort $order
    LIMIT $per_page OFFSET $offset
");

/* =====================
   CATEGORY
===================== */
$cats = $conn->query("
    SELECT DISTINCT kategori
    FROM kuliner_tempat
    WHERE kategori IS NOT NULL AND kategori!=''
    ORDER BY kategori
");

/* =====================
   FORMAT TANGGAL INDONESIA
===================== */
function formatTanggal($date) {
    $bulan = [
        1=>'Januari','Februari','Maret','April','Mei','Juni',
        'Juli','Agustus','September','Oktober','November','Desember'
    ];

    $ts = strtotime($date);
    return date('j', $ts).' '.$bulan[(int)date('n',$ts)].' '.date('Y',$ts);
}

/* =====================
   SORT LINK
===================== */
$url_params = http_build_query(array_filter([
    'search'=>$search,
    'kategori'=>$filter_kategori,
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

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <h3 class="fw-bold mb-1">Kuliner Tempat</h3>
        <p class="text-muted mb-0">Rekomendasi tempat makan</p>
    </div>

    <a href="tambah.php" class="btn-primary-modern">
        <i class="bi bi-plus-lg"></i> Tambah
    </a>

</div>

<!-- FILTER -->
<div class="card-modern mb-4">
    <div class="p-3">

        <form method="GET" class="row g-3 align-items-center">

            <!-- SEARCH -->
            <div class="col-lg-5">
                <input type="text"
                       name="search"
                       class="form-control-modern"
                       placeholder="Cari nama atau alamat..."
                       value="<?= htmlspecialchars($search) ?>">
            </div>

            <!-- KATEGORI -->
            <div class="col-lg-3">
                <select name="kategori"
                        class="form-select-modern"
                        onchange="this.form.submit()">

                    <option value="">Semua Kategori</option>

                    <?php while($c = $cats->fetch_assoc()): ?>
                        <option value="<?= $c['kategori'] ?>"
                            <?= $filter_kategori==$c['kategori']?'selected':'' ?>>
                            <?= htmlspecialchars($c['kategori']) ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <!-- RESET -->
            <div class="col-lg-2">
                <?php if($hasFilter): ?>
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
        <h5>Data Kuliner Tempat</h5>
        <span style="font-size:13px;color:var(--muted);">
            <?= number_format($total) ?> data ditemukan
        </span>
    </div>

    <?php if($data->num_rows > 0): ?>

    <!-- ✅ IMPORTANT FIX: NO hidden overflow -->
    <div class="table-responsive" >

        <table class="table-modern" style="min-width:900px;">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th><?= sortLink('nama','Nama',$sort,$order,$url_params) ?></th>
                    <th><?= sortLink('kategori','Kategori',$sort,$order,$url_params) ?></th>
                    <th>Alamat</th>
                    <th><?= sortLink('rating','Rating',$sort,$order,$url_params) ?></th>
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

                    <td>
                        <b><?= htmlspecialchars($row['nama']) ?></b>
                    </td>

                    <td><?= htmlspecialchars($row['kategori']) ?></td>

                    <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        <?= htmlspecialchars($row['alamat']) ?>
                    </td>

                    <td><?= number_format($row['rating'],1) ?></td>

                    <td style="font-size:12px;color:var(--muted);">
                        <?= formatTanggal($row['created_at']) ?>
                    </td>

                    <td>
                        <div class="d-flex justify-content-center gap-1">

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

    <!-- INFO + PAGINATION -->
    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top">

        <div style="font-size:13px;color:var(--muted);">
            Menampilkan <?= $offset+1 ?> - <?= min($offset+$per_page,$total) ?> dari <?= $total ?> data
        </div>

        <?= buildPagination($total,$page,$per_page,$url_params) ?>

    </div>

    <?php else: ?>
        <div class="p-4 text-center text-muted">
            Tidak ada data
        </div>
    <?php endif; ?>

</div>

<?php include '../../template/footer.php'; ?>