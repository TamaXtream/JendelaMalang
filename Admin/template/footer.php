</div><!-- end .page-body -->
</div><!-- end .main-content -->

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<script>
// Sidebar mobile
function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('open');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
}

// Auto-hide alerts
document.querySelectorAll('.alert-modern').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity .4s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 400);
    }, 4000);
});

// Delete confirmation
document.querySelectorAll('.btn-delete-confirm').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const href = this.getAttribute('href') || this.getAttribute('data-href');
        const name = this.getAttribute('data-name') || 'data ini';
        Swal.fire({
            title: 'Hapus?',
            html: 'Data <strong>' + name + '</strong> akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            borderRadius: '16px',
            customClass: { popup: 'swal-modern' }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        });
    });
});

// Image preview
document.querySelectorAll('[data-preview]').forEach(input => {
    input.addEventListener('change', function() {
        const targetId = this.getAttribute('data-preview');
        const preview = document.getElementById(targetId);
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                if (preview) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});

// SweetAlert from session flash
<?php if (isset($_SESSION['flash'])): ?>
    Swal.fire({
        icon: '<?= $_SESSION['flash']['type'] ?>',
        title: '<?= addslashes($_SESSION['flash']['message']) ?>',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
<?php unset($_SESSION['flash']); endif; ?>
</script>

<style>
.swal-modern { border-radius: 16px !important; font-family: 'DM Sans', sans-serif !important; }
</style>

</body>
</html>