<?php
include("session(staffadmin).php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

// Same DB variable name as original
$con = $conn;

$status = "";
if(isset($_POST['new']) && $_POST['new']==1){
    $quantity = mysqli_real_escape_string($con, $_POST['quantity']);
    $item = mysqli_real_escape_string($con, $_POST['item']);
    
    // Default image if none uploaded
    $image_path = 'assets/img/670165975_p12.jpg'; 
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "../assets/img/";
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
            $image_path = "assets/img/" . $file_name;
        }
    }
    
    $ins_query = "insert into inventory (`quantity`,`item`, `image`) values ('$quantity','$item', '$image_path')";
    if(mysqli_query($con, $ins_query)) {
        $status = "New Record Inserted Successfully.";
    } else {
        $status = "Error inserting record.";
    }
}

render_admin_header('Inventory Management');
?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
    <!-- Insert Form -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.125rem;">Insert New Record</h3>
        <form name="form" method="post" action="" enctype="multipart/form-data"> 
            <input type="hidden" name="new" value="1" />
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">Item Quantity</label>
                <input type="number" name="quantity" 
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none;" 
                       placeholder="e.g. 100" required>
            </div>
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">Item Name</label>
                <input type="text" name="item" 
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none;" 
                       placeholder="e.g. Flour Pack" required>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">Item Image</label>
                <input type="file" name="image" accept="image/*"
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; font-size: 0.875rem;">
            </div>
            <button type="submit" name="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem;">
                <i data-lucide="plus-circle" style="width:18px; margin-right: 0.5rem; vertical-align: middle;"></i> Add Item
            </button>
        </form>
        <?php if($status): ?>
        <p style="margin-top: 1rem; color: var(--success-color); font-weight: 500; font-size: 0.875rem;">
            <i data-lucide="check" style="width: 14px; vertical-align: middle;"></i> <?php echo $status; ?>
        </p>
        <?php endif; ?>
    </div>

    <!-- Inventory View -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.125rem;">View Inventory Records</h3>
        <div class="table-container">
            <table id="inventory-table" class="modern-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">NO</th>
                        <th style="width: 60px;">IMG</th>
                        <th>Quantity</th>
                        <th>Item</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 1;
                    $sel_query = "Select * from inventory ORDER BY id desc;";
                    $result = mysqli_query($con, $sel_query);
                    while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td style="color: var(--text-muted);">#<?php echo $count; ?></td>
                        <td>
                            <img src="../<?php echo htmlspecialchars($row["image"]); ?>" alt="item" 
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 0.5rem; border: 1px solid var(--border-color);">
                        </td>
                        <td style="font-weight: 600;"><?php echo $row["quantity"]; ?></td>
                        <td><?php echo $row["item"]; ?></td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                <a href="edit.php?id=<?php echo $row["id"]; ?>" class="btn" style="background: #f1f5f9; padding: 0.4rem 0.75rem;">
                                    <i data-lucide="edit-2" style="width: 14px; color: var(--primary-color);"></i>
                                </a>
                                <a href="delete.php?id=<?php echo $row["id"]; ?>" 
                                   onclick="return confirm('Are you sure you want to delete the item?');" 
                                   class="btn" style="background: #fee2e2; padding: 0.4rem 0.75rem;">
                                    <i data-lucide="trash-2" style="width: 14px; color: var(--danger-color);"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php $count++; endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#inventory-table').DataTable({
            "pageLength": 15,
            "dom": 'ftp' // Modern search and pagination
        });
        lucide.createIcons();
    });
</script>

<?php render_admin_footer(); ?>
