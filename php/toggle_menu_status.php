<?php
include("session.php");
require_once __DIR__ . '/../config/database.php';

if(isset($_POST['id']) && isset($_POST['new_status'])) {
    $id = intval($_POST['id']);
    $newStatus = mysqli_real_escape_string($conn, $_POST['new_status']);
    
    $query = "UPDATE product SET status = '$newStatus' WHERE product_id = $id";
    if(mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'new_status' => $newStatus]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
}
?>
