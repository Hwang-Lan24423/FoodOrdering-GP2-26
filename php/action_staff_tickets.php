<?php
include("staffsession.php");
require_once __DIR__ . '/../config/database.php';

if(isset($_POST['action']) && $_POST['action'] == 'close' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    $query = "UPDATE tickets SET status = 'Closed' WHERE id = $id";
    if(mysqli_query($conn, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid Request']);
}
?>
