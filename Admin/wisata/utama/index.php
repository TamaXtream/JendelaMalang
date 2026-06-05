<?php
session_start();
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$page_title = 'Wisata';
$breadcrumb = [['label' => 'Wisata', 'url' => '']];

// Params
$search  = sanitize($conn, $_GET['search'] ?? '');
$filter_kategori = sanitize($conn, $_GET['kategori'] ?? '');
$filter_status   = sanitize($conn, $_GET['status'] ?? '');
$sort = in_array($_GET['sort'] ?? '', [
    'nama',
    'kategori',
    'lokasi',
    'rating',
    'jumlah_pengunjung',
    'status',
    'created_at'
]) ? $_GET['sort'] : 'created_at';
$order   = ($_GET['order'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';
$page    = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$offset  = ($page - 1) * $per_page;

// WHERE
$where = '1';
if ($search)           $where .= " AND (nama LIKE '%$search%' OR lokasi LIKE '%$search%' OR kategori LIKE '%$search%')";
if ($filter_kategori)  $where .= " AND kategori = '$filter_kategori'";
if ($filter_status)    $where .= " AND status = '$filter_status'";

$total = getPaginationData($conn, 'wisata_detail', $where);

$data = $conn->query("
    SELECT *
    FROM wisata_detail
    WHERE $where
    ORDER BY $sort $order
    LIMIT $per_page OFFSET $offset
");

$cats = $conn->query("
    SELECT DISTINCT kategori
    FROM wisata_detail
    WHERE kategori IS NOT NULL
    AND kategori != ''
    ORDER BY kategori
");



// URL params for pagination
$url_params = http_build_query(array_filter(['search' => $search, 'kategori' => $filter_kategori, 'status' => $filter_status, 'sort' => $sort, 'order' => $order]));
if ($url_params) $url_params .= '&';

function sortLink($col, $label, $sort, $order, $url_params)
{
    $new_order = ($sort === $col && $order === 'ASC') ? 'DESC' : 'ASC';
    $icon = $sort === $col ? ($order === 'ASC' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up';
    $active = $sort === $col ? 'active-sort' : '';
    return '<a href="?' . $url_params . 'sort=' . $col . '&order=' . $new_order . '" class="sort-link ' . $active . '">' . $label . ' <i class="bi ' . $icon . ' sort-icon"></i></a>';
}

include '../../template/header.php';
include '../../template/sidebar.php';

?>

<!-- Toolbar -->
<?php
$total_publish = $conn->query("
    SELECT COUNT(*) total
    FROM wisata_detail
    WHERE status='publish'
")->fetch_assoc()['total'];

$total_draft = $conn->query("
    SELECT COUNT(*) total
    FROM wisata_detail
    WHERE status='draft'
")->fetch_assoc()['total'];

$total_kategori = $conn->query("
    SELECT COUNT(DISTINCT kategori) total
    FROM wisata_detail
")->fetch_assoc()['total'];
?>

<!-- HEADER ACTION -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <h3 class="mb-1 fw-bold">Kelola Wisata</h3>
        <p class="text-muted mb-0">
            Kelola seluruh destinasi wisata Jendela Malang
        </p>
    </div>

    <a href="tambah.php" class="btn-primary-modern">
        <i class="bi bi-plus-lg"></i>
        Tambah Wisata
    </a>

</div>

<!-- STATS -->
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card-modern p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total Wisata</small>
                    <h3 class="mb-0 fw-bold"><?= number_format($total) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Publish</small>
                    <h3 class="mb-0 fw-bold"><?= number_format($total_publish) ?></h3>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Draft</small>
                    <h3 class="mb-0 fw-bold"><?= number_format($total_draft) ?></h3>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Kategori</small>
                    <h3 class="mb-0 fw-bold"><?= number_format($total_kategori) ?></h3>
                </div>

            </div>
        </div>
    </div>

</div>

<!-- FILTER -->
<div class="card-modern mb-4">
    <div class="p-3">

        <form method="GET" id="filterForm">

            <div class="row g-3 align-items-center">

                <!-- SEARCH -->
                <div class="col-lg-5">
                    <input
                        type="text"
                        name="search"
                        id="searchInput"
                        class="form-control-modern"
                        placeholder="Cari nama wisata, lokasi atau kategori..."
                        value="<?= htmlspecialchars($search) ?>">
                </div>

                <!-- KATEGORI -->
                <div class="col-lg-3">
                    <select
                        name="kategori"
                        class="form-select-modern"
                        onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>

                        <?php while ($c = $cats->fetch_assoc()): ?>
                            <option
                                value="<?= $c['kategori'] ?>"
                                <?= $filter_kategori == $c['kategori'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['kategori']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <!-- STATUS -->
                <div class="col-lg-2">
                    <select
                        name="status"
                        class="form-select-modern"
                        onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="publish" <?= $filter_status == 'publish' ? 'selected' : '' ?>>
                            Publish
                        </option>
                        <option value="draft" <?= $filter_status == 'draft' ? 'selected' : '' ?>>
                            Draft
                        </option>
                    </select>
                </div>

                <!-- RESET -->
                <div class="col-lg-2">

                    <?php if ($search || $filter_kategori || $filter_status): ?>
                        <a href="index.php"
                            style="
                                display:block;
                                width:100%;
                                text-align:center;
                                padding:10px 12px;
                                border-radius:12px;
                                background:#ff7a00;
                                color:white;
                                font-weight:600;
                                text-decoration:none;
                                transition:0.2s;
                           "
                            onmouseover="this.style.opacity='0.9'"
                            onmouseout="this.style.opacity='1'">
                            Hapus Filter
                        </a>
                    <?php else: ?>
                        <div style="text-align:center;color:#888;font-size:13px;padding-top:10px;">
                            Tidak ada filter
                        </div>
                    <?php endif; ?>

                </div>

            </div>

        </form>

    </div>
</div>

<script>
    let searchTimer;

    document.getElementById('searchInput')
        .addEventListener('keyup', function() {

            clearTimeout(searchTimer);

            searchTimer = setTimeout(() => {

                document
                    .getElementById('filterForm')
                    .submit();

            }, 600);

        });
</script>
<!-- Table Card -->
<div class="card-modern">
    <div class="card-header-modern">
        <h5><i class="bi bi-map-fill me-2 text-orange"></i>Data Wisata</h5>
        <span style="font-size:13px;color:var(--muted);"><?= number_format($total) ?> data ditemukan</span>
    </div>

    <?php if ($data && $data->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="col-no">#</th>
                        <th style="width:60px;">Foto</th>
                        <th><?= sortLink('nama', 'Nama', $sort, $order, $url_params) ?></th>
                        <th><?= sortLink('kategori', 'Kategori', $sort, $order, $url_params) ?></th>
                        <th>Rating</th>
                        <th>Pengunjung</th>
                        <th><?= sortLink('lokasi', 'Lokasi', $sort, $order, $url_params) ?></th>
                        <th><?= sortLink('status', 'Status', $sort, $order, $url_params) ?></th>
                        <th><?= sortLink('created_at', 'Dibuat', $sort, $order, $url_params) ?></th>
                        <th style="width:120px; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = $offset + 1;
                    while ($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td class="col-no"><?= $no++ ?></td>
                            <td>
                                <img src="<?= BASE_URL . "src/assets/uploads/" ?><?= $row['gambar'] ?>" class="table-img" alt="">
                            </td>
                            <td>
                                <div style="font-weight:600;"><?= htmlspecialchars($row['nama']) ?></div>
                                <div style="font-size:12px;color:var(--muted);"><?= htmlspecialchars($row['slug']) ?></div>
                            </td>
                            <td><span style="font-size:13px;"><?= htmlspecialchars($row['kategori'] ?? '-') ?></span></td>
                            <td>
                                <?= number_format($row['rating'], 1) ?>
                                <i class="bi bi-star-fill text-warning"></i>
                            </td>
                            <td>
                                <?= number_format($row['jumlah_pengunjung']) ?>
                            </td>
                            <td style="font-size:13px;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($row['lokasi'] ?? '-') ?></td>
                            <td><span class="badge-status badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                            <td style="font-size:12px;color:var(--muted);"><?= formatDate($row['created_at']) ?></td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn-action view" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action edit" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-action delete btn-delete-confirm"
                                        data-name="<?= htmlspecialchars($row['nama']) ?>" title="Hapus"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top" style="border-color:var(--border)!important;">
            <span style="font-size:13px;color:var(--muted);">
                Menampilkan <?= $offset + 1 ?>–<?= min($offset + $per_page, $total) ?> dari <?= number_format($total) ?> data
            </span>
            <?= buildPagination($total, $page, $per_page, $url_params) ?>
        </div>

    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-map"></i></div>
            <p>Tidak ada data wisata<?= $search ? " untuk \"$search\"" : '' ?></p>
            <?php if (!$search && !$filter_kategori && !$filter_status): ?>
                <a href="tambah.php" class="btn-primary-modern mt-3"><i class="bi bi-plus-lg"></i> Tambah Wisata</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../../template/footer.php'; ?>