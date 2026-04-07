<?php 
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

// Check staff role (Role 2 = Staff, Role 3 = Admin)
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 2 && $_SESSION['role'] != 3)) {
    header('location: stafflogin.php');
    exit();
}
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h2 class="mb-4 d-flex align-items-center gap-2">
                <i data-lucide="layout-dashboard" class="text-primary"></i> 
                Hệ thống Quản lý Sản phẩm
            </h2>
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <?php include("add_staff.php"); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
