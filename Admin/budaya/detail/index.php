<?php
session_start();
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$page_title = 'Budaya Detail';

/* =====================
   KATEGORI
===================== */
$kategori_id = intval($_GET['kategori_id'] ?? 0);

$kategori = $conn->query("
    SELECT *
    FROM budaya_artikel
    WHERE id = $kategori_id
")->fetch_assoc();

if(!$kategori){
    redirect('../artikel/index.php');
}

/* =====================
   PARAMS
===================== */
$search = sanitize($conn, $_GET['search'] ?? '');
$filter_status = sanitize($conn, $_GET['status'] ?? '');

$sort = in_array($_GET['sort'] ?? '', [
    'nama',
    'lokasi',
    'status',
    'created_at'
]) ? $_GET['sort'] : 'created_at';

$order = ($_GET['order'] ?? 'DESC') === 'ASC'
    ? 'ASC'
    : 'DESC';

$page = max(1, intval($_GET['page'] ?? 1));

$per_page = 10;
$offset = ($page - 1) * $per_page;

/* =====================
   WHERE
===================== */
$where = "kategori_id = $kategori_id";

if($search){
    $where .= "
        AND (
            nama LIKE '%$search%'
            OR lokasi LIKE '%$search%'
        )
    ";
}

if($filter_status){
    $where .= "
        AND status='$filter_status'
    ";
}

/* =====================
   TOTAL
===================== */
$total = $conn->query("
    SELECT COUNT(*) total
    FROM budaya_detail
    WHERE $where
")->fetch_assoc()['total'];

/* =====================
   DATA
===================== */
$data = $conn->query("
    SELECT *
    FROM budaya_detail
    WHERE $where
    ORDER BY $sort $order
    LIMIT $per_page OFFSET $offset
");

/* =====================
   URL PARAMS
===================== */
$url_params = http_build_query(array_filter([
    'kategori_id'=>$kategori_id,
    'search'=>$search,
    'status'=>$filter_status
]));

if($url_params) $url_params .= '&';

/* =====================
   SORT
===================== */
function sortLink($col,$label,$sort,$order,$params){

    $newOrder =
        ($sort == $col && $order == 'ASC')
        ? 'DESC'
        : 'ASC';

    $icon = 'bi-arrow-down-up';

    if($sort == $col){
        $icon =
            $order == 'ASC'
            ? 'bi-arrow-up'
            : 'bi-arrow-down';
    }

    return '
        <a href="?'.$params.'
        sort='.$col.'
        &order='.$newOrder.'"
        class="sort-link">
            '.$label.'
            <i class="bi '.$icon.'"></i>
        </a>
    ';
}

/* =====================
   TANGGAL
===================== */
function formatTanggal($tanggal){

    $bulan = [
        1=>'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $time = strtotime($tanggal);

    return date('d',$time).' '.
           $bulan[(int)date('n',$time)].' '.
           date('Y',$time);
}

include '../../template/header.php';
include '../../template/sidebar.php';
?>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <h3 class="fw-bold mb-1">
            <?= htmlspecialchars($kategori['nama']) ?>
        </h3>

        <p class="text-muted mb-0">
            Daftar konten budaya
        </p>
    </div>

    <a href="tambah.php?kategori_id=<?= $kategori_id ?>"
       class="btn-primary-modern">
        <i class="bi bi-plus-lg"></i>
        Tambah Konten
    </a>

</div>

<!-- FILTER -->
<div class="card-modern mb-4">

    <div class="p-3">

        <form method="GET" class="row g-3">

            <input type="hidden"
                   name="kategori_id"
                   value="<?= $kategori_id ?>">

            <div class="col-lg-6">

                <input
                    type="text"
                    name="search"
                    class="form-control-modern"
                    placeholder="Cari nama atau lokasi..."
                    value="<?= htmlspecialchars($search) ?>">

            </div>

            <div class="col-lg-3">

                <select
                    name="status"
                    class="form-select-modern"
                    onchange="this.form.submit()">

                    <option value="">
                        Semua Status
                    </option>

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

            <div class="col-lg-3">

    <?php if($search || $filter_status): ?>

        <a href="?kategori_id=<?= $kategori_id ?>"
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

        <h5>
            Data Budaya
        </h5>

        <span style="font-size:13px;color:var(--muted);">
            <?= number_format($total) ?> data ditemukan
        </span>

    </div>

    <?php if($data->num_rows > 0): ?>

    <div class="table-responsive">

        <table class="table-modern" style="min-width:1100px;">

            <thead>
            <tr>

                <th>#</th>

                <th>Gambar</th>

                <th>
                    <?= sortLink(
                        'nama',
                        'Nama',
                        $sort,
                        $order,
                        $url_params
                    ) ?>
                </th>

                <th>
                    <?= sortLink(
                        'lokasi',
                        'Lokasi',
                        $sort,
                        $order,
                        $url_params
                    ) ?>
                </th>

                <th>Status</th>

                <th>Galeri</th>

                <th>
                    <?= sortLink(
                        'created_at',
                        'Dibuat',
                        $sort,
                        $order,
                        $url_params
                    ) ?>
                </th>

                <th>Aksi</th>

            </tr>
            </thead>

            <tbody>

            <?php
            $no = $offset + 1;

            while($row = $data->fetch_assoc()):

                $jumlahGaleri = 0;

                if($row['gallery1']) $jumlahGaleri++;
                if($row['gallery2']) $jumlahGaleri++;
                if($row['gallery3']) $jumlahGaleri++;
            ?>

            <tr>

                <td><?= $no++ ?></td>

                <td>

                    <?php if($row['gambar']): ?>

                    <img
                        src="../../../src/assets/uploads/<?= $row['gambar'] ?>"
                        style="
                            width:55px;
                            height:55px;
                            object-fit:cover;
                            border-radius:10px;
                        ">

                    <?php endif; ?>

                </td>

                <td>
                    <b><?= htmlspecialchars($row['nama']) ?></b>
                </td>

                <td>
                    <?= htmlspecialchars($row['lokasi']) ?>
                </td>

                <td>

    <span style="
        font-weight:600;
        color:<?= $row['status']=='publish'
            ? '#000000'
            : '#000000'
        ?>;
    ">
        <?= ucfirst($row['status']) ?>
    </span>

</td>

                <td>
                    <?= $jumlahGaleri ?>
                </td>

                <td style="font-size:12px;">
                    <?= formatTanggal($row['created_at']) ?>
                </td>

                <td>

                    <div class="d-flex justify-content-center gap-1">

                        <a href="detail.php?id=<?= $row['id'] ?>"
                           class="btn-action view">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="edit.php?id=<?= $row['id'] ?>"
                           class="btn-action edit">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <a href="hapus.php?id=<?= $row['id'] ?>"
                           class="btn-action delete">
                            <i class="bi bi-trash"></i>
                        </a>

                    </div>

                </td>

            </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>

    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top">

        <div style="font-size:13px;color:var(--muted);">

            Menampilkan

            <?= $offset + 1 ?>

            -

            <?= min($offset + $per_page, $total) ?>

            dari

            <?= $total ?>

            data

        </div>

        <?= buildPagination(
            $total,
            $page,
            $per_page,
            $url_params
        ) ?>

    </div>

    <?php else: ?>

    <div class="p-5 text-center text-muted">
        Belum ada data budaya
    </div>

    <?php endif; ?>

</div>

<?php include '../../template/footer.php'; ?>