<?php
require_once __DIR__ . '/../config/database.php';

if(isset($_POST["From"], $_POST["to"])) {
    // Convert dd/mm/yyyy to yyyy-mm-dd
    $from_parts = explode('/', $_POST["From"]);
    $to_parts = explode('/', $_POST["to"]);
    
    if(count($from_parts) == 3 && count($to_parts) == 3) {
        $From = $from_parts[2] . '-' . $from_parts[1] . '-' . $from_parts[0];
        $to = $to_parts[2] . '-' . $to_parts[1] . '-' . $to_parts[0];
        
        $query = "SELECT * FROM sales WHERE time BETWEEN '$From 00:00:00' AND '$to 23:59:59' ORDER BY id DESC";
        $sql = mysqli_query($conn, $query);
        
        $milktea_fields = [
            'original' => 'Original', 'watermelon' => 'Watermelon', 'mango' => 'Mango', 'blueberry' => 'Blueberry', 
            'apricot' => 'Apricot', 'matcha' => 'Matcha', 'horlicks' => 'Horlicks', 'chocolate' => 'Chocolate', 
            'taro' => 'Taro', 'roasted' => 'Roasted', 'strawberry' => 'Strawberry'
        ];

        $cake_fields = [
            'ChocolateCake' => 'Chocolate Cake', 'StrawberryCake' => 'Strawberry Cake', 'OreoCake' => 'Oreo Cake', 
            'CaramelCake' => 'Caramel Cake', 'TiramisuCake' => 'Tiramisu Cake', 'Cheesecake' => 'Cheesecake', 
            'Macarons' => 'Macarons', 'YamCupcake' => 'Yam Cupcake'
        ];
        
        $output = '';
        if(mysqli_num_rows($sql) > 0) {
            $i = 1;
            while($row = mysqli_fetch_array($sql)) {
                $total_mt = 0; $mt_details = [];
                foreach($milktea_fields as $key=>$label) {
                    $total_mt += $row[$key]; $mt_details[$label] = $row[$key];
                }
                $total_cakes = 0; $cake_details = [];
                foreach($cake_fields as $key=>$label) {
                    $total_cakes += $row[$key]; $cake_details[$label] = $row[$key];
                }

                $output .= "<tr>";
                $output .= "<td>".$i++."</td>";
                $output .= "<td style='white-space: nowrap; font-weight: 600;'>".date('d/m/Y H:i', strtotime($row['time']))."</td>";
                $output .= "<td>
                    <div class='badge-summary mt-badge'>
                        <i data-lucide='beaker' style='width: 14px;'></i> ".$total_mt." ly
                    </div>
                    <span class='eye-details-btn show-details' data-json='".json_encode(["title"=>"Chi tiết Trà sữa", "items"=>$mt_details])."' title='Xem chi tiết'>
                        <i data-lucide='eye' style='width: 16px;'></i>
                    </span>
                </td>";
                $output .= "<td>
                    <div class='badge-summary cake-badge'>
                        <i data-lucide='cake' style='width: 14px;'></i> ".$total_cakes." bánh
                    </div>
                    <span class='eye-details-btn show-details' data-json='".json_encode(["title"=>"Chi tiết Bánh", "items"=>$cake_details])."' title='Xem chi tiết'>
                        <i data-lucide='eye' style='width: 16px;'></i>
                    </span>
                </td>";
                $output .= "<td>
                    <div style='display: flex; gap: 0.5rem;'>
                        <a href='product_sales.php?edit_id=".$row['id']."' class='btn btn-primary' style='padding: 0.4rem;' title='Chỉnh sửa'>
                            <i data-lucide='edit-3' style='width: 16px;'></i>
                        </a>
                        <form action='' method='POST' onsubmit=\"return confirm('Delete record?');\">
                            <input type='hidden' name='id' value='".$row['id']."'>
                            <button type='submit' name='del_data' class='btn' style='padding: 0.4rem; background: var(--danger-color); color: #fff;' title='Xóa'>
                                <i data-lucide='trash-2' style='width: 16px;'></i>
                            </button>
                        </form>
                    </div>
                </td>";
                $output .= "</tr>";
            }
        } else {
            $output .= "<tr><td colspan='5' style='text-align:center; padding: 3rem;' class='text-muted'>Không tìm thấy dữ liệu báo cáo trong khoảng thời gian này.</td></tr>";
        }
        echo $output;
    }
}
?>
