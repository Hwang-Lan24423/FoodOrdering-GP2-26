<?php
session_start();
// Include the staff session verification file
include("staffsession.php");
require_once __DIR__ . '/../config/database.php';

// Handle AJAX POST requests from Dropdown
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $id = intval($_POST['id']);
    $status_val = $_POST['status_val'];
    $valid_statuses = ['Pending', 'Received', 'Preparing', 'Shipped', 'Delivered'];
    
    if (in_array($status_val, $valid_statuses)) {
        $timestamp_query = ($status_val == 'Delivered') ? ", deliver_timestamp = CURRENT_TIMESTAMP" : "";
        $sql = "UPDATE orders SET order_status = '$status_val' $timestamp_query WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            echo json_encode(["status" => "success", "new_status" => $status_val]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid status"]);
    }
    exit();
}

// Handle GET request (Legacy buttons and Cancel action)
if(isset($_GET['id']) && isset($_GET['action'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    $status = '';
    $timestamp_query = '';

    switch($action) {
        case 'receive':
            $status = 'Received';
            break;
        case 'prepare':
            $status = 'Preparing';
            break;
        case 'ship':
            $status = 'Shipped';
            break;
        case 'deliver':
            $status = 'Delivered';
            $timestamp_query = ", deliver_timestamp = CURRENT_TIMESTAMP";
            break;
        case 'cancel':
            $status = 'Cancelled';
            break;
    }

    if($status != '') {
        $sql = "UPDATE orders SET order_status = '$status' $timestamp_query WHERE id = $id";
        mysqli_query($conn, $sql);
    }
}

$redirect = $_SERVER['HTTP_REFERER'] ?? 'staff_view.php';
header("Location: $redirect");
exit();
?>
