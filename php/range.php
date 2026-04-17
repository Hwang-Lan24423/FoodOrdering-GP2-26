<?php
require_once __DIR__ . '/../config/database.php';

if(isset($_POST["From"], $_POST["to"])) {
    $From = mysqli_real_escape_string($conn, $_POST["From"]);
    $to = mysqli_real_escape_string($conn, $_POST["to"]);
    
    $query = "SELECT * FROM sales WHERE time BETWEEN '$From 00:00:00' AND '$to 23:59:59' ORDER BY id DESC";
    $sql = mysqli_query($conn, $query);
    
    $output = '';
    if(mysqli_num_rows($sql) > 0) {
        $i = 1;
        while($row = mysqli_fetch_array($sql)) {
            $output .= "
            <tr>
                <td class='font-weight-bold'>#".$i++."</td>
                <td>".date('H:i d/m/Y', strtotime($row['time']))."</td>
                <td>".$row['original']."</td>
                <td>".$row['watermelon']."</td>
                <td>".$row['mango']."</td>
                <td>".$row['blueberry']."</td>
                <td>".$row['apricot']."</td>
                <td>".$row['matcha']."</td>
                <td>".$row['horlicks']."</td>
                <td>".$row['chocolate']."</td>
                <td>".$row['taro']."</td>
                <td>".$row['roasted']."</td>
                <td>".$row['strawberry']."</td>
                <td>
                    <div class='action-cell'>
                        <a href='staffsales.php?id=".$row['id']."' class='btn-icon btn-icon-success' title='Chỉnh sửa'>
                            <i data-lucide='edit-3' style='width: 16px;'></i>
                        </a>
                        <form method='POST' onsubmit=\"return confirm('Bạn chắc chắn muốn xóa bản ghi này?');\">
                            <input type='hidden' name='id' value='".$row['id']."'>
                            <button type='submit' name='del_data' class='btn-icon btn-icon-danger'>
                                <i data-lucide='trash-2' style='width: 16px;'></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>";
        }
    } else {
        $output .= "<tr><td colspan='14' style='text-align:center; padding: 3rem;' class='text-muted'>Không tìm thấy dữ liệu trong khoảng thời gian này.</td></tr>";
    }
    echo $output;
}
?>
