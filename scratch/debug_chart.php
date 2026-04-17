<?php
require 'php/config.php';
$query = "SELECT * FROM sales";
$result = mysqli_query($conn, $query);
$chart_data = '';
while($row = mysqli_fetch_array($result)) {
    $chart_data .= "{ period:'".date('d/M', strtotime($row["time"]))."', 
        original:".$row["original"].", watermelon:".$row["watermelon"].", mango:".$row["mango"].", blueberry:".$row["blueberry"].", 
        apricot:".$row["apricot"].", matcha:".$row["matcha"].", horlicks:".$row["horlicks"].", chocolate:".$row["chocolate"].", 
        taro:".$row["taro"].", roasted:".$row["roasted"].", strawberry:".$row["strawberry"].",
        ChocolateCake:".$row["ChocolateCake"].", StrawberryCake:".$row["StrawberryCake"].", OreoCake:".$row["OreoCake"].", 
        CaramelCake:".$row["CaramelCake"].", TiramisuCake:".$row["TiramisuCake"].", Cheesecake:".$row["Cheesecake"].", 
        Macarons:".$row["Macarons"].", YamCupcake:".$row["YamCupcake"]."}, ";
}
$chart_data = substr($chart_data, 0, -2);
echo "DEBUG CHART DATA:\n[" . $chart_data . "]\n";
?>
