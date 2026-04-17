<?php
    session_start();
    require_once __DIR__ . '/../config/database.php';

    if(isset($_POST['pid']) && isset($_POST['pname'])){
        $pid = $_POST['pid'];
        $pname = $_POST['pname'];
        $pprice = $_POST['pprice'];
        $pimage = $_POST['pimage'];
        $pcode = $_POST['pcode'];
        $puserid = $_SESSION['id'];
        $pqty = 1; 

        $stmt = $conn->prepare("SELECT product_id FROM cart WHERE product_id=? AND userid=?");
        $stmt->bind_param("ii",$pid, $puserid);
        $stmt->execute();
        $res = $stmt->get_result();
        $r = $res->fetch_assoc();
        $existing_pid = $r ? $r['product_id'] : null;

        if(!$existing_pid){
            $stmt_stock = $conn->prepare("SELECT product_qty, status FROM product WHERE product_id=?");
            $stmt_stock->bind_param("i", $pid);
            $stmt_stock->execute();
            $res_stock = $stmt_stock->get_result();
            $stock = 0;
            $status = 'Available';
            if($res_stock->num_rows > 0) {
                $row_stock = $res_stock->fetch_assoc();
                $stock = $row_stock['product_qty'];
                $status = $row_stock['status'];
            }

            if ($status === 'Sold Out' || $stock < 1) {
                echo'<div class="alert alert-danger alert-dismissible mt-2">
                        <button type="button" class="close" 
                            data-dismiss="alert">&times;</button>
                        <strong>Mặt hàng này hiện đang hết</strong> 
                    </div>';
            } else {
                $query = $conn->prepare("INSERT INTO cart (product_id, product_name, product_price, product_image, qty, total_price, product_code, userid) VALUES (?,?,?,?,?,?,?,?)");
                $query->bind_param("isssissi",$pid, $pname, $pprice, $pimage, $pqty, $pprice, $pcode, $puserid);
                $query->execute();

                echo'<div class="alert alert-success alert-dismissible mt-2">
                        <button type="button" class="close" 
                            data-dismiss="alert">&times;</button>
                        <strong>Item added to your cart!</strong> 
                    </div>';
            }
        }
        else{
            echo'<div class="alert alert-danger alert-dismissible mt-2">
                    <button type="button" class="close" 
                        data-dismiss="alert">&times;</button>
                    <strong>Item had already been added to your cart!</strong> 
                </div>';
        }
    }

    if(isset($_GET['cartItem']) && isset($_GET['cartItem']) == 'cart_item'){
        $puserid = $_SESSION['id'];
        $stmt = $conn->prepare("SELECT * FROM cart WHERE userid=?");
        $stmt->bind_param("i", $puserid);
        $stmt->execute();
        $stmt->store_result();
        $rows = $stmt->num_rows; 

        echo $rows;
    }

    if(isset($_GET['remove'])){
        $id = $_GET['remove'];

        $stmt = $conn->prepare("DELETE FROM cart WHERE product_id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();

        $_SESSION['showAlert'] = 'block';
        $_SESSION['message'] = 'Item removed from cart successfully!';
        header('location:cart.php');
    }

    if(isset($_GET['clear'])){
        $puserid = $_SESSION["id"];
        $stmt = $conn->prepare("DELETE FROM cart WHERE userid=?");
        $stmt->bind_param("i", $puserid);
        $stmt->execute();
        header('location:cart.php');
        $_SESSION['showAlert'] = 'block';
        $_SESSION['message'] = 'All items removed from cart successfully!';
    }

    if(isset($_GET['clearr'])){
        $puserid = $_SESSION["id"];
        $stmt = $conn->prepare("DELETE FROM cart WHERE userid=?");
        $stmt->bind_param("i", $puserid);
        $stmt->execute();
        header('location:menu_milktea.php');

    }

    

    if(isset($_POST['qty'])){
        $qty = $_POST['qty'];
        $pid = $_POST['pid'];
        $pprice = $_POST['pprice'];

        $stmt_stock = $conn->prepare("SELECT product_qty FROM product WHERE product_id=?");
        $stmt_stock->bind_param("i", $pid);
        $stmt_stock->execute();
        $res_stock = $stmt_stock->get_result();
        $stock = 0;
        if($res_stock->num_rows > 0) {
            $row_stock = $res_stock->fetch_assoc();
            $stock = $row_stock['product_qty'];
        }

        if($qty > $stock) {
            echo "error_stock:Sản phẩm này chỉ còn $stock phần trong kho!";
            exit();
        }

        $tprice = $qty*$pprice; 

        $stmt = $conn->prepare("UPDATE cart SET qty=?, total_price=? WHERE product_id=?");
        $stmt->bind_param("isi",$qty,$tprice,$pid);
        $stmt->execute();
        
        echo "success";
    }

    if(isset($_POST['update_note'])){
        $note = $_POST['note'];
        $pid = $_POST['pid'];
        
        $stmt = $conn->prepare("UPDATE cart SET notes=? WHERE product_id=?");
        $stmt->bind_param("si", $note, $pid);
        $stmt->execute();
        
        echo "success";
        exit();
    }

    if(isset($_POST['action']) && isset($_POST['action'])== 'order'){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $products = $_POST['products'];
        $note = $_POST['note'] ?? ''; // Nhận ghi chú mới
        $grand_total = $_POST['grand_total'];
        $pmode = $_POST['pmode'];
        $puserid = $_SESSION["id"];
        $data = '';

        mysqli_begin_transaction($conn);
        try {
            $stmt = $conn->prepare("INSERT INTO orders (name,email,phone,address,pmode,products,note,amount_paid,userid)VALUES(?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssssss", $name,$email,$phone,$address,$pmode,$products,$note,$grand_total,$puserid);
            if(!$stmt->execute()) { throw new Exception('Order Failed'); }
            
            $order_id = $conn->insert_id;
            
            // Clear cart
            $stmt_clear = $conn->prepare("DELETE FROM cart WHERE userid=?");
            $stmt_clear->bind_param("i", $puserid);
            $stmt_clear->execute();
            
            mysqli_commit($conn);


            // --- COD / CC Success ---
            $data .= '
            <div class="modern-form-card mx-auto" style="max-width: 600px; margin: 2rem auto;">
                <div class="text-center mb-5">
                    <div class="avatar-circle" style="width: 80px; height: 80px; background: #ecfdf5; color: #10b981; margin-bottom: 1.5rem; border: none; box-shadow: 0 0 0 4px #ecfdf5;">
                        <i data-lucide="check-circle" style="width: 48px; height: 48px;"></i>
                    </div>
                    <h2 style="font-weight: 800; color: #1e293b; letter-spacing: -0.025em; margin-bottom: 0.5rem;">Đặt hàng thành công!</h2>
                    <p style="color: #64748b;">Cảm ơn bạn đã tin tưởng. Đơn hàng của bạn đang được xử lý.</p>' . 
                    ($pmode === 'bank_transfer' ? '<div style="background: #e0f2fe; color: #0369a1; padding: 0.75rem; border-radius: 0.5rem; margin-top: 1rem; font-size: 0.85rem;"><i data-lucide="info" style="width: 16px; height: 16px; margin-right: 4px; display: inline-block; vertical-align: text-bottom;"></i>Hệ thống đang đối soát luồng tiền chuyển khoản ngân hàng của bạn. Đơn hàng sẽ được tự động kích hoạt sau ít phút.</div>' : '') . '
                </div>

                <div style="background: #f8fafc; border-radius: 1rem; padding: 1.5rem; margin-bottom: 2rem; border: 1px solid #f1f5f9;">
                    <div class="d-flex justify-content-between mb-3">
                        <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Người nhận</span>
                        <span style="color: #1e293b; font-weight: 700;">' . htmlspecialchars($name) . '</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Tổng thanh toán</span>
                        <span style="color: #6366f1; font-weight: 800; font-size: 1.25rem;">' . number_format($grand_total, 0, ',', '.') . '₫</span>
                    </div>
                    <div class="pt-3 mt-3" style="border-top: 1px dashed #e2e8f0;">
                         <span style="display: block; color: #94a3b8; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Sản phẩm</span>
                         <p style="color: #475569; font-size: 0.95rem; line-height: 1.5; margin: 0; font-weight: 600;">' . htmlspecialchars($products) . '</p>
                         ' . (!empty($note) ? '<span style="display: block; color: #94a3b8; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 1rem; margin-bottom: 0.5rem;">Ghi chú</span><p style="color: #e11d48; font-size: 0.9rem; font-style: italic; margin: 0;">' . htmlspecialchars($note) . '</p>' : '') . '
                    </div>
                </div>

                <div class="d-flex flex-column" style="gap: 12px;">
                    <a href="menu_milktea.php" class="btn-indigo w-100 justify-content-center py-2 shadow-sm text-decoration-none">
                        <i data-lucide="shopping-bag" style="width: 18px; height: 18px;"></i> Tiếp tục mua sắm
                    </a>
                    <a href="orderhistory.php" class="btn-card-update py-2 text-decoration-none" style="background: white;">
                        <i data-lucide="clock" style="width: 18px; height: 18px;"></i> Xem lịch sử đơn hàng
                    </a>
                </div>
            </div>
            <script>lucide.createIcons();</script>';
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $data = '<h2 class="text-danger">Failed to process order. Please try again.</h2>';
        }
        echo $data;
    }


  

    

?>


