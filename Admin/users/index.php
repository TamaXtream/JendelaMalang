<?php
session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';

requireLogin();

$page_title = 'Users';

/* =====================
   PARAMETER
===================== */
$search = sanitize($conn, $_GET['search'] ?? '');
$level = sanitize($conn, $_GET['level'] ?? '');

$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

$hasFilter = $search || $level;

/* =====================
   WHERE
===================== */
$where = "1";

if ($search) {
    $where .= " AND (
        nama_lengkap LIKE '%$search%'
        OR email LIKE '%$search%'
    )";
}

if ($level) {
    $where .= " AND level='$level'";
}

/* =====================
   STAT
===================== */
$total = $conn->query("
    SELECT COUNT(*) total
    FROM users
")->fetch_assoc()['total'];

$total_admin = $conn->query("
    SELECT COUNT(*) total
    FROM users
    WHERE level='admin'
")->fetch_assoc()['total'];

$total_user = $conn->query("
    SELECT COUNT(*) total
    FROM users
    WHERE level='user'
")->fetch_assoc()['total'];

/* =====================
   DATA
===================== */
$data = $conn->query("
    SELECT *
    FROM users
    WHERE $where
    ORDER BY created_at DESC
    LIMIT $per_page OFFSET $offset
");

/* =====================
   PAGINATION
===================== */
$url_params = http_build_query(array_filter([
    'search' => $search,
    'level' => $level
]));

if ($url_params) $url_params .= '&';

include '../template/header.php';
include '../template/sidebar.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Manajemen User</h3>
        <p class="text-muted mb-0">
            Kelola akun pengguna JendelaMalang
        </p>
    </div>

</div>

<!-- STAT -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card-modern p-3">
            <small>Total User</small>
            <h3><?= $total ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern p-3">
            <small>Admin</small>
            <h3><?= $total_admin ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern p-3">
            <small>User Biasa</small>
            <h3><?= $total_user ?></h3>
        </div>
    </div>

</div>

<!-- FILTER -->
<div class="card-modern mb-4">
<div class="p-3">

<form method="GET" class="row g-3">

    <div class="col-lg-8">
        <input
            type="text"
            name="search"
            class="form-control-modern"
            placeholder="Cari nama atau email..."
            value="<?= htmlspecialchars($search) ?>">
    </div>

    <div class="col-lg-2">
        <select
            name="level"
            class="form-select-modern"
            onchange="this.form.submit()">

            <option value="">Semua Role</option>

            <option value="admin"
                <?= $level=='admin'?'selected':'' ?>>
                Admin
            </option>

            <option value="user"
                <?= $level=='user'?'selected':'' ?>>
                User
            </option>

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

            <div style="text-align:center;
                        font-size:13px;
                        color:#888;
                        padding-top:10px;">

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

    <h5>Data User</h5>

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
    <th>Role</th>
    <th>Bergabung</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=$offset+1; while($row=$data->fetch_assoc()): ?>

<tr>

    <td><?= $no++ ?></td>

    <td>
        <?= htmlspecialchars($row['nama_lengkap']) ?>
    </td>

    <td>
        <?= htmlspecialchars($row['email']) ?>
    </td>

    <td>

        <?php if($row['level']=='admin'): ?>

            <span style="
                background:#111;
                color:#fff;
                padding:6px 10px;
                border-radius:8px;
                font-size:12px;
                font-weight:600;">
                Admin
            </span>

        <?php else: ?>

            <span style="
                background:#64748b;
                color:#fff;
                padding:6px 10px;
                border-radius:8px;
                font-size:12px;
                font-weight:600;">
                User
            </span>

        <?php endif; ?>

    </td>

    <td style="font-size:13px;color:var(--muted);">
        <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
    </td>

    <td>

        <div class="d-flex justify-content-center gap-2">

            <a href="detail.php?id=<?= $row['id'] ?>"
               class="btn-action view">

                <i class="bi bi-eye"></i>

            </a>

            <?php if($row['level'] != 'admin'): ?>

            <a href="hapus.php?id=<?= $row['id'] ?>"
               class="btn-action delete"
               onclick="return confirm('Yakin ingin menghapus user ini?')">

                <i class="bi bi-trash"></i>

            </a>

            <?php endif; ?>

        </div>

    </td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

<?php else: ?>

<div class="text-center p-5 text-muted">
    Tidak ada user ditemukan
</div>

<?php endif; ?>

</div>

<?php include '../template/footer.php'; ?>