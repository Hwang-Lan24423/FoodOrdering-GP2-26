<?php  
include("session.php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

// Truy vấn lấy danh sách khách hàng (role = 1)
$query = "SELECT * FROM users WHERE role = 1 ORDER BY id ASC"; 
$result = mysqli_query($conn, $query);

// Đếm tổng số khách hàng
$count_query = "SELECT COUNT(*) as total FROM users WHERE role = 1";
$count_result = mysqli_query($conn, $count_query);
$total_customers = mysqli_fetch_assoc($count_result)['total'];

// Gọi phần Header của trang Admin
render_admin_header('Customer Management');
?>

<!-- Thống kê nhanh -->
<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 1.5rem;">
    <div class="card stat-card">
        <div class="stat-icon" style="background: #e0f2fe; color: #0369a1;">
            <i data-lucide="users-round" style="width: 24px;"></i>
        </div>
        <div class="stat-info">
            <div class="label">Total Customer</div>
            <div class="value"><?php echo $total_customers; ?></div>
        </div>
    </div>
    
    <div class="card stat-card">
        <div class="stat-icon" style="background: #dcfce7; color: #16a34a;">
            <i data-lucide="user-plus" style="width: 24px;"></i>
        </div>
        <div class="stat-info">
            <div class="label">New in month</div>
            <div class="value"><?php 
                $month_query = "SELECT COUNT(*) as count FROM users WHERE role = 1 AND MONTH(joined) = MONTH(CURRENT_DATE()) AND YEAR(joined) = YEAR(CURRENT_DATE())";
                $month_res = mysqli_query($conn, $month_query);
                echo mysqli_fetch_assoc($month_res)['count'];
            ?></div>
        </div>
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <h2 style="font-size: 1.25rem;">Danh sách khách hàng</h2>
        
        <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
            <!-- Ô tìm kiếm thiết kế mới -->
            <div class="search-box-wrapper" style="display: flex; align-items: center; gap: 0.5rem;">
                <div style="position: relative; display: flex; align-items: center;">
                    <i data-lucide="search" style="position: absolute; left: 1rem; width: 18px; color: var(--text-muted); pointer-events: none;"></i>
                    <input type="text" name="search" id="search_text" 
                           style="padding: 0.75rem 1rem 0.75rem 3rem; border: 1px solid var(--border-color); background: #f8fafc; border-radius: 0.75rem; outline: none; font-size: 0.9rem; width: 280px; transition: all 0.2s; box-shadow: inset 0 1px 2px rgba(0,0,0,0.02);" 
                           placeholder="Tìm theo ID, Tên, Email..."
                           onfocus="this.style.borderColor='var(--primary-color)'; this.style.background='white'; this.style.boxShadow='0 0 0 4px rgba(99, 102, 241, 0.1)';"
                           onblur="this.style.borderColor='var(--border-color)'; this.style.background='#f8fafc'; this.style.boxShadow='inset 0 1px 2px rgba(0,0,0,0.02)';"
                    >
                </div>
                <!-- Nút Tìm kiếm mới -->
                <button type="button" id="search_btn" class="btn btn-primary" style="height: 45px; padding: 0 1.5rem; border-radius: 0.75rem;">
                    Tìm kiếm
                </button>
            </div>
        </div>
    </div>

    <!-- Bảng hiển thị danh sách -->
    <div class="table-container">  
        <table id="table-data" class="modern-table"> 
            <thead> 
                <tr>  
                    <th>ID</th> 
                    <th>Tên khách hàng</th>  
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Ngày tham gia</th>
                    <th style="text-align: right;">Thao tác</th>  
                </tr> 
            </thead> 
            <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_array($result)): ?>  
                    <tr>  
                        <td>#<?php echo $row["id"]; ?></td>
                        <td style="font-weight: 500;"><?php echo htmlspecialchars($row["username"]); ?></td>  
                        <td style="color: var(--text-muted);"><?php echo htmlspecialchars($row["email"]); ?></td>
                        <td><?php echo htmlspecialchars($row["contact"] ?? '-'); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row["joined"])); ?></td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                                <!-- Nút Xem chi tiết -->
                                <a href="view_customer.php?id=<?php echo $row["id"]; ?>" class="btn" style="background: #eff6ff; color: #3b82f6; padding: 0.4rem 0.6rem; text-decoration: none;" title="Xem chi tiết">
                                    <i data-lucide="eye" style="width: 16px;"></i>
                                </a>
                                <!-- Nút Chỉnh sửa -->
                                <a href="edit_customer.php?id=<?php echo $row["id"]; ?>" class="btn" style="background: #fef3c7; color: #d97706; padding: 0.4rem 0.6rem; text-decoration: none;" title="Chỉnh sửa">
                                    <i data-lucide="edit" style="width: 16px;"></i>
                                </a>
                                <!-- Nút Xóa -->
                                <a href="delete_customer.php?id=<?php echo $row["id"]; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn khách hàng này không?');" class="btn" style="background: #fee2e2; color: #ef4444; padding: 0.4rem 0.6rem; text-decoration: none;" title="Xóa">
                                    <i data-lucide="trash-2" style="width: 16px;"></i>
                                </a>
                            </div>
                        </td> 
                    </tr> 
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            <i data-lucide="user-x" style="width: 48px; height: 48px; margin-bottom: 0.5rem; opacity: 0.5;"></i>
                            <p>Không tìm thấy khách hàng nào.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>  
    </div>  
</div>

<script type="text/javascript">
     $(document).ready(function(){
          function performSearch() {
               var search = $("#search_text").val();
               $.ajax({
                    url: 'action_customer_search.php',
                    method: 'POST',
                    data: {query: search},
                    success: function(response){
                         $("#table-data tbody").html(response);
                         if(typeof lucide !== 'undefined') {
                              lucide.createIcons();
                         }
                    }
               });
          }

          // Xử lý sự kiện khi nhấn nút Tìm kiếm
          $("#search_btn").on("click", function(){
               performSearch();
          });

          // Hỗ trợ nhấn phím Enter để tìm kiếm
          $("#search_text").on("keypress", function(e){
               if(e.which == 13) {
                    performSearch();
               }
          });
     });
</script>

<?php 
// Gọi phần Footer của trang Admin
render_admin_footer(); 
?>
