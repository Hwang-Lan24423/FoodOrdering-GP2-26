<?php 
include("session(staffadmin).php"); // Thêm kiểm tra session
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

$query = "SELECT * FROM sales";
$result = mysqli_query($conn, $query);
$chart_data = '';
while($row = mysqli_fetch_array($result))
{
    // Bỏ tất cả các ký tự xuống dòng để tránh lỗi cú pháp Javascript
    $chart_data .= "{period:'".date('d/M', strtotime($row["time"]))."',";
    $chart_data .= "original:".$row["original"].",watermelon:".$row["watermelon"].",mango:".$row["mango"].",blueberry:".$row["blueberry"].",";
    $chart_data .= "apricot:".$row["apricot"].",matcha:".$row["matcha"].",horlicks:".$row["horlicks"].",chocolate:".$row["chocolate"].",";
    $chart_data .= "taro:".$row["taro"].",roasted:".$row["roasted"].",strawberry:".$row["strawberry"].",";
    $chart_data .= "ChocolateCake:".$row["ChocolateCake"].",StrawberryCake:".$row["StrawberryCake"].",OreoCake:".$row["OreoCake"].",";
    $chart_data .= "CaramelCake:".$row["CaramelCake"].",TiramisuCake:".$row["TiramisuCake"].",Cheesecake:".$row["Cheesecake"].",";
    $chart_data .= "Macarons:".$row["Macarons"].",YamCupcake:".$row["YamCupcake"]."},";
}
$chart_data = rtrim($chart_data, ',');

render_admin_header('Visual Product Sales Report');
?>

<style>
    .chart-container { background: white; padding: 2rem; border-radius: 1rem; border: 1px solid var(--border-color); box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-top: 1.5rem; }
    #bar-chart { height: 450px; width: 100%; border-radius: 0.5rem; }
</style>

<!-- Cập nhật CDN sang HTTPS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
<script src="https://code.jquery.com/jquery-3.4.0.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>

<div class="chart-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-size: 1.125rem; font-weight: 700;">Daily Product Distribution</h3>
        <a href="product_sales.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="arrow-left" style="width: 18px;"></i> Back to Records
        </a>
    </div>
    
    <div id="bar-chart"></div>
    
    <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); color: var(--text-muted); font-size: 0.875rem;">
        <p><i data-lucide="info" style="width: 14px; vertical-align: middle; margin-right: 4px;"></i> Graphical distribution of items sold per entry across all categories.</p>
    </div>
</div>

<script>
$(document).ready(function() {
    // Sử dụng biến PHP trực tiếp như một mảng đối tượng JS, không đặt trong dấu ngoặc kép
    var data = [<?php echo $chart_data; ?>];
    
    if (data.length > 0) {
        Morris.Bar({
            element : 'bar-chart',
            data: data,
            xkey: 'period',
            ykeys: [
                'original', 'watermelon', 'mango', 'blueberry', 'apricot', 'matcha', 'horlicks', 'chocolate', 'taro', 'roasted', 'strawberry',
                'ChocolateCake', 'StrawberryCake', 'OreoCake', 'CaramelCake', 'TiramisuCake', 'Cheesecake', 'Macarons', 'YamCupcake'
            ],
            labels: [
                'Original', 'Watermelon', 'Mango', 'Blueberry', 'Apricot', 'Matcha', 'Horlicks', 'Chocolate', 'Taro', 'Roasted', 'Strawberry',
                'Chocolate Cake', 'Strawberry Cake', 'Oreo Cake', 'Caramel Cake', 'Tiramisu Cake', 'Cheesecake', 'Macarons', 'Yam Cupcake'
            ],
            hideHover: 'auto',
            stacked: true,
            barColors: [
                '#818cf8', '#6366f1', '#4f46e5', '#4338ca', '#3730a3', '#312e81', // Blue shades (MT)
                '#f472b6', '#db2777', '#9d174d', // Pink shades (Cakes)
                '#fbbf24', '#f59e0b', '#d97706', // Yellow shades (Cakes)
                '#34d399', '#10b981', '#059669', // Green shades (Cakes)
                '#94a3b8', '#64748b' // Slates
            ],
            gridLineColor: '#e2e8f0',
            gridTextColor: '#64748b',
            resize: true
        });
    } else {
        $('#bar-chart').html('<div style="text-align:center; padding: 5rem; color: #94a3b8;">Không có dữ liệu báo cáo sản phẩm để hiển thị.</div>');
    }
    
    if(typeof lucide !== 'undefined') lucide.createIcons();
});
</script>

<?php render_admin_footer(); ?>
