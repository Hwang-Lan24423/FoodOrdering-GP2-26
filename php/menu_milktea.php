<?php 
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container">
    <div id="message"></div>
    <div class="row">
        <?php
        $stmt = $conn->prepare("SELECT * FROM product where product_price < 100000");
        $stmt->execute();
        $result = $stmt->get_result();
        while($row = $result->fetch_assoc()):
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="product-card">
                <div class="product-img-container">
                    <img src="<?='../assets/img/' . basename($row['product_image'])?>" alt="<?= $row['product_name']?>">
                </div>
                <div class="product-details">
                    <h4 class="product-title"><?= $row['product_name']?></h4>
                    <h5 class="product-price"><?= number_format($row['product_price'], 0, ',', '.') ?>₫</h5>
                    
                    <form action="" class="form-submit">
                        <input type="hidden" class="pid" value="<?= $row['product_id']?>">
                        <input type="hidden" class="pname" value="<?= $row['product_name']?>">
                        <input type="hidden" class="pprice" value="<?= $row['product_price']?>">
                        <input type="hidden" class="pimage" value="<?= $row['product_image']?>">
                        <input type="hidden" class="pcode" value="<?= $row['product_code']?>">
                        <button class="addItemBtn"><i class="fas fa-cart-plus"></i> Thêm vào giỏ</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
