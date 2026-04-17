<?php
require_once __DIR__ . '/../config/database.php';

if(isset($_POST["From"], $_POST["to"])) {
    // Convert dd/mm/yyyy to yyyy-mm-dd
    $from_parts = explode('/', $_POST["From"]);
    $to_parts = explode('/', $_POST["to"]);
    
    if(count($from_parts) == 3 && count($to_parts) == 3) {
        $From = $from_parts[2] . '-' . $from_parts[1] . '-' . $from_parts[0];
        $to = $to_parts[2] . '-' . $to_parts[1] . '-' . $to_parts[0];
        
        $query = "SELECT order_timestamp, amount_paid FROM orders 
                  WHERE order_status='Delivered' 
                  AND order_timestamp BETWEEN '$From 00:00:00' AND '$to 23:59:59' 
                  ORDER BY order_timestamp DESC";
        $sql = mysqli_query($conn, $query);
        
        $output = '';
        if(mysqli_num_rows($sql) > 0) {
            $i = 1;
            while($row = mysqli_fetch_array($sql)) {
                $output .= "
                <tr>
                    <td>".$i++."</td>
                    <td style='font-weight: 600;'>".date('d/m/Y H:i:s', strtotime($row['order_timestamp']))."</td>
                    <td style='font-weight: 700; color: var(--success-color);'>".number_format($row['amount_paid'], 0, ',', '.')." ₫</td>
                </tr>";
            }
        } else {
            $output .= "<tr><td colspan='3' style='text-align:center; padding: 3rem;' class='text-muted'>Không tìm thấy dữ liệu doanh thu trong khoảng thời gian này.</td></tr>";
        }
        echo $output;
    }
}
?>
