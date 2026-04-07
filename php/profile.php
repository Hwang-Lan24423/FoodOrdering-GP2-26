<?php 
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$id = $_SESSION['id'];
$sql = "SELECT username, email, contact, cardnumber, address, gender, id from users WHERE id=$id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $avatarUrl = ($row['gender'] == "Male") ? "../assets/img/boy.png" : "../assets/img/girl.png";
        ?>
        <div class="profile-card">
            <div class="avatar-circle" style="overflow: hidden; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #e2e8f0; border: 4px solid #fff; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                <img src="<?= $avatarUrl ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            
            <h3 class="text-center mb-5" style="font-weight: 800; color: #1e293b; letter-spacing: -0.025em;"><?= $row['username'] ?></h3>

            <div class="profile-info-row">
                <div class="info-icon"><i data-lucide="mail" style="width: 20px; height: 20px;"></i></div>
                <div class="info-content">
                    <span class="info-label">Email</span>
                    <span class="info-value"><?= $row['email'] ?></span>
                </div>
            </div>

            <div class="profile-info-row">
                <div class="info-icon"><i data-lucide="phone" style="width: 20px; height: 20px;"></i></div>
                <div class="info-content">
                    <span class="info-label">Số điện thoại</span>
                    <span class="info-value"><?= $row['contact'] ?></span>
                </div>
            </div>

            <div class="profile-info-row">
                <div class="info-icon"><i data-lucide="map-pin" style="width: 20px; height: 20px;"></i></div>
                <div class="info-content">
                    <span class="info-label">Địa chỉ giao hàng</span>
                    <span class="info-value"><?= !empty($row['address']) ? $row['address'] : 'Chưa cập nhật' ?></span>
                </div>
            </div>

            <div class="d-flex flex-column" style="gap: 12px; margin-top: 2.5rem;">
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn-indigo w-100 justify-content-center py-2 shadow-sm">
                    <i data-lucide="edit-3" style="width: 18px; height: 18px;"></i> Cập nhật thông tin
                </a>
            </div>
        </div>
        <?php
    }
} else {
    echo '<div class="text-center py-5"><p>Không tìm thấy thông tin người dùng.</p></div>';
}
?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
