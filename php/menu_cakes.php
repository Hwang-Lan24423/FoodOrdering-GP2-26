<?php 
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container">
    <div id="message"></div>
    <div class="row mt-2 pb-3">
        <?php
        $stmt = $conn->prepare("SELECT * FROM product where product_price >= 100000");
        $stmt->execute();
        $result = $stmt->get_result();
        while($row = $result->fetch_assoc()):
        ?>
        <div class="col-sm-6 col-md-4 col-lg-3 mb-2">
            <div class="card-deck">
                <div class="card p-2 border-secondary mb-2">
                    <img src="<?='../assets/img/' . basename($row['product_image'])?>" class="card-img-top" height="230">
                    <div class="card-body p-1">
                        <h4 class="card-title text-center text-info"><?= $row['product_name']?></h4>
                        <h5 class="card-text text-center text-danger"><?= number_format($row['product_price'],0,',','.') ?>₫</h5>
                    </div>
                <div class="card-footer p-1">
                    <form action="" class="form-submit">
                        <input type="hidden" class="pid" value="<?= $row['product_id']?>">
                        <input type="hidden" class="pname" value="<?= $row['product_name']?>">
                        <input type="hidden" class="pprice" value="<?= $row['product_price']?>">
                        <input type="hidden" class="pimage" value="<?= $row['product_image']?>">
                        <input type="hidden" class="pcode" value="<?= $row['product_code']?>">
                        <button class="btn btn-info btn-block addItemBtn"><i class="fas fa-cart-plus"></i>&nbsp;&nbsp;Add to cart</button>
                     </form>            
                </div>
            </div>
        </div>
    </div>
<?php endwhile; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
