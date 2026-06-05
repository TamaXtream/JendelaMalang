<?php

session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';

requireLogin();

$id = (int)($_GET['id'] ?? 0);

$query = $conn->query("
    SELECT *
    FROM users
    WHERE id='$id'
");

if($query->num_rows == 0){
    header("Location: index.php");
    exit;
}

$row = $query->fetch_assoc();

$page_title = "Detail User";

include '../template/header.php';
include '../template/sidebar.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Detail User</h3>
        <p class="text-muted mb-0">
            Informasi akun pengguna
        </p>
    </div>

    <a href="index.php"
       class="btn btn-secondary">
        Kembali
    </a>

</div>


<div class="card-modern">

    <div class="card-header-modern">
        <h5>Data User</h5>
    </div>

    <div class="p-4">

        <div class="row g-4">

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Nama Lengkap
                </label>

                <div class="detail-box">
                    <?= htmlspecialchars($row['nama_lengkap']) ?>
                </div>

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Email
                </label>

                <div class="detail-box">
                    <?= htmlspecialchars($row['email']) ?>
                </div>

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Role Saat Ini
                </label>

                <div class="detail-box">

                    <?php if($row['level']=='admin'): ?>

                        <span class="badge bg-dark">
                            Admin
                        </span>

                    <?php else: ?>

                        <span class="badge bg-secondary">
                            User
                        </span>

                    <?php endif; ?>

                </div>

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Bergabung
                </label>

                <div class="detail-box">
                    <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
                </div>

            </div>

        </div>

        <hr class="my-4">

        <form action="update_role.php" method="POST">

            <input type="hidden"
                   name="id"
                   value="<?= $row['id'] ?>">

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Ubah Role
                </label>

                <select
                    name="level"
                    class="form-select-modern">

                    <option value="user"
                        <?= $row['level']=='user'?'selected':'' ?>>
                        User
                    </option>

                    <option value="admin"
                        <?= $row['level']=='admin'?'selected':'' ?>>
                        Admin
                    </option>

                </select>

            </div>

            <div class="d-flex gap-2">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-check-lg"></i>
                    Simpan Perubahan

                </button>

                <?php if($row['level'] != 'admin'): ?>

                <a href="hapus.php?id=<?= $row['id'] ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Yakin ingin menghapus user ini?')">

                    <i class="bi bi-trash"></i>
                    Hapus User

                </a>

                <?php endif; ?>

            </div>

        </form>

    </div>

</div>


<style>

.detail-box{
    background:#f8fafc;
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:12px 15px;
    min-height:50px;
    display:flex;
    align-items:center;
}

</style>

<?php include '../template/footer.php'; ?>